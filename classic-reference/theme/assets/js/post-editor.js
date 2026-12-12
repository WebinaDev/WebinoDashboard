/* ==========================================================================
   Custom post edit screens (story, package, ticket).
   Shared behaviour + per-type modules registered as ishopTools.pages['pe-<type>'].
   ========================================================================== */
(function ($) {
    'use strict';

    var T = window.ishopTools;
    var cfg = window.ishopPE || {};
    if (!T) { return; }

    var PE = window.ishopPostEditor = {};

    /* ------------------------------------------------------------ shared */

    // Header / card buttons drive the hidden #submitdiv buttons.
    $(document).on('click', '[data-pe-submit]', function (e) {
        e.preventDefault();
        var $target = $($(this).attr('data-pe-submit'));
        if (!$target.length) { $target = $('#publish'); }
        if (!$target.length) { return; }
        T.busy(this, true);
        $target.trigger('click');
    });

    // Invalid field inside a hidden tab: reveal it and release busy buttons.
    var invalidToast = 0;
    document.addEventListener('invalid', function (e) {
        var el = e.target;
        if (!$(el).closest('#post').length) { return; }
        var $panel = $(el).closest('[data-pe-panel]');
        if ($panel.length && $panel.prop('hidden')) {
            PE.showTab($panel.attr('data-pe-panel'));
        }
        T.busy($('[data-pe-submit]'), false);

        // One toast per submit attempt, naming the first invalid field (select2 hides the real select).
        if (Date.now() - invalidToast > 800) {
            invalidToast = Date.now();
            var label = el.id ? $.trim($('label[for="' + el.id + '"]').first().text()) : '';
            T.toast('لطفا «' + (label || el.placeholder || 'فیلدهای الزامی') + '» را تکمیل کنید', 'warning');
            var $focus = $(el).hasClass('select2-hidden-accessible') ? $(el).next('.select2-container').find('.select2-selection') : $(el);
            if ($focus.length) { $focus.get(0).scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        }
    }, true);

    PE.showTab = function (key) {
        $('[data-pe-tab]').removeClass('is-active').filter('[data-pe-tab="' + key + '"]').addClass('is-active');
        $('[data-pe-panel]').prop('hidden', true).filter('[data-pe-panel="' + key + '"]').prop('hidden', false);
        try { window.sessionStorage.setItem('ishopPE.tab.' + cfg.type, key); } catch (err) { /* ignore */ }
        $(document).trigger('pe:tab', [key]);
    };

    $(document).on('click', '[data-pe-tab]', function (e) {
        e.preventDefault();
        PE.showTab(this.getAttribute('data-pe-tab'));
    });

    // Featured / single image picker.
    $(document).on('click', '[data-pe-media] [data-pe-media-pick]', function (e) {
        e.preventDefault();
        var $box = $(this).closest('[data-pe-media]');
        var frame = wp.media({
            title: $box.attr('data-pe-media-title') || 'انتخاب تصویر',
            button: { text: 'استفاده از تصویر' },
            library: { type: 'image' },
            multiple: false
        });
        frame.on('select', function () {
            var a = frame.state().get('selection').first().toJSON();
            var url = a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url;
            var $input = $box.find('[data-pe-media-input]');
            $input.val($input.is('[data-pe-media-url]') ? a.url : a.id).trigger('change');
            $box.find('[data-pe-media-img]').attr('src', url).prop('hidden', false);
            $box.find('[data-pe-media-placeholder]').prop('hidden', true);
            $box.find('[data-pe-media-clear]').prop('hidden', false);
            $box.trigger('pe:media', [a]);
        });
        frame.open();
    });

    $(document).on('click', '[data-pe-media] [data-pe-media-clear]', function (e) {
        e.preventDefault();
        var $box = $(this).closest('[data-pe-media]');
        var $input = $box.find('[data-pe-media-input]');
        $input.val($input.attr('data-pe-media-empty') || '').trigger('change');
        $box.find('[data-pe-media-img]').attr('src', '').prop('hidden', true);
        $box.find('[data-pe-media-placeholder]').prop('hidden', false);
        $(this).prop('hidden', true);
        $box.trigger('pe:media', [null]);
    });

    // AJAX product picker (select2).
    PE.productSelect = function ($el, opts) {
        opts = opts || {};
        if (!$.fn.select2 || !$el.length) { return $el; }
        return $el.select2({
            dir: 'rtl',
            width: '100%',
            allowClear: true,
            placeholder: opts.placeholder || 'جستجو و انتخاب محصول...',
            minimumInputLength: 0,
            ajax: {
                url: window.ajaxurl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        action: 'ishop_pe_search_products',
                        nonce: cfg.productsNonce,
                        term: params.term || '',
                        types: opts.types || ''
                    };
                },
                processResults: function (data) { return data; },
                cache: true
            },
            language: {
                noResults: function () { return 'محصولی یافت نشد'; },
                searching: function () { return 'در حال جستجو...'; },
                inputTooShort: function () { return 'نام محصول را بنویسید'; }
            }
        });
    };

    // WordPress "post updated" message → toast.
    $(function () {
        var $msg = $('.ishop-pe-screen .wrap > #message, .ishop-pe-screen .wrap > .notice.updated').first();
        if ($msg.length) {
            var text = $.trim($msg.find('p').first().clone().find('a').remove().end().text());
            if (text) { T.toast(text, 'success'); }
        }

        var saved = null;
        try { saved = window.sessionStorage.getItem('ishopPE.tab.' + cfg.type); } catch (err) { /* ignore */ }
        if (saved && $('[data-pe-tab="' + saved + '"]').length) {
            PE.showTab(saved);
        }
    });

    /* ============================================================ story */

    T.pages['pe-story'] = function ($wrap) {
        var postId = $wrap.attr('data-post-id');
        var $list = $('#sortable-images');
        var tpl = $('#ishop-story-slide-template').html() || '';

        function slideId(prefix) {
            return prefix + '_' + postId + '_' + Math.random().toString(36).substr(2, 9);
        }

        function reindex() {
            $list.children('.story-image').each(function (i) {
                $(this).find('[name^="story_images["]').each(function () {
                    this.name = this.name.replace(/^story_images\[[^\]]*\]/, 'story_images[' + i + ']');
                });
                $(this).find('[data-slide-index]').text(i + 1);
            });
            $('.ishop-story-empty').prop('hidden', $list.children().length > 0);
        }

        $list.find('.ajax-product-select').each(function () { PE.productSelect($(this)); });

        $list.sortable({
            items: '> .story-image',
            handle: '.ishop-pe-slide__media',
            cancel: 'button, .it-btn',
            tolerance: 'pointer',
            placeholder: 'ishop-pe-slide ui-sortable-placeholder',
            forcePlaceholderSize: true,
            update: reindex
        });

        $('input[name="story_media_type"]').on('change', function () {
            var video = this.value === 'video';
            $('#story_images_container').prop('hidden', video);
            $('#story_video_container').prop('hidden', !video);
        });

        function imageUrl(a) {
            return a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url;
        }

        $wrap.on('click', '.add-story-images', function (e) {
            e.preventDefault();
            var frame = wp.media({ title: 'انتخاب تصاویر استوری', button: { text: 'افزودن به استوری' }, library: { type: 'image' }, multiple: true });
            frame.on('select', function () {
                frame.state().get('selection').each(function (model) {
                    var a = model.toJSON();
                    var $slide = $(tpl.replace(/__i__/g, $list.children().length));
                    $slide.attr('data-id', a.id);
                    $slide.find('[data-slide-img]').attr('src', imageUrl(a));
                    $slide.find('[data-slide-field="id"]').val(a.id);
                    var sid = slideId('slide');
                    $slide.find('[data-slide-field="slide_id"]').val(sid);
                    $slide.find('[data-slide-id-label]').text(sid);
                    $list.append($slide);
                    PE.productSelect($slide.find('.ajax-product-select'));
                });
                reindex();
                $list.sortable('refresh');
            });
            frame.open();
        });

        $wrap.on('click', '.ishop-story-replace', function (e) {
            e.preventDefault();
            var $slide = $(this).closest('.story-image');
            var frame = wp.media({ title: 'تعویض تصویر اسلاید', button: { text: 'استفاده از تصویر' }, library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                var a = frame.state().get('selection').first().toJSON();
                $slide.attr('data-id', a.id);
                $slide.find('[data-slide-img]').attr('src', imageUrl(a));
                $slide.find('[data-slide-field="id"]').val(a.id);
            });
            frame.open();
        });

        $wrap.on('click', '.remove-story-image', function (e) {
            e.preventDefault();
            var $slide = $(this).closest('.story-image');
            T.confirm({ title: 'حذف اسلاید', message: 'این اسلاید از استوری حذف می‌شود و پس از ذخیره، پسندها و نظرات آن دیگر نمایش داده نمی‌شوند.', confirmLabel: 'حذف' }).then(function (ok) {
                if (!ok) { return; }
                $slide.remove();
                reindex();
            });
        });

        /* Video */
        $wrap.find('#story_video_container .ajax-product-select').each(function () { PE.productSelect($(this)); });

        $wrap.on('click', '.add-story-video', function (e) {
            e.preventDefault();
            var frame = wp.media({ title: 'انتخاب ویدیو', button: { text: 'استفاده از ویدیو' }, library: { type: 'video' }, multiple: false });
            frame.on('select', function () {
                var a = frame.state().get('selection').first().toJSON();
                var sid = slideId('video');
                $('#story_video').val(a.id);
                $('[data-video-player]').attr('src', a.url);
                $('[data-video-title]').text(a.title || a.filename || '');
                $('[data-video-slide-label]').text(sid);
                $('input[name="video_slide_id"]').val(sid);
                $('.video-options').prop('hidden', false);
                $('.ishop-story-video-empty').prop('hidden', true);
                $('.remove-story-video').prop('hidden', false);
                $('.add-story-video span').last().text('تغییر ویدیو');
            });
            frame.open();
        });

        $wrap.on('click', '.remove-story-video', function (e) {
            e.preventDefault();
            var $btn = $(this);
            T.confirm({ title: 'حذف ویدیو', message: 'ویدیوی این استوری حذف شود؟', confirmLabel: 'حذف' }).then(function (ok) {
                if (!ok) { return; }
                $('#story_video').val('');
                $('[data-video-player]').attr('src', '');
                $('.video-options').prop('hidden', true);
                $('.ishop-story-video-empty').prop('hidden', false);
                $btn.prop('hidden', true);
                $('.add-story-video span').last().text('افزودن ویدیو');
            });
        });

        /* Comments: each row deletes immediately */
        var $comments = $wrap.find('[data-story-comments]');

        $comments.on('click', '[data-story-comment-delete]', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var $row = $btn.closest('tr');
            T.confirm({ title: 'حذف نظر', message: 'این نظر برای همیشه حذف می‌شود.', confirmLabel: 'حذف' }).then(function (ok) {
                if (!ok) { return; }
                T.busy($btn, true);
                T.ajax('ishop_story_delete_comment', {
                    nonce: $comments.attr('data-nonce'),
                    story_id: $comments.attr('data-story-id'),
                    key: $btn.attr('data-story-comment-delete')
                }).then(function (data) {
                    $row.fadeOut(200, function () {
                        $row.remove();
                        $comments.find('[data-story-comment-total]').text(data.total);
                        if (!$comments.find('tbody tr').length) {
                            $comments.find('.it-table-wrap, [data-story-comment-filter]').remove();
                            $comments.find('[data-story-comment-empty]').prop('hidden', false);
                        }
                    });
                    T.toast(data.message, 'success');
                }, function (message) {
                    T.busy($btn, false);
                    T.toast(message, 'error');
                });
            });
        });

        $comments.on('change', '[data-story-comment-filter]', function () {
            var slide = this.value;
            $comments.find('tbody tr').each(function () {
                this.hidden = !!slide && this.getAttribute('data-slide') !== slide;
            });
        });
    };

    /* ========================================================== package */

    T.pages['pe-package'] = function ($wrap) {
        var $rows = $('#package-products-repeater');
        var variationsNonce = $rows.attr('data-variations-nonce');
        var tpl = $('#package-row-template').html() || '';

        function initRow($row) {
            var $select = $row.find('.package-product-select');
            PE.productSelect($select, { types: 'simple,variable', placeholder: 'انتخاب محصول...' });
            $select.on('select2:select', function (e) {
                var data = e.params.data || {};
                $(this).find('option:selected').attr('data-type', data.type || 'simple');
                productChanged($row, data.type === 'variable');
            }).on('select2:clear', function () {
                productChanged($row, false);
            });
        }

        function loadVariations($row, productId, selected) {
            var $v = $row.find('.package-variation-select');
            $v.prop('disabled', true).prop('hidden', false).empty().append('<option value="0">در حال بارگذاری تنوع‌ها...</option>');
            $.post(window.ajaxurl, { action: 'package_get_variations', product_id: productId, nonce: variationsNonce })
                .done(function (res) {
                    $v.empty().append('<option value="0">بدون تنوع</option>');
                    if (res && res.success && res.data.length) {
                        $.each(res.data, function (i, item) {
                            $('<option>').val(item.variation_id).text(item.label)
                                .prop('selected', String(item.variation_id) === String(selected)).appendTo($v);
                        });
                        $v.prop('hidden', false);
                    } else {
                        $v.prop('hidden', true);
                    }
                })
                .fail(function () {
                    $v.empty().append('<option value="0">بدون تنوع</option>').prop('hidden', true);
                    T.toast('بارگذاری تنوع‌ها ناموفق بود', 'error');
                })
                .always(function () {
                    $v.prop('disabled', false);
                    refreshPoints();
                });
        }

        function productChanged($row, variable) {
            var id = $row.find('.package-product-select').val();
            if (variable && id) {
                loadVariations($row, id, 0);
            } else {
                $row.find('.package-variation-select').empty().append('<option value="0">بدون تنوع</option>').prop('hidden', true);
            }
            changed();
        }

        function selectedRows() {
            return $rows.children('.package-product-row').filter(function () {
                return !!$(this).find('.package-product-select').val();
            });
        }

        function changed() {
            $rows.children('.package-product-row').each(function (i) {
                $(this).find('[data-row-num]').text(i + 1);
            });
            var qty = 0;
            selectedRows().each(function () { qty += parseInt($(this).find('.package-qty-input').val(), 10) || 0; });
            $('[data-package-summary="rows"]').text(selectedRows().length);
            $('[data-package-summary="qty"]').text(qty);
            rebuildPoints();
        }

        $rows.children('.package-product-row').each(function () {
            var $row = $(this);
            initRow($row);
            var $opt = $row.find('.package-product-select option:selected');
            if ($opt.attr('data-type') === 'variable' && $opt.val()) {
                loadVariations($row, $opt.val(), $row.find('.package-variation-select').val() || 0);
            }
        });

        $('#package-add-row').on('click', function (e) {
            e.preventDefault();
            var $row = $(tpl);
            $rows.append($row);
            initRow($row);
            changed();
            $row.find('.package-product-select').select2('open');
        });

        $rows.on('click', '.package-remove-row', function (e) {
            e.preventDefault();
            var $row = $(this).closest('.package-product-row');
            if ($rows.children('.package-product-row').length > 1) {
                $row.remove();
            } else {
                $row.find('.package-product-select').val(null).trigger('change');
                $row.find('.package-variation-select').empty().append('<option value="0">بدون تنوع</option>').prop('hidden', true);
                $row.find('.package-qty-input').val(1);
            }
            changed();
        });

        $rows.on('change input', '.package-qty-input', changed);

        /* Discount */
        var help = {
            none: 'پکیج بدون تخفیف و با مجموع قیمت محصولات فروخته می‌شود.',
            percentage: 'درصد تخفیف روی مجموع قیمت محصولات پکیج.',
            fixed: 'مبلغی که از مجموع قیمت محصولات کسر می‌شود.',
            total: 'قیمت کل پکیج پس از تخفیف (قیمت نهایی ثابت).'
        };
        var amountLabel = { percentage: 'درصد تخفیف', fixed: 'مبلغ تخفیف', total: 'قیمت نهایی پکیج' };

        function discountUi() {
            var type = $('#package_discount_type').val();
            var amount = $('#package_discount_amount').val();
            $('[data-discount-amount]').prop('hidden', type === 'none');
            $('[data-discount-base]').prop('hidden', type !== 'percentage');
            $('[data-discount-amount-label]').text(amountLabel[type] || 'مقدار');
            $('[data-discount-help]').text(help[type] || '');
            var summary = '—';
            if (type !== 'none' && amount) {
                summary = type === 'percentage' ? amount + '٪' : Number(amount).toLocaleString('fa-IR') + (type === 'total' ? ' (قیمت نهایی)' : '');
            } else if (type === 'none') {
                summary = 'ندارد';
            }
            $('[data-package-summary="discount"]').text(summary);
        }
        $('#package_discount_type, #package_discount_amount').on('change input', discountUi);
        discountUi();

        /* Point picker: choose a product, then click the image to place it. */
        var savedPoints = [];
        try { savedPoints = JSON.parse($('#package-saved-points').text() || '[]'); } catch (err) { savedPoints = []; }
        var activeIndex = 1;
        var $box = $('.packageBox');
        var $bg = $box.find('.background');
        var $items = $('[data-package-point-items]');

        function ensureInputs(count) {
            var $inputs = $('#package-points-inputs');
            for (var i = 1; i <= count; i++) {
                if (!$('#package_point_x' + i).length) {
                    var p = savedPoints[i - 1] || {};
                    $('<input>', { type: 'hidden', 'class': 'package_point_input_x', id: 'package_point_x' + i, name: 'package_point_x' + i, value: p.x || '' }).appendTo($inputs);
                    $('<input>', { type: 'hidden', 'class': 'package_point_input_y', id: 'package_point_y' + i, name: 'package_point_y' + i, value: p.y || '' }).appendTo($inputs);
                }
            }
            $('.package_point_input_x').each(function () {
                var idx = parseInt(this.id.replace('package_point_x', ''), 10);
                if (idx > count) {
                    $('#package_point_x' + idx + ', #package_point_y' + idx).remove();
                }
            });
        }

        function hasPoint(i) {
            return !!$('#package_point_x' + i).val();
        }

        function renderDots(count) {
            $box.find('.dot').remove();
            for (var i = 1; i <= count; i++) {
                if (hasPoint(i)) {
                    $box.append('<div class="dot' + (i === activeIndex ? ' is-active' : '') + '" style="left:' + $('#package_point_x' + i).val() + '%;top:' + $('#package_point_y' + i).val() + '%" title="' + i + '">' + i + '</div>');
                }
            }
        }

        function rowLabel($row) {
            var name = $.trim($row.find('.package-product-select option:selected').text());
            var $v = $row.find('.package-variation-select');
            var variation = !$v.prop('hidden') && $v.val() !== '0' ? $.trim($v.find('option:selected').text()) : '';
            return { name: name, variation: variation };
        }

        function renderItems() {
            var html = '';
            selectedRows().each(function (i) {
                var n = i + 1;
                var label = rowLabel($(this));
                var placed = hasPoint(n);
                html += '<div class="ishop-pe-pointer__item' + (n === activeIndex ? ' is-active' : '') + (placed ? ' is-placed' : '') + '" data-point-index="' + n + '" role="button" tabindex="0">' +
                    '<span class="ishop-pe-row__num">' + n + '</span>' +
                    '<span class="ishop-pe-pointer__text"><span class="ishop-pe-pointer__name">' + T.esc(label.name) + '</span>' +
                    (label.variation ? '<span class="ishop-pe-pointer__var">' + T.esc(label.variation) + '</span>' : '') + '</span>' +
                    (placed
                        ? '<span class="it-badge it-badge--success it-badge--sm">' + T.icon('check') + '<span>ثبت شده</span></span>' +
                          '<button type="button" class="it-btn it-btn--ghost it-btn--sm it-btn--icon" data-point-clear="' + n + '" title="حذف نقطه" aria-label="حذف نقطه">' + T.icon('x') + '</button>'
                        : '<span class="it-badge it-badge--warning it-badge--sm"><span>بدون نقطه</span></span>') +
                    '</div>';
            });
            $items.html(html || T.empty('ابتدا محصولات پکیج را در تب «محصولات و تخفیف» انتخاب کنید.', 'boxes'));
        }

        function firstEmpty(count) {
            for (var i = 1; i <= count; i++) { if (!hasPoint(i)) { return i; } }
            return count ? 1 : 0;
        }

        function hint(count) {
            var n = 0;
            for (var i = 1; i <= count; i++) { if (hasPoint(i)) { n++; } }
            $('.package-points-hint').text('نقاط ثبت‌شده: ' + n + ' از ' + count);
            $('[data-package-summary="points"]').text(n + ' از ' + count);
        }

        function refreshPoints() {
            var count = selectedRows().length;
            if (activeIndex > count || activeIndex < 1) { activeIndex = firstEmpty(count); }
            renderDots(count);
            renderItems();
            hint(count);
        }

        function rebuildPoints() {
            var count = selectedRows().length;
            ensureInputs(count);
            activeIndex = firstEmpty(count);
            refreshPoints();
        }

        $items.on('click keydown', '[data-point-index]', function (e) {
            if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') { return; }
            if ($(e.target).closest('[data-point-clear]').length) { return; }
            e.preventDefault();
            activeIndex = parseInt(this.getAttribute('data-point-index'), 10);
            refreshPoints();
        });

        $items.on('click', '[data-point-clear]', function (e) {
            e.preventDefault();
            var i = parseInt(this.getAttribute('data-point-clear'), 10);
            $('#package_point_x' + i + ', #package_point_y' + i).val('');
            activeIndex = i;
            refreshPoints();
        });

        $bg.on('click', function (e) {
            var count = selectedRows().length;
            if (!count) {
                T.toast('ابتدا حداقل یک محصول به پکیج اضافه کنید', 'warning');
                return;
            }
            if (!activeIndex) { activeIndex = 1; }
            $('#package_point_x' + activeIndex).val((e.offsetX / $(this).width()) * 100);
            $('#package_point_y' + activeIndex).val((e.offsetY / $(this).height()) * 100);
            // Advance to the next product without a point (stay on the current one when all are placed).
            for (var i = 1; i <= count; i++) {
                var next = ((activeIndex - 1 + i) % count) + 1;
                if (!hasPoint(next)) { activeIndex = next; break; }
            }
            refreshPoints();
        });

        $wrap.on('click', '[data-package-reset-points]', function (e) {
            e.preventDefault();
            var count = selectedRows().length;
            T.confirm({ title: 'پاک کردن نقاط', message: 'محل همه محصولات روی تصویر پاک شود؟', confirmLabel: 'پاک کردن' }).then(function (ok) {
                if (!ok) { return; }
                for (var i = 1; i <= count; i++) {
                    $('#package_point_x' + i + ', #package_point_y' + i).val('');
                }
                activeIndex = count ? 1 : 0;
                refreshPoints();
            });
        });

        // Variation labels load asynchronously: keep the product list names current.
        $rows.on('change', '.package-variation-select', function () { refreshPoints(); });

        $wrap.on('pe:media', '[data-package-image]', function (e, attachment) {
            var url = attachment ? attachment.url : '';
            $bg.attr('src', url).prop('hidden', !url);
            $('[data-package-points-empty]').prop('hidden', !!url);
            $(this).find('[data-pe-media-pick] span').last().text(url ? 'تغییر تصویر' : 'انتخاب تصویر');
        });

        changed();
    };

    /* =========================================================== ticket */

    T.pages['pe-ishop_support_ticket'] = function ($wrap) {
        var $t = $wrap.find('.ishop-ticket');
        var ticketId = $t.attr('data-ticket-id');
        var nonce = $t.attr('data-nonce');
        var uploadNonce = $t.attr('data-upload-nonce');
        var deleteNonce = $t.attr('data-delete-nonce');

        /* Customer picker (new ticket) */
        var $customer = $t.find('[data-ticket-customer]');
        if ($customer.length && $.fn.select2) {
            $customer.select2({
                dir: 'rtl',
                width: '100%',
                placeholder: 'جستجوی نام، نام کاربری یا ایمیل مشتری...',
                minimumInputLength: 2,
                ajax: {
                    url: window.ajaxurl,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { action: 'ishop_ticket_search_users', nonce: nonce, term: params.term || '' };
                    },
                    processResults: function (data) { return data; }
                },
                language: {
                    noResults: function () { return 'کاربری یافت نشد'; },
                    searching: function () { return 'در حال جستجو...'; },
                    inputTooShort: function () { return 'حداقل ۲ حرف بنویسید'; }
                }
            });
        }

        /* Uploaders */
        function formatSize(bytes) {
            if (!bytes) { return '0 B'; }
            var units = ['B', 'KB', 'MB'];
            var i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), 2);
            return (bytes / Math.pow(1024, i)).toFixed(i ? 1 : 0) + ' ' + units[i];
        }

        function initUploader($up) {
            var max = parseInt($up.attr('data-max'), 10) || 5;
            var $input = $up.find('[data-uploader-input]');
            var $list = $up.find('[data-uploader-list]');
            var $ids = $up.find('[data-uploader-ids]');

            function sync() {
                var ids = $list.find('.it-file[data-file-id]').map(function () { return this.getAttribute('data-file-id'); }).get();
                $ids.val(ids.join(','));
            }

            function upload(file) {
                if ($list.children('.it-file').length >= max) {
                    T.toast('حداکثر ' + max + ' فایل می‌توانید پیوست کنید', 'warning');
                    return;
                }
                var $chip = $('<div class="it-file is-uploading">' +
                    '<span class="it-file__icon">' + T.icon('receipt') + '</span>' +
                    '<span class="it-file__text"><span class="it-file__name"></span><span class="it-file__meta"></span></span>' +
                    '<span class="it-file__progress"><span></span></span>' +
                    '</div>');
                $chip.find('.it-file__name').text(file.name);
                $chip.find('.it-file__meta').text(formatSize(file.size));
                $list.append($chip);

                var data = new FormData();
                data.append('action', 'ishop_upload_ticket_file');
                data.append('nonce', uploadNonce);
                data.append('file', file);

                $.ajax({
                    url: window.ajaxurl,
                    type: 'POST',
                    data: data,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    xhr: function () {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function (evt) {
                            if (evt.lengthComputable) {
                                $chip.find('.it-file__progress span').css('width', (evt.loaded / evt.total * 100) + '%');
                            }
                        });
                        return xhr;
                    }
                }).done(function (res) {
                    if (res && res.success) {
                        $chip.removeClass('is-uploading').attr('data-file-id', res.data.file_id);
                        $chip.find('.it-file__progress').replaceWith(
                            '<button type="button" class="it-file__remove" aria-label="حذف فایل" title="حذف فایل">' + T.icon('x') + '</button>'
                        );
                        sync();
                    } else {
                        $chip.remove();
                        T.toast('آپلود «' + file.name + '» ناموفق بود: ' + T.errorMessage(res && res.data), 'error');
                    }
                }).fail(function () {
                    $chip.remove();
                    T.toast('آپلود «' + file.name + '» ناموفق بود', 'error');
                });
            }

            function handle(files) {
                for (var i = 0; i < files.length; i++) { upload(files[i]); }
            }

            $up.on('click', '[data-uploader-pick]', function (e) {
                e.preventDefault();
                $input.trigger('click');
            });
            $input.on('change', function () {
                handle(this.files);
                this.value = '';
            });
            $up.find('.it-dropzone').on('dragover dragenter', function (e) {
                e.preventDefault();
                $(this).addClass('is-dragover');
            }).on('dragleave drop', function (e) {
                e.preventDefault();
                $(this).removeClass('is-dragover');
                if (e.type === 'drop' && e.originalEvent.dataTransfer) {
                    handle(e.originalEvent.dataTransfer.files);
                }
            });
            $up.on('click', '.it-file__remove', function () {
                var $chip = $(this).closest('.it-file');
                $.post(window.ajaxurl, { action: 'ishop_delete_ticket_file', nonce: deleteNonce, file_id: $chip.attr('data-file-id') });
                $chip.remove();
                sync();
            });

            $up.data('reset', function () {
                $list.empty();
                $ids.val('');
            });
            $up.data('busy', function () {
                return $list.find('.is-uploading').length > 0;
            });
        }

        $t.find('[data-ticket-uploader]').each(function () { initUploader($(this)); });

        /* Existing ticket: status / priority */
        function applyState(data) {
            if (data.badges !== undefined) { $wrap.find('[data-ticket-badges]').html(data.badges); }
            if (data.info !== undefined) { $t.find('[data-ticket-info]').html(data.info); }
            if (data.status) { $t.find('[data-ticket-field="status"]').val(data.status).data('current', data.status); }
            if (data.priority) { $t.find('[data-ticket-field="priority"]').val(data.priority).data('current', data.priority); }
        }

        $t.find('[data-ticket-field]').each(function () {
            $(this).data('current', $(this).val());
        }).on('change', function () {
            var $sel = $(this);
            $sel.prop('disabled', true);
            T.ajax('ishop_ticket_admin_update', { nonce: nonce, ticket_id: ticketId, field: $sel.attr('data-ticket-field'), value: $sel.val() })
                .then(function (data) {
                    applyState(data);
                    T.toast(data.message, 'success');
                }, function (message) {
                    $sel.val($sel.data('current'));
                    T.toast(message, 'error');
                })
                .always(function () { $sel.prop('disabled', false); });
        });

        /* Existing ticket: reply */
        var $composer = $t.find('#ticket-composer');
        var $reply = $composer.find('[data-ticket-reply]');
        var $uploader = $composer.find('[data-ticket-uploader]');

        $t.on('click', '[data-ticket-jump]', function (e) {
            e.preventDefault();
            $composer.get(0).scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function () { $reply.trigger('focus'); }, 350);
        });

        function send() {
            var $btn = $composer.find('[data-ticket-send]');
            var files = $uploader.find('[data-uploader-ids]').val();
            if ($uploader.data('busy') && $uploader.data('busy')()) {
                T.toast('صبر کنید تا آپلود فایل‌ها تمام شود', 'warning');
                return;
            }
            if (!$.trim($reply.val()) && !files) {
                T.toast('متن پاسخ را بنویسید یا فایلی پیوست کنید', 'warning');
                $reply.trigger('focus');
                return;
            }
            T.busy($btn, true);
            T.ajax('ishop_ticket_admin_reply', {
                nonce: nonce,
                ticket_id: ticketId,
                content: $reply.val(),
                files: files,
                status: $composer.find('[data-ticket-next-status]').val()
            }).then(function (data) {
                var $thread = $t.find('[data-ticket-thread]').html(data.thread);
                applyState(data);
                $reply.val('');
                if ($uploader.data('reset')) { $uploader.data('reset')(); }
                T.toast(data.message, 'success');
                var last = $thread.children().last().get(0);
                if (last) { last.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
            }, function (message) {
                T.toast(message, 'error');
            }).always(function () {
                T.busy($btn, false);
            });
        }

        $composer.on('click', '[data-ticket-send]', function (e) {
            e.preventDefault();
            send();
        });
        $reply.on('keydown', function (e) {
            if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
                e.preventDefault();
                send();
            }
        });
        // The composer lives inside #post; Enter in it must never submit the edit form.
        $composer.on('keydown', 'input, select', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); }
        });
    };

    /* @@TYPES@@ */

})(jQuery);
