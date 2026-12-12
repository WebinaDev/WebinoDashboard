<?php
/**
 * Archive sort dropdown.
 * Shared by the fallback archive template and the sort Elementor widget.
 * Pulls current sort/order from the memoized archive context.
 */
if (!defined('ABSPATH')) exit;

$ctx         = ishop_archive_context();
$param_sort  = $ctx['params']['sort'];
$param_order = $ctx['params']['order'];

$sort_title = get_query_var('ishop_sort_title');
if (!$sort_title) {
    $sort_title = 'مرتب‌سازی';
}
?>
<div class="archive-content__sort-by">
    <span>
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M11.668 3.75H17.5013" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M11.668 7.91602H17.5013" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M2.5 12.084H17.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M2.5 16.25H17.5" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M7.91797 7.02565V4.64232C7.91797 3.70898 7.54297 3.33398 6.6013 3.33398H4.2263C3.29297 3.33398 2.91797 3.70898 2.91797 4.64232V7.01732C2.91797 7.95898 3.29297 8.33398 4.2263 8.33398H6.6013C7.54297 8.33398 7.91797 7.95898 7.91797 7.02565Z" stroke="#021959" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <?= esc_html($sort_title) ?>
    </span>
    <ul>
        <li>
            <a class="sortBtn<?= ($param_sort == 'date' && $param_order == 'DESC') ? ' active' : '' ?>" data-sort="date" data-sorttype="DESC">جدیدترین</a>
        </li>
        <li>
            <a class="sortBtn<?= ($param_sort == 'modified' && $param_order == 'DESC') ? ' active' : '' ?>" data-sort="modified" data-sorttype="DESC">بروزترین ها</a>
        </li>
        <li>
            <a class="sortBtn<?= ($param_sort == 'total_sales') ? ' active' : '' ?>" data-sort="total_sales" data-sorttype="DESC">پرفروش ترین</a>
        </li>
        <li>
            <a class="sortBtn<?= ($param_sort == 'product_views_count') ? ' active' : '' ?>" data-sort="product_views_count" data-sorttype="DESC">پربازدید ترین</a>
        </li>
        <li>
            <a class="sortBtn<?= ($param_sort == '_price' && $param_order == 'ASC') ? ' active' : '' ?>" data-sort="_price" data-sorttype="ASC">ارزان ترین</a>
        </li>
        <li>
            <a class="sortBtn<?= ($param_sort == '_price' && $param_order == 'DESC') ? ' active' : '' ?>" data-sort="_price" data-sorttype="DESC">گران ترین</a>
        </li>
    </ul>
</div>
