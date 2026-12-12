/* iShop MCP admin page — built on the shared ishopTools runtime (ishop-tools.js). */
(function ($) {
    'use strict';

    if (typeof window.ishopMcp === 'undefined' || typeof window.ishopTools === 'undefined') {
        return;
    }

    var T = window.ishopTools;

    function toast(message, ok) {
        T.toast(message, ok === false ? 'error' : 'success');
    }

    function request(action, data) {
        return $.ajax({
            url: ishopMcp.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: $.extend({ action: 'ishop_mcp_' + action, nonce: ishopMcp.nonce }, data || {})
        }).then(function (res) {
            if (!res || !res.success) {
                return $.Deferred().reject(res && res.data ? res.data : { message: 'خطای ناشناخته' });
            }
            return res.data;
        }, function (xhr) {
            var data = xhr && xhr.responseJSON && xhr.responseJSON.data ? xhr.responseJSON.data : { message: 'خطا در ارتباط با سرور' };
            return $.Deferred().reject(data);
        });
    }

    /* Shared confirm dialog; resolves immediately when the button has no data-confirm. */
    function confirmed($btn) {
        var question = $btn.data('confirm');
        if (!question) {
            return $.Deferred().resolve(true).promise();
        }
        return T.confirm({
            title: $.trim($btn.text()) || 'تایید عملیات',
            message: question,
            confirmLabel: $.trim($btn.text()) || 'تایید',
            tone: $btn.hasClass('it-btn--primary') ? 'primary' : 'danger'
        });
    }

    function busy($btn, on) {
        T.busy($btn, on);
    }

    /* Copy buttons */
    $(document).on('click', '.ishop-mcp-copy', function () {
        var $btn = $(this);
        var text = $btn.data('copy');
        if (!text && $btn.data('from')) {
            text = $('.ishop-mcp-new-key [data-field="' + $btn.data('from') + '"]').text();
        }
        if (!text) {
            return;
        }
        var done = function () {
            var html = $btn.html();
            $btn.html(T.icon('check') + '<span>کپی شد</span>').addClass('is-copied');
            setTimeout(function () { $btn.html(html).removeClass('is-copied'); }, 1500);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done);
        } else {
            var $tmp = $('<textarea>').val(text).css({ position: 'fixed', top: '-1000px' }).appendTo('body');
            $tmp[0].select();
            try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
            $tmp.remove();
        }
    });

    /* Create key */
    $('.ishop-mcp-create-key').on('change', 'input[name="mode"]', function () {
        var full = $(this).val() === 'full';
        $('.ishop-mcp-url-opt input').prop('disabled', full).prop('checked', full ? false : $('.ishop-mcp-url-opt input').prop('checked'));
    }).on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var payload = {};
        $.each($form.serializeArray(), function (_, field) {
            if (field.name.slice(-2) === '[]') {
                var key = field.name.slice(0, -2);
                (payload[key] = payload[key] || []).push(field.value);
            } else {
                payload[field.name] = field.value;
            }
        });
        busy($btn, true);
        request('create_key', payload).then(function (data) {
            var $box = $('.ishop-mcp-new-key');
            $box.find('[data-field="key"]').text(data.key);
            $.each(data.snippets, function (field, value) {
                $box.find('[data-field="' + field + '"]').text(value || '');
            });
            $box.find('.ishop-mcp-url-block').attr('hidden', !data.snippets.url);
            $box.attr('hidden', false);
            $form.attr('hidden', true);
            toast(data.message, true);
            $('html, body').animate({ scrollTop: $box.offset().top - 60 }, 300);
        }, function (err) {
            toast(err.message, false);
        }).always(function () {
            busy($btn, false);
        });
    });

    /* Revoke / delete key */
    $(document).on('click', '.ishop-mcp-key-action', function () {
        var $btn = $(this);
        confirmed($btn).then(function (ok) {
            if (!ok) {
                return;
            }
            busy($btn, true);
            request($btn.data('action'), { id: $btn.closest('tr').data('id') }).then(function (data) {
                toast(data.message, true);
                setTimeout(function () { window.location.reload(); }, 700);
            }, function (err) {
                toast(err.message, false);
                busy($btn, false);
            });
        });
    });

    /* Settings */
    $('.ishop-mcp-settings').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var settings = {};
        $form.find('input, select, textarea').each(function () {
            var name = this.name;
            if (!name || name.indexOf('settings[') !== 0) {
                return;
            }
            var m = name.match(/^settings\[([a-z_]+)\](\[\])?$/);
            if (!m) {
                return;
            }
            var key = m[1];
            if (m[2]) {
                settings[key] = settings[key] || [];
                if (this.checked) {
                    settings[key].push(this.value);
                }
            } else if (this.type === 'checkbox') {
                settings[key] = this.checked ? 1 : 0;
            } else {
                settings[key] = $(this).val();
            }
        });
        busy($btn, true);
        request('save_settings', { settings: settings }).then(function (data) {
            toast(data.message, true);
        }, function (err) {
            toast(err.message, false);
        }).always(function () {
            busy($btn, false);
        });
    });

    /* Approvals */
    $(document).on('click', '.ishop-mcp-decide', function () {
        var $btn = $(this);
        confirmed($btn).then(function (ok) {
            if (!ok) {
                return;
            }
            var $card = $btn.closest('.ishop-mcp-request');
            $card.find('.ishop-mcp-decide').prop('disabled', true);
            busy($btn, true);
            request('decide_request', { id: $card.data('id'), decision: $btn.data('decision') }).then(function (data) {
                toast(data.message, true);
                $card.addClass('is-done').find('.ishop-mcp-actions').html(
                    '<span class="it-badge it-badge--' + ($btn.data('decision') === 'approve' ? 'success' : 'neutral') + '">' +
                    T.icon($btn.data('decision') === 'approve' ? 'check' : 'x') + '<span>' + T.esc(data.message) + '</span></span>'
                );
            }, function (err) {
                toast(err.message, false);
                $card.find('.ishop-mcp-decide').prop('disabled', false);
                busy($btn, false);
            });
        });
    });

    /* Activity log: details open in the shared modal (row stays in the DOM, next to its log row). */
    $(document).on('click', '.ishop-mcp-toggle', function () {
        var $row = $(this).closest('tr');
        var $details = $row.next('.ishop-mcp-details');
        if (!$details.length) {
            return;
        }
        T.modal({
            title: 'جزئیات رکورد #' + $row.data('id'),
            subtitle: $.trim($row.find('code').first().text()),
            icon: 'activity',
            size: 'lg',
            badge: $row.find('.it-badge').last().prop('outerHTML') || '',
            body: $details.children('td').html(),
            footer: T.button('بستن', { variant: 'ghost', attrs: 'data-it-close' })
        });
    });

    $(document).on('click', '.ishop-mcp-revert', function () {
        var $btn = $(this);
        confirmed($btn).then(function (ok) {
            if (!ok) {
                return;
            }
            var force = $btn.data('force') ? 1 : 0;
            busy($btn, true);
            request('revert', { id: $btn.closest('tr').data('id'), force: force }).then(function (data) {
                toast(data.message, true);
                $btn.replaceWith(T.badge('بازگردانی شد', 'success', 'check'));
            }, function (err) {
                toast(err.message, false);
                busy($btn, false);
                if (err.conflict && !force) {
                    $btn.data('force', 1).data('confirm', 'تغییرات جدیدتر بازنویسی شود؟').find('span').last().text('بازگردانی اجباری');
                }
            });
        });
    });

    /* Connection test */
    $('.ishop-mcp-test').on('click', function () {
        var $btn = $(this);
        var $out = $('.ishop-mcp-test-result').empty();
        busy($btn, true);
        request('test_connection').then(function (data) {
            var $list = $('<ul class="ishop-mcp-test-steps">');
            $.each(data.steps, function (_, step) {
                var state = step.ok ? 'is-ok' : (step.warn ? 'is-warn' : 'is-fail');
                var icon = step.ok ? 'check-circle' : (step.warn ? 'alert' : 'x-circle');
                $('<li>').addClass(state).html(T.icon(icon) + '<span>' + T.esc(step.text) + '</span>').appendTo($list);
            });
            $out.append($list);
        }, function (err) {
            $out.append(T.badge(err.message, 'danger', 'x-circle'));
        }).always(function () {
            busy($btn, false);
        });
    });
})(jQuery);
