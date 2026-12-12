/* ==========================================================================
   iShop administration
   ========================================================================== */

jQuery(document).ready(function ($) {
    // Post draft generation
    $('#ishop_ai_generate_post').on('click', function () {
        var subject = $('#ishop_ai_post_subject').val();

        if (!subject) {
            alert('لطفا موضوع مقاله را وارد نمایید');
            return;
        }

        $('#ishop_ai_post_spinner').addClass('is-active');
        $('#ishop_ai_generate_post').prop('disabled', true);
        $('#ishop_ai_post_result').html('');

        $.ajax({
            url: ishop_ai.ajax_url,
            type: 'POST',
            data: {
                action: 'ishop_generate_post_draft',
                subject: subject,
                nonce: ishop_ai.nonce
            },
            success: function (response) {
                $('#ishop_ai_post_spinner').removeClass('is-active');
                $('#ishop_ai_generate_post').prop('disabled', false);

                if (response.success) {
                    $('#ishop_ai_post_result').html('<div class="notice notice-success"><p>' + response.data.message + '</p><p><a href="' + response.data.edit_url + '" class="button">مشاهده پیش نویس</a></p></div>');
                } else {
                    $('#ishop_ai_post_result').html('<div class="notice notice-error"><p>' + response.data.message + '</p></div>');
                }
            },
            error: function () {
                $('#ishop_ai_post_spinner').removeClass('is-active');
                $('#ishop_ai_generate_post').prop('disabled', false);
                $('#ishop_ai_post_result').html('<div class="notice notice-error"><p>خطا در ارتباط با سرور</p></div>');
            }
        });
    });

    // Review summary generation
    $('#ishop_ai_generate_review').on('click', function () {
        var productId = $('#post_ID').val();

        $('#ishop_ai_review_spinner').addClass('is-active');
        $('#ishop_ai_generate_review').prop('disabled', true);

        $.ajax({
            url: ishop_ai.ajax_url,
            type: 'POST',
            data: {
                action: 'ishop_generate_review_summary',
                product_id: productId,
                nonce: ishop_ai.nonce
            },
            success: function (response) {
                $('#ishop_ai_review_spinner').removeClass('is-active');
                $('#ishop_ai_generate_review').prop('disabled', false);

                if (response.success) {
                    $('#ishop_ai_review_summary').val(response.data.summary);
                    alert(response.data.message);
                } else {
                    alert(response.data.message);
                }
            },
            error: function () {
                $('#ishop_ai_review_spinner').removeClass('is-active');
                $('#ishop_ai_generate_review').prop('disabled', false);
                alert('خطا در ارتباط با سرور');
            }
        });
    });

    // Product description generation (continued)
    $('#ishop_ai_generate_description').on('click', function () {
        var productId = $('#post_ID').val();

        $('#ishop_ai_description_spinner').addClass('is-active');
        $('#ishop_ai_generate_description').prop('disabled', true);
        $('#ishop_ai_description_result').html('');

        $.ajax({
            url: ishop_ai.ajax_url,
            type: 'POST',
            data: {
                action: 'ishop_generate_product_description',
                product_id: productId,
                nonce: ishop_ai.nonce
            },
            success: function (response) {
                $('#ishop_ai_description_spinner').removeClass('is-active');
                $('#ishop_ai_generate_description').prop('disabled', false);

                if (response.success) {
                    $('#ishop_ai_description_result').html('<div class="notice notice-success"><p>' + response.data.message + '</p></div>');
                    // Push the text into whichever editor is active.
                    if (typeof tinyMCE !== 'undefined' && tinyMCE.get('content') && !tinyMCE.get('content').isHidden()) {
                        // Classic editor (TinyMCE visual mode)
                        tinyMCE.get('content').setContent(response.data.description);
                    } else if (window.wp && wp.data && wp.data.select('core/editor')) {
                        // Block editor (Gutenberg)
                        wp.data.dispatch('core/editor').editPost({ content: response.data.description });
                    } else {
                        // Classic editor (text mode) fallback
                        $('#content').val(response.data.description);
                    }
                } else {
                    $('#ishop_ai_description_result').html('<div class="notice notice-error"><p>' + response.data.message + '</p></div>');
                }
            },
            error: function () {
                $('#ishop_ai_description_spinner').removeClass('is-active');
                $('#ishop_ai_generate_description').prop('disabled', false);
                $('#ishop_ai_description_result').html('<div class="notice notice-error"><p>خطا در راتباط با سرور</p></div>');
            }
        });
    });

    // Generate all review summaries
    $('#ishop_ai_generate_all_reviews').on('click', function () {
        $('#ishop_ai_all_reviews_spinner').addClass('is-active');
        $('#ishop_ai_generate_all_reviews').prop('disabled', true);
        $('#ishop_ai_all_reviews_result').html('');
        $('#ishop_ai_all_reviews_progress').hide();

        $.ajax({
            url: ishop_ai.ajax_url,
            type: 'POST',
            data: {
                action: 'ishop_generate_all_review_summaries',
                nonce: ishop_ai.nonce
            },
            success: function (response) {
                if (response.success) {
                    // Initialize progress tracking
                    $('#ishop_ai_all_reviews_progress').show();
                    $('.total-count').text(response.data.total);
                    $('.processed-count').text('0');
                    $('.progress-bar').css('width', '0%');

                    // Start batch processing
                    processProductBatch(response.data.product_ids, 0, response.data.total);
                } else {
                    $('#ishop_ai_all_reviews_spinner').removeClass('is-active');
                    $('#ishop_ai_generate_all_reviews').prop('disabled', false);
                    $('#ishop_ai_all_reviews_result').html('<div class="notice notice-error"><p>' + response.data.message + '</p></div>');
                }
            },
            error: function () {
                $('#ishop_ai_all_reviews_spinner').removeClass('is-active');
                $('#ishop_ai_generate_all_reviews').prop('disabled', false);
                $('#ishop_ai_all_reviews_result').html('<div class="notice notice-error"><p>خطا در ارتباط با سرور</p></div>');
            }
        });
    });

    // Process products in batches to avoid timeout
    function processProductBatch(productIds, currentIndex, total, successCount = 0, errorCount = 0, apiKeyErrorCount = 0) {
        // Process in batches of 5
        const batchSize = 5;
        const endIndex = Math.min(currentIndex + batchSize, productIds.length);
        const currentBatch = productIds.slice(currentIndex, endIndex);

        if (currentBatch.length === 0) {
            // All done - show detailed results
            $('#ishop_ai_all_reviews_spinner').removeClass('is-active');
            $('#ishop_ai_generate_all_reviews').prop('disabled', false);

            // Create detailed result message
            let resultMessage = '<div class="notice ';

            // If we have API key errors, show as error
            if (apiKeyErrorCount > 0) {
                resultMessage += 'notice-error';
            } else if (errorCount > 0) {
                resultMessage += 'notice-warning';
            } else {
                resultMessage += 'notice-success';
            }
            resultMessage += '">';

            resultMessage += `<p>پردازش نظرات محصولات به پایان رسید.</p>`;
            resultMessage += `<p>کل محصولات: ${total}</p>`;

            if (successCount > 0) {
                resultMessage += `<p>محصولات موفق: ${successCount}</p>`;
            }

            if (errorCount > 0) {
                resultMessage += `<p>محصولات با خطا: ${errorCount}</p>`;
            }

            if (apiKeyErrorCount > 0) {
                resultMessage += `<p><strong>خطای کلید API: ${apiKeyErrorCount}</strong></p>`;
                resultMessage += `<p>لطفاً کلید API را در تنظیمات بررسی کنید.</p>`;
            }

            resultMessage += '</div>';

            $('#ishop_ai_all_reviews_result').html(resultMessage);
            return;
        }

        // Process each product in the current batch
        let processedInBatch = 0;

        currentBatch.forEach(function (productId) {
            $.ajax({
                url: ishop_ai.ajax_url,
                type: 'POST',
                data: {
                    action: 'ishop_generate_review_summary',
                    product_id: productId,
                    nonce: ishop_ai.nonce
                },
                success: function (response) {
                    processedInBatch++;
                    const processed = currentIndex + processedInBatch;

                    // WordPress returns errors as { success:false, data:{ message } }.
                    var msg = (response.data && response.data.message) ? response.data.message : '';
                    // Check if response contains API key / auth error (messages may be Persian or English).
                    if (msg && (msg.indexOf('کلید API') !== -1 || /api key|authentication|invalid_api|401|403/i.test(msg))) {
                        apiKeyErrorCount++;
                        console.error('API Key error detected:', msg);
                    }
                    // Check for valid response structure
                    else if (!response.success || !response.data) {
                        errorCount++;
                        console.error('Invalid response structure:', response);
                    }
                    // Check if the response has actual content
                    else if (response.data && response.data.summary) {
                        successCount++;
                    } else {
                        errorCount++;
                        console.error('Empty response data:', response);
                    }

                    // Update progress
                    $('.processed-count').text(processed);
                    const percentage = Math.round((processed / total) * 100);
                    $('.progress-bar').css('width', percentage + '%');

                    // If all products in this batch are processed, move to the next batch
                    if (processedInBatch === currentBatch.length) {
                        // Wait a bit to avoid hitting API rate limits
                        setTimeout(function () {
                            processProductBatch(productIds, endIndex, total, successCount, errorCount, apiKeyErrorCount);
                        }, 2000);
                    }
                },
                error: function (xhr, status, error) {
                    processedInBatch++;

                    // Check specifically for API key errors (usually 403)
                    var emsg = (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) ? xhr.responseJSON.data.message : '';
                    if (xhr.status === 403 ||
                        (emsg && (emsg.indexOf('کلید API') !== -1 || /api key/i.test(emsg)))) {
                        apiKeyErrorCount++;
                        console.error('API Key error detected:', error);
                    } else {
                        errorCount++;
                    }

                    const processed = currentIndex + processedInBatch;

                    // Update progress
                    $('.processed-count').text(processed);
                    const percentage = Math.round((processed / total) * 100);
                    $('.progress-bar').css('width', percentage + '%');

                    // Even if there's an error, continue with the next batch
                    if (processedInBatch === currentBatch.length) {
                        setTimeout(function () {
                            processProductBatch(productIds, endIndex, total, successCount, errorCount, apiKeyErrorCount);
                        }, 2000);
                    }
                }
            });
        });
    }

    $('.redux-group-menu li a').on('click', function (e) {
        e.preventDefault();
        $('#redux-spinner').fadeIn(100);
        setTimeout(function () {
            $('#redux-spinner').fadeOut(100);
        }, 500);
    });

});

