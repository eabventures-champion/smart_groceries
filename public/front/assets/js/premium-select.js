(function () {
    "use strict";

    var SKIP_SELECTOR = [
        "[multiple]",
        "[data-native-select]",
        ".sg-qv-native-select",
        ".select2-hidden-accessible",
        ".dataTables_length select",
        ".swal2-select",
        ".swal2-container select"
    ].join(",");

    var CARET_SVG =
        '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">' +
        '<polyline points="6 9 12 15 18 9"></polyline></svg>';

    var CHECK_SVG =
        '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">' +
        '<polyline points="20 6 9 17 4 12"></polyline></svg>';

    function shouldSkip(selectEl) {
        if (!selectEl || selectEl.tagName !== "SELECT") return true;
        if (selectEl.dataset.sgPselInit === "1") return true;
        if (selectEl.matches(SKIP_SELECTOR)) return true;
        if (selectEl.hidden || selectEl.style.display === "none") return true;
        if (selectEl.size && selectEl.size > 1) return true;
        return false;
    }

    function closeAll(exceptWrapper) {
        document.querySelectorAll(".sg-psel.is-open").forEach(function (el) {
            if (el !== exceptWrapper) {
                el.classList.remove("is-open", "is-dropup");
                var trig = el.querySelector(".sg-psel-trigger");
                if (trig) trig.setAttribute("aria-expanded", "false");
            }
        });
    }

    function syncWrapper(selectEl, wrapper) {
        var trigger = wrapper.querySelector(".sg-psel-trigger");
        var valueEl = wrapper.querySelector(".sg-psel-value");
        var menuEl = wrapper.querySelector(".sg-psel-menu");

        wrapper.classList.toggle("is-disabled", !!selectEl.disabled);
        wrapper.classList.toggle("is-invalid", selectEl.classList.contains("is-invalid"));
        trigger.disabled = !!selectEl.disabled;

        var options = Array.prototype.slice.call(selectEl.options);
        menuEl.innerHTML = "";

        var placeholderText = "Select an option";
        var selectedText = "";
        var selectableCount = 0;

        options.forEach(function (opt) {
            if (opt.disabled) {
                if (opt.selected || opt.value === "") {
                    placeholderText = opt.text.replace(/^--\s*|\s*--$/g, "").trim() || opt.text;
                }
                return;
            }

            selectableCount++;
            var btn = document.createElement("button");
            btn.type = "button";
            btn.className = "sg-psel-option" + (opt.selected ? " is-selected" : "");
            btn.setAttribute("role", "option");
            btn.setAttribute("data-val", opt.value);

            var textSpan = document.createElement("span");
            textSpan.className = "sg-psel-option-text";
            textSpan.textContent = opt.text;

            var checkSpan = document.createElement("span");
            checkSpan.className = "sg-psel-check";
            checkSpan.setAttribute("aria-hidden", "true");
            checkSpan.innerHTML = CHECK_SVG;

            btn.appendChild(textSpan);
            btn.appendChild(checkSpan);

            if (opt.selected && opt.value !== "") {
                selectedText = opt.text;
            } else if (opt.selected && opt.value === "") {
                placeholderText = opt.text.replace(/^--\s*|\s*--$/g, "").trim() || opt.text;
            }

            btn.addEventListener("click", function () {
                if (selectEl.disabled) return;
                selectEl.value = opt.value;
                if (window.jQuery) {
                    window.jQuery(selectEl).trigger("change");
                } else {
                    selectEl.dispatchEvent(new Event("change", { bubbles: true }));
                }
                syncWrapper(selectEl, wrapper);
                closeAll();
            });

            menuEl.appendChild(btn);
        });

        if (selectableCount === 0) {
            var empty = document.createElement("div");
            empty.className = "sg-psel-empty";
            empty.textContent = placeholderText || "No options available";
            menuEl.appendChild(empty);
        }

        if (selectedText) {
            valueEl.textContent = selectedText;
            valueEl.classList.remove("is-placeholder");
        } else {
            valueEl.textContent = placeholderText;
            valueEl.classList.add("is-placeholder");
        }
    }

    function enhanceSelect(selectEl) {
        if (shouldSkip(selectEl)) return;
        selectEl.dataset.sgPselInit = "1";
        selectEl.classList.add("sg-psel-native");

        var wrapper = document.createElement("div");
        wrapper.className = "sg-psel";

        var trigger = document.createElement("button");
        trigger.type = "button";
        trigger.className = "sg-psel-trigger";
        trigger.setAttribute("aria-haspopup", "listbox");
        trigger.setAttribute("aria-expanded", "false");

        var valueSpan = document.createElement("span");
        valueSpan.className = "sg-psel-value is-placeholder";

        var caretSpan = document.createElement("span");
        caretSpan.className = "sg-psel-caret";
        caretSpan.setAttribute("aria-hidden", "true");
        caretSpan.innerHTML = CARET_SVG;

        trigger.appendChild(valueSpan);
        trigger.appendChild(caretSpan);

        var menu = document.createElement("div");
        menu.className = "sg-psel-menu";
        menu.setAttribute("role", "listbox");

        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        selectEl.parentNode.insertBefore(wrapper, selectEl.nextSibling);
        syncWrapper(selectEl, wrapper);

        trigger.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (selectEl.disabled) return;

            var willOpen = !wrapper.classList.contains("is-open");
            closeAll(wrapper);

            if (willOpen) {
                var rect = trigger.getBoundingClientRect();
                var spaceBelow = window.innerHeight - rect.bottom;
                wrapper.classList.toggle("is-dropup", spaceBelow < 220 && rect.top > 220);
                wrapper.classList.add("is-open");
                trigger.setAttribute("aria-expanded", "true");
            } else {
                wrapper.classList.remove("is-open", "is-dropup");
                trigger.setAttribute("aria-expanded", "false");
            }
        });

        selectEl.addEventListener("change", function () {
            syncWrapper(selectEl, wrapper);
        });

        // Auto-sync when AJAX scripts add/remove options or toggle disabled/is-invalid
        var optObserver = new MutationObserver(function () {
            syncWrapper(selectEl, wrapper);
        });
        optObserver.observe(selectEl, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ["disabled", "class"]
        });
    }

    function enhanceAll(root) {
        (root || document).querySelectorAll("select").forEach(enhanceSelect);
    }

    document.addEventListener("click", function (e) {
        if (!e.target.closest(".sg-psel")) {
            closeAll();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            closeAll();
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
        enhanceAll(document);

        // Automatically enhance selects added later via AJAX (e.g. Shop sort, modals)
        var bodyObserver = new MutationObserver(function (mutations) {
            mutations.forEach(function (m) {
                m.addedNodes.forEach(function (node) {
                    if (node.nodeType !== 1) return;
                    if (node.tagName === "SELECT") {
                        enhanceSelect(node);
                    } else if (node.querySelectorAll) {
                        enhanceAll(node);
                    }
                });
            });
        });
        bodyObserver.observe(document.body, { childList: true, subtree: true });
    });

    window.enhancePremiumSelects = enhanceAll;
})();
