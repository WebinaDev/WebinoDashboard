/* global jQuery, reduxSearch */

(function ($) {
	$(document).ready(
		function () {
			$('.redux-container').each(
				function () {
					if (!$(this).hasClass('redux-no-sections')) {
						var searchInput = $('<input class="redux_field_search" id="redux_field_search" type="search" autocomplete="off" placeholder="' + reduxSearch.search + '"/>');
						var searchHost = $(this).find('#ishop-redux-search-host').first();

						if (searchHost.length) {
							searchHost.append(searchInput);
							searchHost.closest('tr').addClass('ishop-dashboard-search-row');
						} else {
							$(this).find('.redux-main').prepend(searchInput);
						}
					}
				}
			);

			$('.redux_field_search').on(
				'keypress',
				function (evt) {

					// Determine where our character code is coming from within the event.
					var charCode = evt.charCode || evt.keyCode;

					if (13 === charCode) { // Enter key's keycode.
						return false;
					}
				}
			).typeWatch(
				{
					callback: function (searchString) {
						var searchArray;
						var parent;
						var expanded_options;

						searchString = searchString.toLowerCase();

						searchArray = searchString.split(' ');
						parent = $(this).parents('.redux-container:first');

						expanded_options = parent.find('.expand_options');

						if ('' !== searchString) {
							if (!expanded_options.hasClass('expanded')) {
								expanded_options.trigger('click');
							}
							parent.find('.redux-main').addClass('redux-search');
						} else {
							if (expanded_options.hasClass('expanded')) {
								expanded_options.trigger('click');
							}
							parent.find('.redux-main').removeClass('redux-search');
							parent.find('.redux-section-field, .redux-info-field, .redux-notice-field, .redux-container-group, .redux-section-desc, .redux-group-tab h3').show();
						}

						parent.find('.redux-field-container').each(
							function () {
								var row = $(this).parents('tr:first');

								if (row.hasClass('ishop-dashboard-search-row')) {
									row.show();
									return;
								}

								if ('' !== searchString) {
									row.hide();
								} else {
									row.show();
								}
							}
						);

						parent.find('.form-table tr').filter(
							function () {
								var isMatch = true, text = $(this).find('.redux_field_th').text().toLowerCase();

								if (!text || '' === text) {
									return false;
								}

								$.each(
									searchArray,
									function (i, searchStr) {
										if (-1 === text.indexOf(searchStr)) {
											isMatch = false;
										}
									}
								);

								if (isMatch) {
									$(this).show();
								}

								return isMatch;
							}
						).show();
					},
					wait: 120,
					highlight: false,
					captureLength: 0
				}
			);
		}
	);
})(jQuery);