/* ==========================================================================
   Shipping tracking fields
   ========================================================================== */

(function ($) {
  'use strict';

  function syncCustomCarrierField() {
    var isCustom = $('#_ishop_shipping_carrier').val() === 'other';
    $('.ishop-shipping-carrier-custom-field')
      .prop('hidden', !isCustom)
      .attr('aria-hidden', isCustom ? 'false' : 'true');
  }

  $(syncCustomCarrierField);
  $(document).on('change', '#_ishop_shipping_carrier', syncCustomCarrierField);
})(jQuery);

/* ==========================================================================
   Copy-to-clipboard buttons (payment gateway callback URLs)
   ========================================================================== */

(function ($) {
  'use strict';

  function flash($btn, text) {
    var original = $btn.data('label') || $btn.text();
    $btn.data('label', original).text(text);
    clearTimeout($btn.data('timer'));
    $btn.data('timer', setTimeout(function () { $btn.text(original); }, 1500));
  }

  function fallbackCopy(text) {
    var input = document.createElement('textarea');
    input.value = text;
    input.style.position = 'fixed';
    input.style.opacity = '0';
    document.body.appendChild(input);
    input.select();
    var ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    document.body.removeChild(input);
    return ok;
  }

  $(document).on('click', '.ishop-copy-btn', function (e) {
    e.preventDefault();
    var $btn = $(this);
    var text = String($btn.attr('data-copy') || '');
    if (!text) {
      return;
    }

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(
        function () { flash($btn, 'کپی شد ✓'); },
        function () { flash($btn, fallbackCopy(text) ? 'کپی شد ✓' : 'کپی نشد'); }
      );
      return;
    }

    flash($btn, fallbackCopy(text) ? 'کپی شد ✓' : 'کپی نشد');
  });

  // TorobPay: fetch account credentials from TorobPay (hub → درگاه ترب‌پی)
  $(document).on('click', '[data-ishop-torobpay-fetch]', function (e) {
    e.preventDefault();
    var $btn = $(this);
    var $status = $btn.closest('.ishop-hub-card').find('[data-ishop-torobpay-status]');
    var label = $btn.text();

    $btn.prop('disabled', true).text('در حال دریافت ...');
    $status.prop('hidden', true).removeClass('is-success is-error');

    $.post(window.ajaxurl, {
      action: 'ishop_torobpay_fetch_credentials',
      nonce: $btn.attr('data-nonce')
    }).done(function (res) {
      var ok = res && res.success;
      var msg = res && res.data && res.data.message ? res.data.message : 'خطا در دریافت اطلاعات';
      $status.text(msg).addClass(ok ? 'is-success' : 'is-error').prop('hidden', false);
      if (ok) {
        $btn.text('در حال بارگذاری مجدد ...');
        setTimeout(function () { window.location.reload(); }, 1200);
        return;
      }
      $btn.prop('disabled', false).text(label);
    }).fail(function () {
      $status.text('خطای ارتباط با سرور').addClass('is-error').prop('hidden', false);
      $btn.prop('disabled', false).text(label);
    });
  });
})(jQuery);
