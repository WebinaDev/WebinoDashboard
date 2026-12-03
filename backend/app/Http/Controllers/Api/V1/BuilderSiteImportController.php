<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\Builder\BuilderAccess;
use App\Services\Builder\BuilderSitePack;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class BuilderSiteImportController extends Controller
{
    public function import(Request $request, BuilderSitePack $pack): JsonResponse
    {
        BuilderAccess::authorize($request, 'edit');
        $data = $request->validate([
            'site' => 'nullable|string|max:255',
            'dry_run' => 'sometimes|boolean',
            'publish' => 'sometimes|boolean',
            'allow_unknown' => 'sometimes|boolean',
            'pages' => 'nullable|array',
            'templates' => 'nullable|array',
            'format' => 'nullable|string',
            'document' => 'nullable|array',
            'slug' => 'nullable|string',
            'title' => 'nullable|string',
        ]);

        $site = (string) ($data['site'] ?? '');
        $userTenant = (int) $request->user()->tenant_id;
        if ($site === '') {
            $site = (string) $userTenant;
        }
        $tenant = $pack->findTenant($site);
        abort_if(! $tenant || (int) $tenant->id !== $userTenant, 422, 'site does not match the authenticated tenant');

        if ($request->boolean('publish')) {
            BuilderAccess::authorize($request, 'publish');
        }

        try {
            $result = $pack->import(
                (string) $tenant->id,
                $request->all(),
                $request->boolean('dry_run'),
                $request->boolean('allow_unknown'),
                $request->has('publish') ? $request->boolean('publish') : null,
            );
        } catch (InvalidArgumentException|HttpException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['data' => $result]);
    }

    public function export(Request $request, BuilderSitePack $pack): JsonResponse
    {
        BuilderAccess::authorize($request, 'edit');
        $data = $request->validate([
            'site' => 'nullable|string|max:255',
            'slug' => 'nullable|array',
            'slug.*' => 'string|max:120',
            'kind' => 'nullable|array',
            'kind.*' => 'string|max:40',
        ]);
        $site = (string) ($data['site'] ?? $request->user()->tenant_id);
        $tenant = $pack->findTenant($site);
        abort_if(! $tenant || (int) $tenant->id !== (int) $request->user()->tenant_id, 422, 'site does not match the authenticated tenant');

        return response()->json(['data' => $pack->export((string) $tenant->id, $data['slug'] ?? null, $data['kind'] ?? null)]);
    }
}
