const site_url = window.location.origin + "/";

(function ($) {
	const SEARCH_DEBOUNCE_MS = 220;
	const CACHE_LIMIT = 50;
	const searchCache = new Map();

	const SKELETON_HTML = `
		<div class="sg-sd-panel" aria-busy="true">
			<div class="sg-sd-header">
				<span class="sg-sd-header-label">Searching items...</span>
			</div>
			<div class="sg-sd-list">
				<div class="sg-sd-skeleton-row">
					<div class="sg-sd-skel sg-sd-skel-thumb"></div>
					<div class="sg-sd-skel-lines">
						<div class="sg-sd-skel sg-sd-skel-title"></div>
						<div class="sg-sd-skel sg-sd-skel-sub"></div>
					</div>
					<div class="sg-sd-skel sg-sd-skel-price"></div>
				</div>
				<div class="sg-sd-skeleton-row">
					<div class="sg-sd-skel sg-sd-skel-thumb"></div>
					<div class="sg-sd-skel-lines">
						<div class="sg-sd-skel sg-sd-skel-title" style="width:48%"></div>
						<div class="sg-sd-skel sg-sd-skel-sub" style="width:28%"></div>
					</div>
					<div class="sg-sd-skel sg-sd-skel-price"></div>
				</div>
			</div>
		</div>
	`;

	function setCache(key, value) {
		if (searchCache.size >= CACHE_LIMIT) {
			const firstKey = searchCache.keys().next().value;
			searchCache.delete(firstKey);
		}
		searchCache.set(key, value);
	}

	function bindLiveSearch(inputSelector, resultsSelector) {
		let debounceTimer = null;
		let activeRequest = null;
		let lastQueriedText = "";
		let activeIndex = -1;

		function getItems() {
			return $(resultsSelector).find(".sg-sd-item");
		}

		function setActiveIndex(nextIndex) {
			const $items = getItems();
			if (!$items.length) {
				activeIndex = -1;
				return;
			}
			$items.removeClass("is-active");
			if (nextIndex < 0) {
				activeIndex = $items.length - 1;
			} else if (nextIndex >= $items.length) {
				activeIndex = 0;
			} else {
				activeIndex = nextIndex;
			}
			const $active = $items.eq(activeIndex).addClass("is-active");
			if ($active[0] && typeof $active[0].scrollIntoView === "function") {
				$active[0].scrollIntoView({ block: "nearest" });
			}
		}

		$("body").on("input", inputSelector, function () {
			const rawText = $(this).val() || "";
			const text = rawText.replace(/\s+/g, " ").trim();

			clearTimeout(debounceTimer);
			activeIndex = -1;

			if (text.length < 1) {
				lastQueriedText = "";
				if (activeRequest) {
					activeRequest.abort();
					activeRequest = null;
				}
				$(resultsSelector).html("").hide();
				return;
			}

			if (text === lastQueriedText) {
				$(resultsSelector).show();
				return;
			}

			const cacheKey = text.toLowerCase();
			if (searchCache.has(cacheKey)) {
				lastQueriedText = text;
				$(resultsSelector).html(searchCache.get(cacheKey)).show();
				return;
			}

			$(resultsSelector).html(SKELETON_HTML).show();

			debounceTimer = setTimeout(function () {
				if (activeRequest) {
					activeRequest.abort();
				}

				lastQueriedText = text;
				const csrfToken = $("meta[name='csrf-token']").attr("content");

				activeRequest = $.ajax({
					data: { search: text },
					url: site_url + "search-product",
					method: "POST",
					beforeSend: function (request) {
						if (csrfToken) {
							request.setRequestHeader("X-CSRF-TOKEN", csrfToken);
						}
					},
					success: function (result) {
						setCache(cacheKey, result);
						$(resultsSelector).html(result).show();
					},
					complete: function () {
						activeRequest = null;
					}
				});
			}, SEARCH_DEBOUNCE_MS);
		});

		$("body").on("keydown", inputSelector, function (e) {
			const $results = $(resultsSelector);
			if (!$results.is(":visible")) {
				return;
			}

			if (e.key === "ArrowDown") {
				e.preventDefault();
				setActiveIndex(activeIndex + 1);
			} else if (e.key === "ArrowUp") {
				e.preventDefault();
				setActiveIndex(activeIndex - 1);
			} else if (e.key === "Enter" && activeIndex >= 0) {
				const $target = getItems().eq(activeIndex);
				if ($target.length && $target.attr("href")) {
					e.preventDefault();
					window.location.href = $target.attr("href");
				}
			} else if (e.key === "Escape") {
				$results.fadeOut(120);
				activeIndex = -1;
			}
		});

		$("body").on("mouseenter", resultsSelector + " .sg-sd-item", function () {
			const $items = getItems();
			$items.removeClass("is-active");
			$(this).addClass("is-active");
			activeIndex = $items.index(this);
		});
	}

	bindLiveSearch("#search", "#searchProducts");
	bindLiveSearch("#search-mobile", "#searchProducts-mobile");
	bindLiveSearch("#search-floating-desktop", "#searchProducts-floating-desktop");
})(jQuery);
