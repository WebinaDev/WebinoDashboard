<?php
/**
 * Archive pagination.
 * Shared by the fallback archive template and the pagination Elementor widget.
 */
if (!defined('ABSPATH')) exit;

$ctx        = ishop_archive_context();
$query      = $ctx['query'];
$param_page = max(1, (int) $ctx['params']['paged']);

// The container is always rendered, even for a single page: the AJAX filter and
// pagination refresh write into this id, so when it is absent on first render
// pagination can never reappear after the filters are widened. It is emitted
// without surrounding whitespace so the CSS :empty rule can hide it.
$pagination_links = '';

if ($query->max_num_pages > 1) {
    $pagination_links = (string) paginate_links(array(
        'total' => $query->max_num_pages,
        'current' => $param_page,
        'format' => '?paged=%#%',
        'prev_text'    => 'قبلی <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M5.58594 2.34187L9.1176 5.87354C9.53469 6.29062 9.53469 6.97312 9.1176 7.39021L5.58594 10.9219" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'next_text'    => 'بعدی <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M8.74219 2.34187L5.21052 5.87354C4.79344 6.29062 4.79344 6.97312 5.21052 7.39021L8.74219 10.9219" stroke="#021959" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ));
}
?>
<div id="archive-pagination-container" class="col-24 text-center mt-4 mb-4"><?php echo $pagination_links; ?></div>

