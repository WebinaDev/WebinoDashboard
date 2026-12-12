/* ==========================================================================
   iShop tools — shared runtime for every page under "ابزارهای آی شاپ".
   window.ishopTools: modal, confirm dialog, toasts, busy state, ajax,
   declarative confirm/view/bulk-selection hooks, and per-page modules
   keyed on the wrapper's data-ishop-page attribute.
   ========================================================================== */
(function ($) {
    'use strict';

    var data = window.ishopToolsData || { icons: {}, ajaxUrl: window.ajaxurl };
    var T = window.ishopTools = window.ishopTools || {};
    var stack = [];
    var layer = null;
    var toastBox = null;

    /* ---------------------------------------------------------------- utils */

    var ESC_MAP = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

    T.esc = function (value) {
        return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (c) {
            return ESC_MAP[c];
        });
    };

    /* Escaped text with line breaks preserved. */
    T.text = function (value) {
        return T.esc(value).replace(/\r?\n/g, '<br>');
    };

    T.icon = function (name) {
        return data.icons && data.icons[name] ? data.icons[name] : '';
    };

    T.button = function (label, opts) {
        opts = opts || {};
        var cls = 'it-btn it-btn--' + (opts.variant || 'ghost');
        if (opts.size) { cls += ' it-btn--' + opts.size; }
        if (opts.iconOnly) { cls += ' it-btn--icon'; }
        if (opts.className) { cls += ' ' + opts.className; }
        var inner = (opts.icon ? T.icon(opts.icon) : '') +
            (opts.iconOnly ? '<span class="screen-reader-text">' + T.esc(label) + '</span>' : '<span>' + T.esc(label) + '</span>');
        var title = opts.iconOnly ? ' title="' + T.esc(label) + '" aria-label="' + T.esc(label) + '"' : '';
        var attrs = opts.attrs ? ' ' + opts.attrs : '';
        if (opts.href) {
            return '<a href="' + T.esc(opts.href) + '" class="' + cls + '"' + title + attrs + '>' + inner + '</a>';
        }
        return '<button type="' + (opts.type || 'button') + '" class="' + cls + '"' + title + attrs + '>' + inner + '</button>';
    };

    T.badge = function (text, tone, icon) {
        return '<span class="it-badge it-badge--' + (tone || 'neutral') + '">' + (icon ? T.icon(icon) : '') + '<span>' + T.esc(text) + '</span></span>';
    };

    T.empty = function (text, icon) {
        return '<div class="it-empty"><span class="it-empty__icon">' + T.icon(icon || 'list') + '</span><p>' + T.esc(text) + '</p></div>';
    };

    T.loading = function (text) {
        return '<div class="it-loading"><span class="it-spinner"></span><span>' + T.esc(text || 'در حال بارگذاری...') + '</span></div>';
    };

    T.busy = function (btn, on) {
        var $btn = $(btn);
        $btn.toggleClass('is-busy', !!on).prop('disabled', !!on).attr('aria-busy', on ? 'true' : null);
    };

    /* POST to admin-ajax; resolves with response.data, rejects with a message string. */
    T.ajax = function (action, payload) {
        return $.ajax({
            url: data.ajaxUrl || window.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: $.extend({ action: action }, payload || {})
        }).then(function (res) {
            if (res && res.success) {
                return res.data;
            }
            return $.Deferred().reject(T.errorMessage(res && res.data));
        }, function (xhr) {
            var body = xhr && xhr.responseJSON ? xhr.responseJSON.data : null;
            return $.Deferred().reject(T.errorMessage(body, 'خطا در ارتباط با سرور'));
        });
    };

    T.errorMessage = function (value, fallback) {
        if (value && typeof value === 'object') {
            value = value.message || '';
        }
        return value ? String(value) : (fallback || 'خطای نامشخص');
    };

    function getLayer() {
        if (!layer) {
            layer = document.createElement('div');
            layer.className = 'it-layer';
            document.body.appendChild(layer);
        }
        return layer;
    }

    /* --------------------------------------------------------------- toasts */

    T.toast = function (message, type, timeout) {
        type = type || 'success';
        var icons = { success: 'check-circle', error: 'x-circle', warning: 'alert', info: 'info' };
        if (!toastBox) {
            toastBox = document.createElement('div');
            toastBox.className = 'it-toasts';
            toastBox.setAttribute('aria-live', 'polite');
            getLayer().appendChild(toastBox);
        }
        var el = document.createElement('div');
        el.className = 'it-toast it-toast--' + type;
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        el.innerHTML = T.icon(icons[type] || 'info') +
            '<div class="it-toast__text">' + T.text(message) + '</div>' +
            '<button type="button" class="it-toast__close" aria-label="بستن">' + T.icon('x') + '</button>';
        toastBox.appendChild(el);

        var remove = function () {
            if (!el.parentNode) { return; }
            el.classList.add('is-leaving');
            setTimeout(function () { if (el.parentNode) { el.parentNode.removeChild(el); } }, 200);
        };
        el.querySelector('.it-toast__close').addEventListener('click', remove);
        setTimeout(remove, timeout || (type === 'error' ? 6000 : 4000));
        return el;
    };

    /* ---------------------------------------------------------------- modal */

    function focusables(root) {
        return $(root).find('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')
            .filter(':visible').toArray();
    }

    function setContent(target, content) {
        if (content === undefined || content === null) { return; }
        if (typeof content === 'string') {
            target.innerHTML = content;
        } else {
            $(target).empty().append(content);
        }
    }

    /**
     * Open a modal.
     * opts: title, subtitle, icon, badge (html), body (html|node), footer (html|node),
     *       size (sm|md|lg|xl), className, closable (default true), onClose(handle)
     */
    T.modal = function (opts) {
        opts = opts || {};
        var closable = opts.closable !== false;
        var root = document.createElement('div');
        root.className = 'it-modal' + (opts.size ? ' it-modal--' + opts.size : '') + (opts.className ? ' ' + opts.className : '');
        root.setAttribute('role', 'dialog');
        root.setAttribute('aria-modal', 'true');

        var titleId = 'it-modal-title-' + Date.now() + Math.floor(Math.random() * 1000);
        var head = '';
        if (opts.title !== false && opts.title !== undefined) {
            head = '<div class="it-modal__head">' +
                '<div class="it-modal__heading">' +
                (opts.icon ? '<span class="it-modal__icon">' + T.icon(opts.icon) + '</span>' : '') +
                '<div><h2 class="it-modal__title" id="' + titleId + '">' + T.esc(opts.title) + '</h2>' +
                '<span class="it-modal__subtitle" data-it-subtitle>' + (opts.subtitle ? T.esc(opts.subtitle) : '') + '</span></div>' +
                '</div>' +
                '<div class="it-modal__head-end"><span data-it-badge>' + (opts.badge || '') + '</span>' +
                (closable ? T.button('بستن', { variant: 'ghost', size: 'sm', icon: 'x', iconOnly: true, attrs: 'data-it-close' }) : '') +
                '</div></div>';
            root.setAttribute('aria-labelledby', titleId);
        }

        root.innerHTML = '<div class="it-modal__backdrop"' + (closable ? ' data-it-close' : '') + '></div>' +
            '<div class="it-modal__dialog">' + head +
            '<div class="it-modal__body"></div>' +
            '<div class="it-modal__foot" hidden></div>' +
            '</div>';

        var handle = {
            el: root,
            dialog: root.querySelector('.it-modal__dialog'),
            body: root.querySelector('.it-modal__body'),
            foot: root.querySelector('.it-modal__foot'),
            opener: document.activeElement,
            closed: false,
            setBody: function (content) { setContent(handle.body, content); return handle; },
            setFooter: function (content) {
                setContent(handle.foot, content);
                handle.foot.hidden = !content;
                return handle;
            },
            setBadge: function (html) {
                var slot = root.querySelector('[data-it-badge]');
                if (slot) { slot.innerHTML = html || ''; }
                return handle;
            },
            setSubtitle: function (text) {
                var slot = root.querySelector('[data-it-subtitle]');
                if (slot) { slot.textContent = text || ''; }
                return handle;
            },
            loading: function (text) { return handle.setBody(T.loading(text)); },
            close: function (result) {
                if (handle.closed) { return; }
                handle.closed = true;
                root.classList.add('is-closing');
                stack.splice(stack.indexOf(handle), 1);
                setTimeout(function () {
                    if (root.parentNode) { root.parentNode.removeChild(root); }
                    if (!stack.length) { document.body.classList.remove('it-scroll-lock'); }
                }, 160);
                if (handle.opener && handle.opener.focus && document.contains(handle.opener)) {
                    try { handle.opener.focus({ preventScroll: true }); } catch (e) { /* ignore */ }
                }
                if (typeof opts.onClose === 'function') { opts.onClose(handle, result); }
            },
            closable: closable
        };

        if (opts.dialogClass) { handle.dialog.classList.add(opts.dialogClass); }
        handle.setBody(opts.body === undefined ? '' : opts.body);
        if (opts.footer) { handle.setFooter(opts.footer); }

        $(root).on('click', '[data-it-close]', function (e) {
            e.preventDefault();
            if (handle.closable) { handle.close(false); }
        });

        getLayer().appendChild(root);
        stack.push(handle);
        document.body.classList.add('it-scroll-lock');

        setTimeout(function () {
            var target = handle.dialog.querySelector('[data-it-autofocus]') || focusables(handle.dialog)[0];
            if (target) { try { target.focus({ preventScroll: true }); } catch (e) { /* ignore */ } }
        }, 30);

        return handle;
    };

    T.closeAllModals = function () {
        stack.slice().forEach(function (h) { h.close(false); });
    };

    $(document).on('keydown.ishopTools', function (e) {
        var top = stack[stack.length - 1];
        if (!top) { return; }
        if (e.key === 'Escape' && top.closable) {
            e.preventDefault();
            top.close(false);
        } else if (e.key === 'Tab') {
            var items = focusables(top.dialog);
            if (!items.length) { return; }
            var first = items[0];
            var last = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            } else if (!top.dialog.contains(document.activeElement)) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    /* -------------------------------------------------------- confirm dialog */

    /**
     * opts: string message, or {title, message, confirmLabel, cancelLabel, tone: danger|primary}
     * Resolves true when confirmed, false otherwise.
     */
    T.confirm = function (opts) {
        if (typeof opts === 'string') { opts = { message: opts }; }
        opts = opts || {};
        var tone = opts.tone || 'danger';
        var deferred = $.Deferred();
        var settled = false;

        var body = '<div class="it-dialog__content">' +
            '<span class="it-dialog__icon">' + T.icon(tone === 'danger' ? 'alert' : 'help') + '</span>' +
            '<div><h3 class="it-dialog__title">' + T.esc(opts.title || 'تایید عملیات') + '</h3>' +
            '<p class="it-dialog__message">' + T.esc(opts.message || 'آیا از انجام این عملیات اطمینان دارید؟') + '</p></div>' +
            '</div>';

        var footer = T.button(opts.confirmLabel || 'تایید', { variant: 'primary', icon: tone === 'danger' ? 'check' : 'check', attrs: 'data-it-dialog-ok data-it-autofocus' }) +
            T.button(opts.cancelLabel || 'انصراف', { variant: 'ghost', attrs: 'data-it-close' });

        var handle = T.modal({
            title: false,
            size: 'sm',
            className: 'it-dialog it-dialog--' + tone,
            body: body,
            footer: footer,
            onClose: function () {
                if (!settled) { settled = true; deferred.resolve(false); }
            }
        });
        handle.body.style.padding = '0';
        handle.body.style.background = 'var(--it-surface)';

        $(handle.el).on('click', '[data-it-dialog-ok]', function () {
            settled = true;
            deferred.resolve(true);
            handle.close(true);
        });

        return deferred.promise();
    };

    /* ------------------------------------------------ declarative: confirm */

    function confirmOptions(el) {
        return {
            message: el.getAttribute('data-it-confirm'),
            title: el.getAttribute('data-it-confirm-title') || undefined,
            confirmLabel: el.getAttribute('data-it-confirm-label') || undefined,
            tone: el.getAttribute('data-it-confirm-tone') || 'danger'
        };
    }

    $(document).on('click', 'a[data-it-confirm], button[data-it-confirm]', function (e) {
        var el = this;
        if (el.__itConfirmed) {
            el.__itConfirmed = false;
            return;
        }
        e.preventDefault();
        e.stopImmediatePropagation();
        T.confirm(confirmOptions(el)).then(function (ok) {
            if (!ok) { return; }
            if (el.tagName === 'A') {
                T.busy(el, true);
                if (el.target === '_blank') {
                    window.open(el.href, '_blank');
                    T.busy(el, false);
                } else {
                    window.location.href = el.href;
                }
            } else {
                el.__itConfirmed = true;
                el.click();
            }
        });
    });

    $(document).on('submit', 'form[data-it-confirm]', function (e) {
        var form = this;
        if (form.__itConfirmed) { return; }
        e.preventDefault();
        T.confirm(confirmOptions(form)).then(function (ok) {
            if (!ok) { return; }
            form.__itConfirmed = true;
            T.busy($(form).find('[type="submit"]'), true);
            HTMLFormElement.prototype.submit.call(form);
        });
    });

    /* --------------------------------------------------- declarative: view */

    /* <button data-it-view="template-id" data-it-view-title=".." data-it-view-icon=".." data-it-view-size="md">
       <template id="template-id">body</template> <template id="template-id-foot">footer</template> */
    $(document).on('click', '[data-it-view]', function (e) {
        e.preventDefault();
        var id = this.getAttribute('data-it-view');
        var tpl = document.getElementById(id);
        if (!tpl) { return; }
        var foot = document.getElementById(id + '-foot');
        var badge = document.getElementById(id + '-badge');
        T.modal({
            title: this.getAttribute('data-it-view-title') || 'جزئیات',
            subtitle: this.getAttribute('data-it-view-subtitle') || '',
            icon: this.getAttribute('data-it-view-icon') || 'eye',
            size: this.getAttribute('data-it-view-size') || 'md',
            badge: badge ? badge.innerHTML : '',
            body: tpl.innerHTML,
            footer: (foot ? foot.innerHTML : '') + T.button('بستن', { variant: 'ghost', attrs: 'data-it-close' })
        });
    });

    /* ------------------------------------------ declarative: bulk selection */

    /* Scope: [data-it-select-scope] (optional data-it-select-noun)
       Items: [data-it-select-item] (optional data-it-group="id" on parents, data-it-parent="id" on children)
       Select all: [data-it-select-all]; count: [data-it-selection-count]; controls: [data-it-requires-selection] */
    T.selection = {
        items: function (scope) {
            return $(scope).find('[data-it-select-item]');
        },
        checked: function (scope) {
            return $(scope).find('[data-it-select-item]:checked');
        },
        values: function (scope) {
            return T.selection.checked(scope).map(function () { return this.value; }).get();
        },
        refresh: function (scope) {
            var $scope = $(scope);
            var $items = T.selection.items($scope);
            var count = $items.filter(':checked').length;
            var noun = $scope.attr('data-it-select-noun') || 'مورد';

            $items.each(function () {
                $(this).closest('tr').toggleClass('is-selected', this.checked);
            });

            var all = $scope.find('[data-it-select-all]').get(0);
            if (all) {
                all.checked = count > 0 && count === $items.length;
                all.indeterminate = count > 0 && count < $items.length;
            }

            var $count = $scope.find('[data-it-selection-count]');
            $count.toggleClass('is-active', count > 0)
                .find('span').text(count > 0 ? count + ' ' + noun + ' انتخاب شده' : 'موردی انتخاب نشده');

            $scope.find('[data-it-requires-selection]').prop('disabled', count === 0);
            $scope.trigger('it:selection', [count]);
        }
    };

    $(document).on('change', '[data-it-select-scope] [data-it-select-all]', function () {
        var $scope = $(this).closest('[data-it-select-scope]');
        T.selection.items($scope).prop('checked', this.checked).prop('indeterminate', false);
        T.selection.refresh($scope);
    });

    $(document).on('change', '[data-it-select-scope] [data-it-select-item]', function () {
        var $scope = $(this).closest('[data-it-select-scope]');
        var group = this.getAttribute('data-it-group');
        var parent = this.getAttribute('data-it-parent');

        if (group) {
            this.indeterminate = false;
            $scope.find('[data-it-parent="' + group + '"]').prop('checked', this.checked);
        } else if (parent) {
            var $children = $scope.find('[data-it-parent="' + parent + '"]');
            var checked = $children.filter(':checked').length;
            var head = $scope.find('[data-it-group="' + parent + '"]').get(0);
            if (head) {
                head.checked = checked > 0 && checked === $children.length;
                head.indeterminate = checked > 0 && checked < $children.length;
            }
        }
        T.selection.refresh($scope);
    });

    /* Bulk action forms: [data-it-bulk-form] with a [data-it-bulk-select] and items in the same scope. */
    $(document).on('submit', 'form[data-it-bulk-form]', function (e) {
        var form = this;
        if (form.__itConfirmed) { return; }
        e.preventDefault();

        var $form = $(form);
        var $scope = $form.closest('[data-it-select-scope]');
        if (!$scope.length) { $scope = $form; }
        var select = $form.find('[data-it-bulk-select]').get(0);
        var count = T.selection.checked($scope).length;

        if (!select || !select.value) {
            T.toast('لطفا یک عملیات را انتخاب کنید', 'warning');
            return;
        }
        if (count === 0) {
            T.toast('لطفا حداقل یک مورد را انتخاب کنید', 'warning');
            return;
        }

        var option = select.options[select.selectedIndex];
        T.confirm({
            title: option.text,
            message: 'آیا از اعمال «' + option.text + '» روی ' + count + ' مورد انتخاب‌شده اطمینان دارید؟',
            confirmLabel: 'اعمال',
            tone: option.getAttribute('data-tone') || 'primary'
        }).then(function (ok) {
            if (!ok) { return; }
            form.__itConfirmed = true;
            T.busy($form.find('[type="submit"]'), true);
            HTMLFormElement.prototype.submit.call(form);
        });
    });

    /* ----------------------------------------------------------- bootstrap */

    T.pages = T.pages || {};

    $(function () {
        $('[data-it-select-scope]').each(function () { T.selection.refresh(this); });

        $('.ishop-tools[data-ishop-page]').each(function () {
            var page = this.getAttribute('data-ishop-page');
            if (typeof T.pages[page] === 'function') {
                T.pages[page]($(this));
            }
        });
    });

    /* ===================================================================
       Page modules
       =================================================================== */

    /* ----------------------------------------- Attribute categories */

    T.pages['ishop-attribute-categories'] = function ($wrap) {
        var $list = $('#categories-wrapper');
        var nextIndex = parseInt($wrap.attr('data-next-index'), 10) || 0;

        function initSelect2(element) {
            if (!$.fn.select2) { return; }
            $(element).select2({
                placeholder: 'ویژگی‌ها را انتخاب کنید...',
                dir: 'rtl',
                width: '100%'
            });
        }

        function togglePlaceholder() {
            $('#no-category-placeholder').toggle($list.find('.category-group').length === 0);
        }

        $list.find('.attribute-select').each(function () { initSelect2(this); });

        $('#add-category').on('click', function () {
            var index = Math.max(nextIndex, $list.find('.category-group').length);
            nextIndex = index + 1;

            var $group = $($('#category-template').html().replace(/__INDEX__/g, index));
            var $select = $group.find('.attribute-select-template');
            $list.append($group);
            initSelect2($select);
            $select.removeClass('attribute-select-template').addClass('attribute-select');
            togglePlaceholder();
            $group.find('input[type="text"]').trigger('focus');
            $group.get(0).scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        $list.on('click', '.remove-category', function () {
            var $group = $(this).closest('.category-group');
            var name = $group.find('input[name$="[name]"]').val();
            T.confirm({
                title: 'حذف دسته‌بندی',
                message: 'دسته‌بندی' + (name ? ' «' + name + '»' : '') + ' از فهرست حذف می‌شود. برای اعمال نهایی، تغییرات را ذخیره کنید.',
                confirmLabel: 'حذف'
            }).then(function (ok) {
                if (!ok) { return; }
                $group.fadeOut(200, function () {
                    $group.remove();
                    togglePlaceholder();
                });
            });
        });

        $list.on('input', 'input[name$="[name]"]', function () {
            var title = $(this).val() || 'دسته‌بندی جدید';
            $(this).closest('.category-group').find('.category-title').text($(this).val() ? 'دسته‌بندی: ' + title : title);
        });
    };

    /* ------------------------------------- Advanced product manager */

    T.pages['advanced-product-manager'] = function ($wrap) {
        var $scope = $wrap.find('[data-it-select-scope]');
        var $form = $('#bulk-update-form');

        $wrap.on('change', '[data-apm-manage-stock]', function () {
            $(this).siblings('span').text(this.checked ? 'فعال' : 'غیرفعال');
        });

        $('#bulk-update-btn').on('click', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var $checked = T.selection.checked($scope);
            var bulkField = $('#bulk-field').val();
            var bulkAction = $('#bulk-action').val();
            var bulkType = $('#bulk-type').val();
            var bulkValue = $('#bulk-value').val();

            if ($checked.length === 0) {
                T.toast('لطفاً حداقل یک محصول را انتخاب کنید.', 'warning');
                return;
            }

            if (!bulkValue || parseFloat(bulkValue) <= 0) {
                T.toast('لطفاً مقدار معتبری وارد کنید.', 'warning');
                $('#bulk-value').trigger('focus');
                return;
            }

            var fieldName = bulkField === 'sale_price' ? 'قیمت فروش ویژه' : 'قیمت عادی';
            var actionName = bulkAction === 'increase' ? 'افزایش' : 'کاهش';
            var typeName = bulkType === 'percentage' ? 'درصدی' : 'مبلغ ثابت';
            var unitName = bulkType === 'percentage' ? ' درصد' : '';

            T.confirm({
                title: 'به‌روزرسانی دسته‌جمعی قیمت',
                message: 'آیا از ' + actionName + ' ' + typeName + ' ' + bulkValue + unitName +
                    ' برای ' + fieldName + ' در ' + $checked.length + ' محصول انتخاب شده مطمئن هستید؟\nاین عملیات غیرقابل بازگشت است.',
                confirmLabel: 'اعمال تغییرات'
            }).then(function (ok) {
                if (!ok) { return; }

                $form.find('input[name="bulk_ids[]"]').remove();
                $checked.each(function () {
                    $('<input>', { type: 'hidden', name: 'bulk_ids[]', value: this.value }).appendTo($form);
                });

                T.busy($btn, true);
                HTMLFormElement.prototype.submit.call($form.get(0));
            });
        });
    };

    /* ------------------------------------------------ Bulk invoices */

    T.pages['ishop-bulk-invoices'] = function ($wrap) {
        var printUrl = $wrap.attr('data-print-url');
        var $scope = $wrap.find('[data-it-select-scope]');

        $wrap.on('click', '[data-print-type]', function () {
            var orderIds = T.selection.values($scope);
            if (orderIds.length === 0) {
                T.toast('لطفاً حداقل یک سفارش را انتخاب کنید', 'warning');
                return;
            }
            window.open(printUrl + '?action=bulk_print_invoices&type=' + encodeURIComponent(this.getAttribute('data-print-type')) + '&order_ids=' + orderIds.join(','), '_blank');
        });
    };

    /* ------------------------------------ Stock / sale notifications */

    T.pages['stock-notifications'] = T.pages['sale-notifications'] = function ($wrap) {
        var nonce = $wrap.attr('data-nonce');
        var type = $wrap.attr('data-type');
        var i18n = {};
        try { i18n = JSON.parse($wrap.attr('data-i18n') || '{}'); } catch (e) { /* defaults below */ }

        var $container = $('#sn-products-list');
        var $pagination = $('#sn-pagination');
        var $search = $('#sn-product-search');
        var $total = $('#sn-total');
        var searchTimeout;
        var currentPage = 1;
        var request = 0;

        function call(action, payload) {
            return T.ajax(action, $.extend({ nonce: nonce, type: type }, payload));
        }

        function loadProducts(search, page) {
            currentPage = page || 1;
            $container.html('<div class="it-card">' + T.loading() + '</div>');
            $pagination.empty();

            var token = ++request;
            call('ishop_notif_get_products', { search: search || '', paged: currentPage }).then(function (res) {
                if (token !== request) { return; }
                $total.text((res.total || 0) + ' محصول دارای درخواست');
                renderProducts(res.products);
                renderPagination(res.page, res.total_pages);
            }, function (message) {
                if (token !== request) { return; }
                $container.html('<div class="it-card">' + T.empty(message || 'خطا در بارگذاری اطلاعات', 'alert') + '</div>');
            });
        }

        function renderProducts(products) {
            if (!products || !products.length) {
                $container.html('<div class="it-card">' + T.empty(i18n.empty || 'موردی یافت نشد', 'bell') + '</div>');
                return;
            }

            var html = '';
            products.forEach(function (product) {
                var rows = '';
                product.users.forEach(function (user) {
                    rows += '<tr>' +
                        '<td><span class="it-cell-title">' + T.esc(user.user_name) + '</span>' +
                        (user.user_email ? '<span class="it-cell-sub it-ltr">' + T.esc(user.user_email) + '</span>' : '') + '</td>' +
                        '<td>' + (user.methods ? T.esc(user.methods) : '<span class="it-muted">—</span>') + '</td>' +
                        '<td><span class="it-muted it-nowrap">' + T.esc(user.registered) + '</span></td>' +
                        '<td>' + (user.is_notified ? T.badge('ارسال شده', 'success', 'check') : T.badge('در انتظار', 'warning', 'clock')) + '</td>' +
                        '<td class="it-col-actions">' + T.button('حذف درخواست', { variant: 'danger', size: 'sm', icon: 'trash', iconOnly: true, className: 'sn-delete-request', attrs: 'data-request-id="' + T.esc(user.id) + '"' }) + '</td>' +
                        '</tr>';
                });

                var on = product.status_class === 'instock';
                html += '<div class="it-card sn-product-card" data-product-id="' + T.esc(product.id) + '">' +
                    '<div class="it-card__head">' +
                    '<div class="it-inline">' +
                    '<a class="it-card__title" href="' + T.esc(product.edit_link) + '" target="_blank" rel="noopener">' + T.icon('package') + T.esc(product.title) + '</a>' +
                    T.badge(product.status_label, on ? 'success' : 'danger', on ? 'check-circle' : 'x-circle') +
                    '<span class="it-badge it-badge--neutral">' + T.icon('users') + '<span>' + T.esc(product.user_count) + ' درخواست</span></span>' +
                    (product.pending_count ? '<span class="it-badge it-badge--warning">' + T.icon('clock') + '<span>' + T.esc(product.pending_count) + ' در انتظار</span></span>' : '') +
                    '</div>' +
                    '<div class="it-card__tools">' +
                    T.button(i18n.send_label || 'ارسال', { variant: product.action_needed ? 'primary' : 'ghost', size: 'sm', icon: 'send', className: 'sn-send-notifications', attrs: 'data-product-id="' + T.esc(product.id) + '"' }) +
                    '</div>' +
                    '</div>' +
                    (rows ? '<div class="it-table-wrap"><table class="it-table"><thead><tr>' +
                        '<th>کاربر</th><th>روش اطلاع‌رسانی</th><th>تاریخ ثبت</th><th>وضعیت</th><th class="it-col-actions"></th>' +
                        '</tr></thead><tbody>' + rows + '</tbody></table></div>' : '') +
                    '</div>';
            });

            $container.html(html);
        }

        function renderPagination(page, totalPages) {
            page = parseInt(page, 10) || 1;
            totalPages = parseInt(totalPages, 10) || 0;
            if (totalPages < 2) {
                $pagination.empty();
                return;
            }

            var html = '<button type="button" class="page-numbers sn-page-btn" data-page="' + (page - 1) + '"' + (page <= 1 ? ' disabled' : '') + '>' + T.icon('chevron-right') + '<span>قبلی</span></button>';
            for (var i = 1; i <= totalPages; i++) {
                html += '<button type="button" class="page-numbers sn-page-btn' + (i === page ? ' current' : '') + '" data-page="' + i + '">' + i + '</button>';
            }
            html += '<button type="button" class="page-numbers sn-page-btn" data-page="' + (page + 1) + '"' + (page >= totalPages ? ' disabled' : '') + '><span>بعدی</span>' + T.icon('chevron-left') + '</button>';

            $pagination.html(html);
        }

        $pagination.on('click', '.sn-page-btn', function () {
            var page = parseInt($(this).data('page'), 10);
            if (page > 0) {
                loadProducts($search.val(), page);
                $wrap.get(0).scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });

        $container.on('click', '.sn-send-notifications', function () {
            var $btn = $(this);
            T.confirm({
                title: i18n.send_label || 'ارسال اعلان',
                message: i18n.confirm_send,
                confirmLabel: 'ارسال',
                tone: 'primary'
            }).then(function (ok) {
                if (!ok) { return; }
                T.busy($btn, true);
                call('ishop_notif_send', { product_id: $btn.data('product-id') }).then(function (res) {
                    T.toast(res && res.message ? res.message : 'اعلان‌ها ارسال شد.', 'success');
                    loadProducts($search.val(), currentPage);
                }, function (message) {
                    T.toast((i18n.error || 'خطایی رخ داده است.') + ' ' + message, 'error');
                    T.busy($btn, false);
                });
            });
        });

        $container.on('click', '.sn-delete-request', function () {
            var $btn = $(this);
            T.confirm({ title: 'حذف درخواست', message: i18n.confirm_delete, confirmLabel: 'حذف' }).then(function (ok) {
                if (!ok) { return; }
                T.busy($btn, true);
                call('ishop_notif_delete', { request_id: $btn.data('request-id') }).then(function () {
                    T.toast('درخواست حذف شد.', 'success');
                    loadProducts($search.val(), currentPage);
                }, function (message) {
                    T.toast((i18n.error || 'خطایی رخ داده است.') + ' ' + message, 'error');
                    T.busy($btn, false);
                });
            });
        });

        $search.on('input', function () {
            clearTimeout(searchTimeout);
            var value = $(this).val();
            searchTimeout = setTimeout(function () {
                loadProducts(value, 1);
            }, 300);
        });

        $('#sn-refresh-list').on('click', function () {
            loadProducts($search.val(), currentPage);
        });

        loadProducts('', 1);
    };

    /* ------------------------------------------------ FAQ management */

    T.pages['ishop-faq-management'] = function ($wrap) {
        var nonces = {
            details: $wrap.attr('data-details-nonce'),
            edit: $wrap.attr('data-edit-nonce'),
            answer: $wrap.attr('data-answer-nonce')
        };
        var STATUS = {
            pending: ['در انتظار تایید', 'warning', 'clock'],
            approved: ['تایید شده', 'success', 'check'],
            rejected: ['رد شده', 'danger', 'x']
        };

        function statusBadge(status) {
            var meta = STATUS[status] || [status, 'neutral', ''];
            return T.badge(meta[0], meta[1], meta[2]);
        }

        function segmented(kind, id, current) {
            var items = [['pending', 'در انتظار', 'warning'], ['approved', 'تایید', 'success'], ['rejected', 'رد', 'danger']];
            return '<div class="it-segmented" role="group" aria-label="وضعیت" data-faq-segmented="' + kind + '" data-id="' + T.esc(id) + '">' +
                items.map(function (item) {
                    return '<button type="button" data-status="' + item[0] + '" data-tone="' + item[2] + '"' +
                        (item[0] === current ? ' class="is-active" aria-pressed="true"' : ' aria-pressed="false"') + '>' +
                        T.icon(STATUS[item[0]][2]) + '<span>' + item[1] + '</span></button>';
                }).join('') + '</div>';
        }

        function trimWords(text, count) {
            var words = String(text || '').trim().split(/\s+/);
            return words.length > count ? words.slice(0, count).join(' ') + '…' : words.join(' ');
        }

        function initial(name) {
            return T.esc(String(name || '؟').trim().charAt(0) || '؟');
        }

        function rowOf(faqId) {
            return $wrap.find('tr[data-faq-row="' + faqId + '"]');
        }

        function renderAnswer(answer) {
            return '<article class="it-answer" data-answer-id="' + T.esc(answer.answer_id) + '">' +
                '<header class="it-answer__head">' +
                '<span class="it-avatar' + (answer.is_staff ? ' it-avatar--staff' : '') + '">' + initial(answer.user_display) + '</span>' +
                '<div class="it-answer__who"><span class="it-strong">' + T.esc(answer.user_display) + '</span>' +
                (answer.is_staff ? ' <span class="it-badge it-badge--primary it-badge--sm">' + T.icon('shield') + '<span>پشتیبانی</span></span>' : '') +
                '<span class="it-muted it-small">' + T.esc(answer.created_date_jalali || answer.created_date) + '</span></div>' +
                '<span data-answer-badge>' + statusBadge(answer.status) + '</span>' +
                '</header>' +
                '<div class="it-answer__body" data-answer-view><p class="it-prose">' + T.esc(answer.answer_text) + '</p></div>' +
                '<div class="it-answer__edit" data-answer-edit hidden>' +
                '<textarea rows="4" data-answer-input>' + T.esc(answer.answer_text) + '</textarea>' +
                '<div class="it-inline it-edit-actions">' +
                T.button('ذخیره', { variant: 'primary', size: 'sm', icon: 'save', attrs: 'data-answer-save' }) +
                T.button('انصراف', { variant: 'ghost', size: 'sm', attrs: 'data-answer-cancel' }) +
                '<span class="it-muted it-small">Ctrl + Enter برای ذخیره</span>' +
                '</div></div>' +
                '<footer class="it-answer__foot">' +
                segmented('answer', answer.answer_id, answer.status) +
                '<div class="it-actions">' +
                T.button('ویرایش پاسخ', { variant: 'ghost', size: 'sm', icon: 'edit', iconOnly: true, attrs: 'data-answer-edit-toggle' }) +
                T.button('حذف پاسخ', { variant: 'danger', size: 'sm', icon: 'trash', iconOnly: true, attrs: 'data-answer-delete' }) +
                '</div></footer>' +
                '</article>';
        }

        function renderBody(faq) {
            var thumb = faq.product_thumb
                ? '<img class="it-faq-product__thumb" src="' + T.esc(faq.product_thumb) + '" alt="">'
                : '<span class="it-faq-product__thumb it-faq-product__thumb--empty">' + T.icon('package') + '</span>';
            var productTitle = faq.product_url
                ? '<a href="' + T.esc(faq.product_url) + '" target="_blank" rel="noopener">' + T.esc(faq.product_title) + '</a>'
                : T.esc(faq.product_title);
            var asker = '<span class="it-strong">' + T.esc(faq.user_display) + '</span>' +
                (parseInt(faq.is_buyer, 10) ? ' <span class="it-badge it-badge--success it-badge--sm">' + T.icon('check') + '<span>خریدار</span></span>' : '');

            var answers = faq.answers || [];

            return '' +
                /* Context */
                '<section class="it-section it-faq-context">' +
                '<div class="it-faq-product">' + thumb +
                '<div class="it-faq-product__text"><span class="it-meta__label">محصول</span><span class="it-faq-product__title">' + productTitle + '</span></div>' +
                (faq.product_edit_url ? T.button('ویرایش محصول', { variant: 'ghost', size: 'sm', icon: 'edit', href: faq.product_edit_url, attrs: 'target="_blank" rel="noopener"' }) : '') +
                '</div>' +
                '<div class="it-meta-grid">' +
                meta('user', 'پرسش‌کننده', asker) +
                meta('mail', 'ایمیل', faq.user_email ? '<a class="it-ltr" href="mailto:' + T.esc(faq.user_email) + '">' + T.esc(faq.user_email) + '</a>' : '—') +
                meta('calendar', 'تاریخ ثبت', T.esc(faq.created_date_jalali || faq.created_date)) +
                meta('message', 'تعداد پاسخ', '<span data-faq-answer-total>' + answers.length + '</span>') +
                '</div>' +
                '</section>' +

                /* Question */
                '<section class="it-section">' +
                '<div class="it-section__head"><h3 class="it-section__title">' + T.icon('help') + 'متن پرسش</h3>' +
                T.button('ویرایش', { variant: 'ghost', size: 'sm', icon: 'edit', attrs: 'data-faq-edit-toggle' }) + '</div>' +
                '<div data-faq-display><div class="it-quote"><p class="it-prose" data-faq-text>' + T.esc(faq.question_text) + '</p></div></div>' +
                '<div data-faq-edit hidden>' +
                '<textarea rows="4" data-faq-input>' + T.esc(faq.question_text) + '</textarea>' +
                '<div class="it-inline it-edit-actions">' +
                T.button('ذخیره', { variant: 'primary', size: 'sm', icon: 'save', attrs: 'data-faq-save' }) +
                T.button('انصراف', { variant: 'ghost', size: 'sm', attrs: 'data-faq-edit-toggle' }) +
                '<span class="it-muted it-small">Ctrl + Enter برای ذخیره</span>' +
                '</div></div>' +
                '<div class="it-faq-status"><span class="it-label">وضعیت انتشار پرسش</span>' + segmented('faq', faq.faq_id, faq.status) + '</div>' +
                '</section>' +

                /* Answers */
                '<section class="it-section">' +
                '<div class="it-section__head"><h3 class="it-section__title">' + T.icon('message') + 'پاسخ‌ها <span class="it-count">' + answers.length + '</span></h3></div>' +
                (answers.length ? '<div class="it-answers">' + answers.map(renderAnswer).join('') + '</div>' : T.empty('هنوز پاسخی برای این پرسش ثبت نشده است.', 'message')) +
                '</section>' +

                /* Composer */
                '<section class="it-section it-composer">' +
                '<div class="it-section__head"><h3 class="it-section__title">' + T.icon('send') + 'ثبت پاسخ جدید</h3>' +
                '<span class="it-muted it-small">پاسخ مدیر بلافاصله منتشر می‌شود.</span></div>' +
                '<textarea rows="4" id="new-answer-text" placeholder="پاسخ خود را بنویسید..." data-composer-input></textarea>' +
                '<div class="it-inline it-edit-actions" style="justify-content: space-between;">' +
                '<span class="it-muted it-small">Ctrl + Enter برای ارسال</span>' +
                T.button('ثبت پاسخ', { variant: 'primary', icon: 'send', attrs: 'data-composer-submit' }) +
                '</div>' +
                '</section>';
        }

        function meta(icon, label, value) {
            return '<div class="it-meta"><span class="it-meta__icon">' + T.icon(icon) + '</span>' +
                '<div class="it-meta__text"><span class="it-meta__label">' + T.esc(label) + '</span>' +
                '<span class="it-meta__value">' + value + '</span></div></div>';
        }

        function fetchFaq(faqId) {
            return T.ajax('ishop_get_faq_details', { faq_id: faqId, nonce: nonces.details });
        }

        function openFaq(faqId) {
            var current = null;
            var modal = T.modal({
                title: 'پرسش #' + faqId,
                subtitle: 'در حال بارگذاری...',
                icon: 'help',
                size: 'lg',
                body: T.loading(),
                footer: '<div class="it-modal__foot-start">' +
                    T.button('حذف پرسش', { variant: 'danger', icon: 'trash', attrs: 'data-faq-delete disabled' }) + '</div>' +
                    '<div class="it-modal__foot-end">' + T.button('بستن', { variant: 'ghost', attrs: 'data-it-close' }) + '</div>'
            });
            var $m = $(modal.el);

            function load(keepScroll) {
                var scroll = modal.body.scrollTop;
                return fetchFaq(faqId).then(function (faq) {
                    if (modal.closed) { return; }
                    current = faq;
                    modal.setBody(renderBody(faq));
                    modal.setBadge(statusBadge(faq.status));
                    modal.setSubtitle(faq.product_title);
                    $m.find('[data-faq-delete]').prop('disabled', false);
                    if (keepScroll) { modal.body.scrollTop = scroll; }
                    rowOf(faqId).find('[data-faq-answers]').text((faq.answers || []).length);
                }, function (message) {
                    if (modal.closed) { return; }
                    modal.setBody(T.empty('خطا در بارگذاری جزئیات: ' + message, 'alert'));
                    modal.setSubtitle('');
                });
            }

            load(false);

            /* Question: edit */
            $m.on('click', '[data-faq-edit-toggle]', function () {
                var $edit = $m.find('[data-faq-edit]');
                var open = $edit.prop('hidden');
                $edit.prop('hidden', !open);
                $m.find('[data-faq-display]').prop('hidden', open);
                if (open) {
                    $m.find('[data-faq-input]').val(current.question_text).trigger('focus');
                }
            });

            $m.on('click', '[data-faq-save]', function () {
                var $btn = $(this);
                var text = $m.find('[data-faq-input]').val();
                if (!text.trim()) {
                    T.toast('متن پرسش نمی‌تواند خالی باشد', 'warning');
                    return;
                }
                T.busy($btn, true);
                T.ajax('ishop_update_faq', { faq_id: faqId, question_text: text, nonce: nonces.edit }).then(function (message) {
                    current.question_text = text;
                    $m.find('[data-faq-text]').text(text);
                    $m.find('[data-faq-edit]').prop('hidden', true);
                    $m.find('[data-faq-display]').prop('hidden', false);
                    rowOf(faqId).find('[data-faq-question]').text(trimWords(text, 15));
                    T.toast(message || 'تغییرات ذخیره شد', 'success');
                }, function (message) {
                    T.toast(message, 'error');
                }).always(function () {
                    T.busy($btn, false);
                });
            });

            /* Status (question + answers) */
            $m.on('click', '[data-faq-segmented] button', function () {
                var $btn = $(this);
                var $group = $btn.closest('[data-faq-segmented]');
                var kind = $group.attr('data-faq-segmented');
                var id = $group.attr('data-id');
                var status = $btn.attr('data-status');
                if ($btn.hasClass('is-active')) { return; }

                var action = kind === 'faq' ? 'ishop_update_faq_status' : 'ishop_update_answer_status';
                var payload = { status: status, nonce: nonces.edit };
                payload[kind === 'faq' ? 'faq_id' : 'answer_id'] = id;

                $group.find('button').prop('disabled', true);
                T.ajax(action, payload).then(function (message) {
                    $group.find('button').removeClass('is-active').attr('aria-pressed', 'false');
                    $btn.addClass('is-active').attr('aria-pressed', 'true');
                    if (kind === 'faq') {
                        current.status = status;
                        modal.setBadge(statusBadge(status));
                        rowOf(faqId).find('[data-faq-status]').html(statusBadge(status));
                    } else {
                        $group.closest('.it-answer').find('[data-answer-badge]').html(statusBadge(status));
                    }
                    T.toast(message || 'وضعیت تغییر کرد', 'success');
                }, function (message) {
                    T.toast(message, 'error');
                }).always(function () {
                    $group.find('button').prop('disabled', false);
                });
            });

            /* Answers: edit / delete */
            $m.on('click', '[data-answer-edit-toggle], [data-answer-cancel]', function () {
                var $answer = $(this).closest('.it-answer');
                var $edit = $answer.find('[data-answer-edit]');
                var open = $edit.prop('hidden');
                $edit.prop('hidden', !open);
                $answer.find('[data-answer-view]').prop('hidden', open);
                if (open) { $answer.find('[data-answer-input]').trigger('focus'); }
            });

            $m.on('click', '[data-answer-save]', function () {
                var $btn = $(this);
                var $answer = $btn.closest('.it-answer');
                var text = $answer.find('[data-answer-input]').val();
                if (!text.trim()) {
                    T.toast('متن پاسخ نمی‌تواند خالی باشد', 'warning');
                    return;
                }
                T.busy($btn, true);
                T.ajax('ishop_update_answer', { answer_id: $answer.attr('data-answer-id'), answer_text: text, nonce: nonces.edit }).then(function (message) {
                    $answer.find('[data-answer-view] .it-prose').text(text);
                    $answer.find('[data-answer-edit]').prop('hidden', true);
                    $answer.find('[data-answer-view]').prop('hidden', false);
                    T.toast(message || 'تغییرات ذخیره شد', 'success');
                }, function (message) {
                    T.toast(message, 'error');
                }).always(function () {
                    T.busy($btn, false);
                });
            });

            $m.on('click', '[data-answer-delete]', function () {
                var $btn = $(this);
                var $answer = $btn.closest('.it-answer');
                T.confirm({ title: 'حذف پاسخ', message: 'این پاسخ برای همیشه حذف می‌شود. ادامه می‌دهید؟', confirmLabel: 'حذف' }).then(function (ok) {
                    if (!ok) { return; }
                    T.busy($btn, true);
                    T.ajax('ishop_delete_answer', { answer_id: $answer.attr('data-answer-id'), nonce: nonces.edit }).then(function (message) {
                        T.toast(message || 'پاسخ حذف شد', 'success');
                        load(true);
                    }, function (message) {
                        T.toast(message, 'error');
                        T.busy($btn, false);
                    });
                });
            });

            /* Composer */
            $m.on('click', '[data-composer-submit]', function () {
                var $btn = $(this);
                var text = $m.find('[data-composer-input]').val();
                if (!text.trim()) {
                    T.toast('لطفا متن پاسخ را وارد کنید', 'warning');
                    $m.find('[data-composer-input]').trigger('focus');
                    return;
                }
                T.busy($btn, true);
                T.ajax('ishop_admin_add_answer', { faq_id: faqId, answer_text: text, nonce: nonces.answer }).then(function (message) {
                    T.toast(message || 'پاسخ با موفقیت اضافه شد', 'success');
                    load(true);
                }, function (message) {
                    T.toast(message, 'error');
                    T.busy($btn, false);
                });
            });

            /* Ctrl/Cmd + Enter */
            $m.on('keydown', 'textarea', function (e) {
                if (e.key !== 'Enter' || !(e.ctrlKey || e.metaKey)) { return; }
                e.preventDefault();
                var $t = $(this);
                if ($t.is('[data-composer-input]')) { $m.find('[data-composer-submit]').trigger('click'); }
                else if ($t.is('[data-faq-input]')) { $m.find('[data-faq-save]').trigger('click'); }
                else if ($t.is('[data-answer-input]')) { $t.closest('.it-answer').find('[data-answer-save]').trigger('click'); }
            });

            /* Delete question */
            $m.on('click', '[data-faq-delete]', function () {
                var $btn = $(this);
                T.confirm({
                    title: 'حذف پرسش',
                    message: 'این پرسش همراه با همه پاسخ‌هایش برای همیشه حذف می‌شود. ادامه می‌دهید؟',
                    confirmLabel: 'حذف پرسش'
                }).then(function (ok) {
                    if (!ok) { return; }
                    T.busy($btn, true);
                    T.ajax('ishop_delete_faq', { faq_id: faqId, nonce: nonces.edit }).then(function (message) {
                        T.toast(message || 'پرسش با موفقیت حذف شد', 'success');
                        modal.close(true);
                        rowOf(faqId).fadeOut(250, function () {
                            var $scope = $(this).closest('[data-it-select-scope]');
                            $(this).remove();
                            T.selection.refresh($scope);
                        });
                    }, function (message) {
                        T.toast(message, 'error');
                        T.busy($btn, false);
                    });
                });
            });
        }

        $wrap.on('click', '[data-faq-view]', function (e) {
            e.preventDefault();
            openFaq(this.getAttribute('data-faq-view'));
        });
    };

    /* ------------------------------------------------ Club management */

    T.pages['ishop-club'] = function ($wrap) {
        var nonce = $wrap.attr('data-nonce');
        var STATUS = {
            valid: ['معتبر', 'success', 'check-circle'],
            used: ['استفاده‌شده', 'neutral', 'check'],
            expired: ['منقضی‌شده', 'warning', 'clock'],
            revoked: ['لغو‌شده', 'danger', 'x-circle']
        };

        function num(value) {
            return (parseInt(value, 10) || 0).toLocaleString('fa-IR');
        }

        function signed(value) {
            var n = parseInt(value, 10) || 0;
            var tone = n > 0 ? 'plus' : (n < 0 ? 'minus' : 'zero');
            return '<span class="it-club-amount it-club-amount--' + tone + '">' + (n > 0 ? '+' : (n < 0 ? '−' : '')) + num(Math.abs(n)) + '</span>';
        }

        function statusBadge(status) {
            var meta = STATUS[status] || [status, 'neutral', ''];
            return T.badge(meta[0], meta[1], meta[2]);
        }

        function meta(icon, label, value) {
            return '<div class="it-meta"><span class="it-meta__icon">' + T.icon(icon) + '</span>' +
                '<div class="it-meta__text"><span class="it-meta__label">' + T.esc(label) + '</span>' +
                '<span class="it-meta__value">' + value + '</span></div></div>';
        }

        function updateBalance(userId, balance) {
            $wrap.find('tr[data-club-user="' + userId + '"]').each(function () {
                $(this).find('[data-club-balance]').text(num(balance));
                $(this).find('[data-club-adjust]').attr('data-club-current', balance);
            });
        }

        function copy(text) {
            var done = function () { T.toast('کد «' + text + '» کپی شد', 'success'); };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done, function () { T.toast('کپی انجام نشد', 'error'); });
                return;
            }
            var input = document.createElement('textarea');
            input.value = text;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            try { document.execCommand('copy'); done(); } catch (e) { T.toast('کپی انجام نشد', 'error'); }
            document.body.removeChild(input);
        }

        /* ---- details */

        function renderDetails(d) {
            var u = d.user;
            var s = d.summary;
            var contact = (u.phone ? '<span class="it-ltr">' + T.esc(u.phone) + '</span>' : '—');

            var txRows = d.transactions.length ? d.transactions.map(function (tx) {
                var desc = T.esc(tx.description || tx.label);
                if (tx.link) {
                    desc = '<a href="' + T.esc(tx.link) + '" target="_blank" rel="noopener">' + desc + '</a>';
                }
                var sub = [];
                if (tx.coupon) { sub.push('<code class="it-code">' + T.esc(tx.coupon) + '</code>'); }
                if (tx.by) { sub.push('توسط ' + T.esc(tx.by)); }
                return '<tr><td>' + T.badge(tx.label, tx.tone, tx.icon) + '</td>' +
                    '<td>' + signed(tx.amount) + '</td>' +
                    '<td><span class="it-cell-title" style="font-weight:500;">' + desc + '</span>' +
                    (sub.length ? '<span class="it-cell-sub">' + sub.join(' · ') + '</span>' : '') + '</td>' +
                    '<td><span class="it-nowrap">' + T.esc(tx.date) + '</span></td></tr>';
            }).join('') : '<tr class="it-table-empty"><td colspan="4">' + T.empty('تراکنشی ثبت نشده است.', 'coins') + '</td></tr>';

            var couponRows = d.coupons.length ? d.coupons.map(function (c) {
                return '<tr><td><span class="it-inline"><code class="it-code">' + T.esc(c.code) + '</code>' +
                    T.button('کپی کد', { variant: 'ghost', size: 'sm', icon: 'copy', iconOnly: true, attrs: 'data-club-copy="' + T.esc(c.code) + '"' }) + '</span></td>' +
                    '<td>' + T.esc(c.title || '—') + '</td>' +
                    '<td>' + T.badge(c.label, c.tone, c.icon) + '</td>' +
                    '<td><span class="it-nowrap">' + T.esc(c.date) + '</span></td>' +
                    '<td><span class="it-nowrap">' + T.esc(c.expires || '—') + '</span></td></tr>';
            }).join('') : '<tr class="it-table-empty"><td colspan="5">' + T.empty('کاربر هنوز جایزه‌ای دریافت نکرده است.', 'tag') + '</td></tr>';

            return '' +
                '<section class="it-section">' +
                '<div class="it-meta-grid">' +
                meta('coins', 'موجودی فعلی', '<span class="it-strong" data-club-modal-balance>' + num(s.balance) + '</span> امتیاز') +
                meta('activity', 'مجموع دریافتی', num(s.earned)) +
                meta('undo', 'مجموع کسرشده', num(s.spent)) +
                meta('tag', 'جوایز دریافتی', num(s.redemptions)) +
                meta('mail', 'ایمیل', u.email ? '<a class="it-ltr" href="mailto:' + T.esc(u.email) + '">' + T.esc(u.email) + '</a>' : '—') +
                meta('phone', 'موبایل', contact) +
                meta('calendar', 'تاریخ عضویت', T.esc(u.registered)) +
                '</div></section>' +

                '<section class="it-section">' +
                '<div class="it-section__head"><h3 class="it-section__title">' + T.icon('receipt') + 'کدهای تخفیف دریافتی <span class="it-count">' + d.coupons.length + '</span></h3></div>' +
                '<div class="it-table-wrap"><table class="it-table"><thead><tr><th>کد تخفیف</th><th>جایزه</th><th>وضعیت</th><th>تاریخ دریافت</th><th>انقضا</th></tr></thead>' +
                '<tbody>' + couponRows + '</tbody></table></div></section>' +

                '<section class="it-section">' +
                '<div class="it-section__head"><h3 class="it-section__title">' + T.icon('list') + 'تاریخچه امتیاز</h3>' +
                (d.transactions.length >= 100 ? '<span class="it-muted it-small">۱۰۰ تراکنش آخر</span>' : '') + '</div>' +
                '<div class="it-table-wrap"><table class="it-table"><thead><tr><th>نوع</th><th>مقدار</th><th>توضیحات</th><th>تاریخ</th></tr></thead>' +
                '<tbody>' + txRows + '</tbody></table></div></section>';
        }

        function openDetails(userId) {
            var modal = T.modal({
                title: 'جزئیات عضو باشگاه',
                subtitle: 'در حال بارگذاری...',
                icon: 'user',
                size: 'lg',
                body: T.loading()
            });
            var current = null;

            function load() {
                return T.ajax('ishop_club_admin_user', { user_id: userId, nonce: nonce }).then(function (d) {
                    if (modal.closed) { return; }
                    current = d;
                    modal.setSubtitle(d.user.name);
                    modal.setBadge(T.badge(num(d.summary.balance) + ' امتیاز', 'primary', 'coins'));
                    modal.setBody(renderDetails(d));
                    modal.setFooter(
                        '<div class="it-modal__foot-start">' +
                        T.button('تنظیم امتیاز', { variant: 'primary', icon: 'sliders', attrs: 'data-club-modal-adjust' }) +
                        T.button('سفارش‌ها', { variant: 'ghost', icon: 'cart', href: d.user.orders_url, attrs: 'target="_blank" rel="noopener"' }) +
                        T.button('ویرایش کاربر', { variant: 'ghost', icon: 'edit', href: d.user.edit_url, attrs: 'target="_blank" rel="noopener"' }) +
                        '</div><div class="it-modal__foot-end">' + T.button('بستن', { variant: 'ghost', attrs: 'data-it-close' }) + '</div>'
                    );
                }, function (message) {
                    if (modal.closed) { return; }
                    modal.setSubtitle('');
                    modal.setBody(T.empty(message, 'alert'));
                    modal.setFooter('<div class="it-modal__foot-end">' + T.button('بستن', { variant: 'ghost', attrs: 'data-it-close' }) + '</div>');
                });
            }

            $(modal.el).on('click', '[data-club-modal-adjust]', function () {
                if (!current) { return; }
                openAdjust({ id: current.user.id, name: current.user.name, balance: current.summary.balance }, load);
            });
            $(modal.el).on('click', '[data-club-copy]', function () {
                copy(this.getAttribute('data-club-copy'));
            });

            load();
        }

        /* ---- adjust */

        function openAdjust(user, onDone) {
            var direction = 'add';
            var picked = user;

            var who = user
                ? '<div class="it-meta-grid">' +
                    meta('user', 'کاربر', '<span class="it-strong">' + T.esc(user.name) + '</span>') +
                    meta('coins', 'موجودی فعلی', '<span data-club-adjust-balance>' + num(user.balance) + '</span> امتیاز') +
                  '</div>'
                : '<div class="it-field"><label for="club-adjust-user">کاربر</label>' +
                    '<select id="club-adjust-user" data-club-user-picker style="width:100%;"></select>' +
                    '<p class="it-help" data-club-picked-balance>نام، ایمیل یا شماره موبایل کاربر را جستجو کنید.</p></div>';

            var body = '<form class="it-stack" data-club-adjust-form novalidate>' + who +
                '<div class="it-field"><span class="it-label">نوع تغییر</span>' +
                '<div class="it-segmented" role="group" aria-label="نوع تغییر">' +
                '<button type="button" class="is-active" aria-pressed="true" data-direction="add" data-tone="success">' + T.icon('plus') + '<span>افزودن امتیاز</span></button>' +
                '<button type="button" aria-pressed="false" data-direction="deduct" data-tone="danger">' + T.icon('undo') + '<span>کسر امتیاز</span></button>' +
                '</div></div>' +
                '<div class="it-form-grid">' +
                '<div class="it-field"><label for="club-adjust-amount">مقدار امتیاز</label>' +
                '<input type="number" id="club-adjust-amount" min="1" step="1" inputmode="numeric" data-club-amount' + (user ? ' data-it-autofocus' : '') + '></div>' +
                '</div>' +
                '<div class="it-field"><label for="club-adjust-reason">دلیل</label>' +
                '<input type="text" id="club-adjust-reason" maxlength="200" data-club-reason placeholder="مثلاً: هدیه جشنواره پاییزه">' +
                '<p class="it-help">این متن در تاریخچه باشگاه کاربر نمایش داده می‌شود. اگر خالی بماند، متن پیش‌فرض ثبت می‌شود.</p></div>' +
                '</form>';

            var modal = T.modal({
                title: 'افزودن / کسر امتیاز',
                icon: 'coins',
                size: 'md',
                body: body,
                footer: '<div class="it-modal__foot-end">' +
                    T.button('ثبت تغییر', { variant: 'primary', icon: 'check', attrs: 'data-club-adjust-submit' }) +
                    T.button('انصراف', { variant: 'ghost', attrs: 'data-it-close' }) + '</div>'
            });
            var $m = $(modal.el);

            if (!user && $.fn.select2) {
                var $picker = $m.find('[data-club-user-picker]');
                $picker.select2({
                    dir: 'rtl',
                    width: '100%',
                    dropdownParent: $(modal.dialog),
                    placeholder: 'جستجوی کاربر...',
                    minimumInputLength: 2,
                    language: {
                        inputTooShort: function () { return 'حداقل ۲ حرف وارد کنید'; },
                        noResults: function () { return 'کاربری یافت نشد'; },
                        searching: function () { return 'در حال جستجو...'; },
                        errorLoading: function () { return 'خطا در دریافت نتایج'; }
                    },
                    ajax: {
                        url: (window.ishopToolsData && window.ishopToolsData.ajaxUrl) || window.ajaxurl,
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return { action: 'ishop_club_admin_search_users', term: params.term, nonce: nonce };
                        },
                        processResults: function (res) {
                            return { results: (res && res.results) || [] };
                        }
                    }
                }).on('select2:select', function (e) {
                    var item = e.params.data;
                    picked = { id: item.id, name: item.name || item.text, balance: item.balance || 0 };
                    $m.find('[data-club-picked-balance]').html('موجودی فعلی: <span class="it-strong">' + num(picked.balance) + '</span> امتیاز');
                    $m.find('[data-club-amount]').trigger('focus');
                });
                setTimeout(function () { $picker.select2('open'); }, 60);
            }

            $m.on('click', '.it-segmented [data-direction]', function () {
                direction = this.getAttribute('data-direction');
                $(this).addClass('is-active').attr('aria-pressed', 'true')
                    .siblings().removeClass('is-active').attr('aria-pressed', 'false');
            });

            function submit() {
                var $btn = $m.find('[data-club-adjust-submit]');
                var amount = parseInt($m.find('[data-club-amount]').val(), 10) || 0;

                if (!picked) {
                    T.toast('لطفاً کاربر را انتخاب کنید', 'warning');
                    return;
                }
                if (amount <= 0) {
                    T.toast('مقدار امتیاز باید بیشتر از صفر باشد', 'warning');
                    $m.find('[data-club-amount]').trigger('focus');
                    return;
                }
                if (direction === 'deduct' && amount > (parseInt(picked.balance, 10) || 0)) {
                    T.toast('مقدار کسر بیشتر از موجودی کاربر است', 'warning');
                    return;
                }

                T.busy($btn, true);
                T.ajax('ishop_club_admin_adjust', {
                    user_id: picked.id,
                    direction: direction,
                    amount: amount,
                    reason: $m.find('[data-club-reason]').val(),
                    nonce: nonce
                }).then(function (res) {
                    T.toast(res.message, 'success');
                    modal.close(true);
                    if ($wrap.find('tr[data-club-user="' + res.user_id + '"]').length) {
                        updateBalance(res.user_id, res.balance);
                    } else if (!onDone && $wrap.find('[data-it-select-scope]').length) {
                        // New member on the members tab: reload so the row appears.
                        setTimeout(function () { window.location.reload(); }, 900);
                    }
                    if (typeof onDone === 'function') { onDone(res); }
                }, function (message) {
                    T.toast(message, 'error');
                    T.busy($btn, false);
                });
            }

            $m.on('click', '[data-club-adjust-submit]', submit);
            $m.on('submit', '[data-club-adjust-form]', function (e) {
                e.preventDefault();
                submit();
            });
            $m.on('keydown', '[data-club-amount], [data-club-reason]', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submit();
                }
            });
        }

        /* ---- revoke */

        function openRevoke(btn) {
            var $btn = $(btn);
            var txId = btn.getAttribute('data-club-revoke');
            var cost = parseInt(btn.getAttribute('data-club-cost'), 10) || 0;
            var code = btn.getAttribute('data-club-code');

            var modal = T.modal({
                title: 'لغو جایزه',
                subtitle: code,
                icon: 'undo',
                size: 'sm',
                body: '<div class="it-stack">' +
                    '<p style="margin:0;">کد تخفیف <code class="it-code">' + T.esc(code) + '</code> حذف می‌شود و دیگر قابل استفاده نیست. این عملیات قابل بازگشت نیست.</p>' +
                    '<label class="it-switch"><input type="checkbox" data-club-refund checked><span>بازگرداندن <span class="it-strong">' + num(cost) + '</span> امتیاز به کاربر</span></label>' +
                    '</div>',
                footer: '<div class="it-modal__foot-end">' +
                    T.button('لغو جایزه', { variant: 'danger', icon: 'undo', attrs: 'data-club-revoke-ok' }) +
                    T.button('انصراف', { variant: 'ghost', attrs: 'data-it-close data-it-autofocus' }) + '</div>'
            });
            var $m = $(modal.el);

            $m.on('click', '[data-club-revoke-ok]', function () {
                var $ok = $(this);
                T.busy($ok, true);
                T.ajax('ishop_club_admin_revoke', {
                    tx_id: txId,
                    refund: $m.find('[data-club-refund]').is(':checked') ? 1 : 0,
                    nonce: nonce
                }).then(function (res) {
                    T.toast(res.message, 'success');
                    modal.close(true);
                    var $row = $btn.closest('tr');
                    $row.find('[data-club-status]').html(res.badge || statusBadge('revoked'));
                    $row.find('[data-club-coupon-link]').remove();
                    $btn.remove();
                }, function (message) {
                    T.toast(message, 'error');
                    T.busy($ok, false);
                });
            });
        }

        /* ---- bindings */

        $wrap.on('click', '[data-club-details]', function (e) {
            e.preventDefault();
            openDetails(this.getAttribute('data-club-details'));
        });

        $wrap.on('click', '[data-club-adjust]', function (e) {
            e.preventDefault();
            var id = this.getAttribute('data-club-adjust');
            openAdjust(id ? {
                id: id,
                name: this.getAttribute('data-club-name'),
                balance: parseInt(this.getAttribute('data-club-current'), 10) || 0
            } : null);
        });

        $wrap.on('click', '[data-club-revoke]', function (e) {
            e.preventDefault();
            openRevoke(this);
        });

        $wrap.on('click', '[data-club-copy]', function (e) {
            e.preventDefault();
            copy(this.getAttribute('data-club-copy'));
        });
    };

    /* @@PAGES@@ */

})(jQuery);
