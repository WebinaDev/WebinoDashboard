<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ResolvesPublicTenant;
use App\Http\Controllers\Controller;
use App\Models\ProductStory;
use App\Models\ProductStoryComment;
use App\Models\ProductStoryLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductStoryController extends Controller
{
    use ResolvesPublicTenant;

    public function publicIndex(Request $request): \Illuminate\Http\JsonResponse
    {
        $tid = $this->publicTenantId($request);
        $now = now();
        $items = ProductStory::query()
            ->where('tenant_id', $tid)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(30)
            ->get(['id', 'title', 'media_url', 'media_type', 'slides', 'product_id', 'link_url', 'like_count', 'comment_count']);
        $slugs = \App\Models\Product::query()->where('tenant_id', $tid)
            ->whereIn('id', $items->pluck('product_id')->filter()->unique())
            ->pluck('slug', 'id');
        $items->each(fn ($s) => $s->setAttribute('product_slug', $s->product_id ? ($slugs[$s->product_id] ?? null) : null));

        // Per-visitor liked flag (signed-in user, else the browser key the client keeps).
        $visitorKey = $this->visitorKey($request);
        $likedIds = ProductStoryLike::query()
            ->where('tenant_id', $tid)
            ->whereIn('product_story_id', $items->pluck('id'))
            ->when(
                $request->user() !== null,
                fn ($q) => $q->where('user_id', $request->user()->id),
                fn ($q) => $q->whereNull('user_id')->where('visitor_key', $visitorKey),
            )
            ->pluck('product_story_id')
            ->all();
        $items->each(fn ($s) => $s->setAttribute('liked', in_array($s->id, $likedIds, true)));

        return response()->json(['data' => ['items' => $items]]);
    }

    public function adminIndex(Request $request): \Illuminate\Http\JsonResponse
    {
        $tid = (int) $request->user()->tenant_id;
        $items = ProductStory::query()->where('tenant_id', $tid)->orderBy('sort_order')->get();

        return response()->json(['data' => ['items' => $items]]);
    }

    public function adminStore(Request $request): \Illuminate\Http\JsonResponse
    {
        $tid = (int) $request->user()->tenant_id;
        $data = $this->validated($request);
        $row = ProductStory::query()->create(array_merge($data, ['tenant_id' => $tid]));

        return response()->json(['data' => $row], 201);
    }

    public function adminUpdate(Request $request, ProductStory $story): \Illuminate\Http\JsonResponse
    {
        abort_if((int) $story->tenant_id !== (int) $request->user()->tenant_id, 404);
        $story->update($this->validated($request));

        return response()->json(['data' => $story->fresh()]);
    }

    public function adminDestroy(Request $request, ProductStory $story): \Illuminate\Http\JsonResponse
    {
        abort_if((int) $story->tenant_id !== (int) $request->user()->tenant_id, 404);
        $story->delete();

        return response()->json(['data' => ['ok' => true]]);
    }

    public function adminUploadMedia(Request $request): \Illuminate\Http\JsonResponse
    {
        $tid = (int) $request->user()->tenant_id;
        $request->validate([
            'file' => ['required', 'file', 'max:8192', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm'],
        ]);
        $file = $request->file('file');
        abort_if($file === null, 422);
        $path = $file->store("stories/{$tid}", 'public');
        $url = Storage::disk('public')->url($path);

        return response()->json(['data' => ['url' => $url, 'media_type' => str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'image']]);
    }

    /** Toggle a like for the current visitor (user or anonymous browser key). */
    public function publicLike(Request $request, ProductStory $story): \Illuminate\Http\JsonResponse
    {
        $tid = $this->publicTenantId($request);
        abort_if((int) $story->tenant_id !== (int) $tid || ! $story->is_active, 404);

        $userId = $request->user()?->id;
        $visitorKey = $userId ? null : $this->visitorKey($request);
        $query = ProductStoryLike::query()
            ->where('product_story_id', $story->id)
            ->when($userId, fn ($q) => $q->where('user_id', $userId), fn ($q) => $q->whereNull('user_id')->where('visitor_key', $visitorKey));
        $existing = $query->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            ProductStoryLike::query()->create([
                'tenant_id' => $tid,
                'product_story_id' => $story->id,
                'user_id' => $userId,
                'visitor_key' => $visitorKey,
            ]);
            $liked = true;
        }

        $story->forceFill(['like_count' => ProductStoryLike::query()->where('product_story_id', $story->id)->count()])->save();

        return response()->json(['data' => ['liked' => $liked, 'likes' => $story->like_count]]);
    }

    /** Approved comments for one story. */
    public function publicComments(Request $request, ProductStory $story): \Illuminate\Http\JsonResponse
    {
        $tid = $this->publicTenantId($request);
        abort_if((int) $story->tenant_id !== (int) $tid || ! $story->is_active, 404);

        $items = ProductStoryComment::query()
            ->where('product_story_id', $story->id)
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->limit(50)
            ->get(['id', 'author_name', 'body', 'created_at']);

        return response()->json(['data' => ['items' => $items, 'count' => $story->comment_count ?? $items->count()]]);
    }

    /** Post a comment; a moderator can flip it to `pending` later. */
    public function publicComment(Request $request, ProductStory $story): \Illuminate\Http\JsonResponse
    {
        $tid = $this->publicTenantId($request);
        abort_if((int) $story->tenant_id !== (int) $tid || ! $story->is_active, 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:600'],
            'author_name' => ['nullable', 'string', 'max:80'],
        ]);

        $user = $request->user();
        $comment = ProductStoryComment::query()->create([
            'tenant_id' => $tid,
            'product_story_id' => $story->id,
            'user_id' => $user?->id,
            'author_name' => $user?->name ?: (trim((string) ($data['author_name'] ?? '')) ?: 'کاربر مهمان'),
            'body' => $data['body'],
            'status' => 'approved',
        ]);
        $story->forceFill([
            'comment_count' => ProductStoryComment::query()->where('product_story_id', $story->id)->where('status', 'approved')->count(),
        ])->save();

        return response()->json(['data' => [
            'id' => $comment->id,
            'author_name' => $comment->author_name,
            'body' => $comment->body,
            'created_at' => $comment->created_at,
            'count' => $story->comment_count,
        ]], 201);
    }

    /** Same visitor gets one like per story: signed-in id, else a client-generated browser key. */
    protected function visitorKey(Request $request): ?string
    {
        $raw = $request->header('X-Visitor-Key') ?: $request->input('visitor_key');

        return is_string($raw) && preg_match('/^[A-Za-z0-9_-]{8,64}$/', $raw) === 1 ? $raw : 'anonymous';
    }

    /** @return array<string, mixed> */
    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'media_url' => ['required', 'string', 'max:500'],
            'media_type' => ['nullable', 'string', Rule::in(['image', 'video'])],
            'slides' => ['nullable', 'array', 'max:10'],
            'slides.*.media_url' => ['required', 'string', 'max:500'],
            'slides.*.media_type' => ['nullable', 'string', Rule::in(['image', 'video'])],
            'slides.*.duration' => ['nullable', 'integer', 'min:2', 'max:60'],
            'slides.*.link_url' => ['nullable', 'string', 'max:500'],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('tenant_id', (int) $request->user()->tenant_id)],
            'link_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);
    }
}
