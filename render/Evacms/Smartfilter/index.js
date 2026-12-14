(function (ec, cur, props) {
    var $root = $(cur);
    var cfgRaw = $root.attr("data-smartfilter-config") || "{}";
    var cfg = {};
    try {
        cfg = JSON.parse(cfgRaw);
    } catch (e) {
        cfg = {};
    }

    var filterId = cfg.filter_id || "default";
    var paramName = cfg.param_name || "filter";
    var historyAction = cfg.history_action || "historyChange";
    var fields = Array.isArray(cfg.fields) ? cfg.fields : [];

    var fieldByCode = {};
    var fieldByMicro = {};
    for (var i = 0; i < fields.length; i++) {
        var f = fields[i];
        fieldByCode[f.code] = f;
        if (f.micro) {
            fieldByMicro[f.micro] = f;
            if (f.type === "yesno" || f.type === "checkbox") {
                fieldByMicro[f.micro + "-y"] = f;
                fieldByMicro[f.micro + "-n"] = f;
            }
        }
    }

    // Сохранение скролла и локального поиска между AJAX-обновлениями (без внешних зависимостей)
    window.__evaSmartFilterState = window.__evaSmartFilterState || { scroll: {}, search: {} };
    var stateStore = window.__evaSmartFilterState;

    function restoreLocalState() {
        $root.find("[data-esf-scroll]").each(function () {
            var key = $(this).attr("data-esf-scroll");
            if (key && typeof stateStore.scroll[key] === "number") {
                this.scrollTop = stateStore.scroll[key];
            }
        });
        $root.find("[data-esf-search-key]").each(function () {
            var key = $(this).attr("data-esf-search-key");
            if (key && typeof stateStore.search[key] === "string" && stateStore.search[key] !== "") {
                $(this).val(stateStore.search[key]).trigger("input");
            }
        });
    }

    $root.find("[data-esf-scroll]").on("scroll", function () {
        var key = $(this).attr("data-esf-scroll");
        if (key) {
            stateStore.scroll[key] = this.scrollTop;
        }
    });

    $root.on("input", "[data-esf-search-key]", function () {
        var key = $(this).attr("data-esf-search-key");
        if (key) {
            stateStore.search[key] = $(this).val();
        }
    });

    var openedWrappers = (props.opened_wrappers && !Array.isArray(props.opened_wrappers) && typeof props.opened_wrappers === "object")
        ? props.opened_wrappers
        : {};
    var mobileVisible = props.mobile_visible ? 1 : 0;

    cur.listenAction("smartfilter_group_toggle:" + filterId, function (code, isOpen) {
        openedWrappers[code] = isOpen ? 1 : 0;
    });

    function buildNextUrl() {
        var generals = {};
        var micros = {};

        $root.find("[data-esf-code]").each(function () {
            var $el = $(this);
            var code = $el.attr("data-esf-code");
            var micro = $el.attr("data-esf-micro") || "";
            if (!code) {
                return;
            }

            if ($el.is("input[type='checkbox']")) {
                if (!$el.is(":checked")) {
                    return;
                }
                var val = String($el.val() || "");
                if (val === "") {
                    return;
                }
                if (!Array.isArray(generals[code])) {
                    generals[code] = [];
                }
                if (generals[code].indexOf(val) === -1) {
                    generals[code].push(val);
                }
                if (micro) {
                    if (generals[code].length === 1) {
                        micros[micro] = val;
                    } else {
                        delete micros[micro];
                        var baseField = fieldByMicro[micro];
                        if (baseField && baseField.micro) {
                            delete micros[baseField.micro];
                            delete micros[baseField.micro + "-y"];
                            delete micros[baseField.micro + "-n"];
                        }
                    }
                }
            } else if ($el.is("select")) {
                var sVal = String($el.val() || "").trim();
                if (sVal !== "") {
                    generals[code] = sVal;
                    if (micro) {
                        micros[micro] = sVal;
                    }
                }
            } else {
                var tVal = String($el.val() || "").trim();
                var subkey = $el.attr("data-esf-subkey") || "";
                if (tVal !== "") {
                    if (subkey) {
                        if (!generals[code] || typeof generals[code] !== "object" || Array.isArray(generals[code])) {
                            generals[code] = {};
                        }
                        generals[code][subkey] = tVal;
                    } else {
                        generals[code] = tVal;
                    }
                }
            }
        });

        var parsedSearch = (typeof Qs !== "undefined")
            ? Qs.parse(window.location.search, { ignoreQueryPrefix: true })
            : {};

        // Сохраняем посторонние query-параметры (например, сортировку), сбрасываем страницу при смене фильтра
        delete parsedSearch[paramName];
        delete parsedSearch.page;

        // Вычисляем базовый путь: очищаем старые micro-сегменты (если использовались)
        var rawPathname = cfg.base_url || window.location.pathname || "/";
        var hadTrailingSlash = rawPathname.length > 1 && rawPathname.charAt(rawPathname.length - 1) === "/";
        var rawParts = rawPathname.split("/").filter(function (p) { return p !== ""; });
        var cleanParts = [];
        var skipNext = false;
        for (var pIdx = 0; pIdx < rawParts.length; pIdx++) {
            var seg = rawParts[pIdx];
            if (skipNext) {
                skipNext = false;
                continue;
            }
            if (fieldByMicro[seg]) {
                var mf = fieldByMicro[seg];
                if (mf.type !== "yesno" && mf.type !== "checkbox") {
                    skipNext = true;
                }
                continue;
            }
            cleanParts.push(seg);
        }

        // Добавляем активные одиночные micro-сегменты
        for (var mKey in micros) {
            if (!Object.prototype.hasOwnProperty.call(micros, mKey)) {
                continue;
            }
            var mField = fieldByMicro[mKey];
            if (!mField) {
                continue;
            }
            cleanParts.push(mKey);
            if (mField.type !== "yesno" && mField.type !== "checkbox") {
                cleanParts.push(encodeURIComponent(micros[mKey]));
            }
            delete generals[mField.code];
        }

        var hasGenerals = Object.keys(generals).length > 0;
        if (hasGenerals) {
            parsedSearch[paramName] = generals;
        }

        var nextPath = "/" + cleanParts.join("/");
        if (hadTrailingSlash && nextPath !== "/") {
            nextPath += "/";
        }

        var queryStr = (typeof Qs !== "undefined")
            ? Qs.stringify(parsedSearch, { encodeValuesOnly: true })
            : "";

        return queryStr ? (nextPath + "?" + queryStr) : nextPath;
    }

    var applyTimer = null;
    function applyFilterChange(immediate) {
        clearTimeout(applyTimer);
        var run = function () {
            var nextUrl = buildNextUrl();
            var curUrl = window.location.pathname + window.location.search;
            if (nextUrl === curUrl) {
                return;
            }
            $root.addClass("is-loading");
            ec.actions.fireAction("setMemory", nextUrl, true);
        };
        if (immediate) {
            run();
        } else {
            applyTimer = setTimeout(run, 30);
        }
    }

    function resetAllInputs() {
        $root.find("[data-esf-code]").each(function () {
            var $el = $(this);
            if ($el.is("input[type='checkbox']")) {
                $el.prop("checked", false);
            } else {
                $el.val("");
            }
        });
        applyFilterChange(true);
    }

    function resetSingleInput(inputId) {
        if (!inputId) {
            return;
        }
        var $target = $root.find("#" + inputId);
        if (!$target.length) {
            $target = $("#" + inputId);
        }
        if (!$target.length) {
            return;
        }
        if ($target.is("input[type='checkbox']")) {
            $target.prop("checked", false);
        } else {
            $target.val("");
        }
        applyFilterChange(true);
    }

    $root.on("change", "[data-esf-code]", function () {
        applyFilterChange(false);
    });

    $root.on("click", ".js-esf-reset-all", function (e) {
        e.preventDefault();
        resetAllInputs();
    });

    $root.on("click", ".js-esf-close", function (e) {
        e.preventDefault();
        mobileVisible = 0;
        $root.removeClass("is-mobile-open");
        $("body").removeClass("Evacms_Smartfilter__bodyLocked");
    });

    cur.listenAction("smartfilter_mobile_open:" + filterId, function () {
        mobileVisible = 1;
        $root.addClass("is-mobile-open");
        $("body").addClass("Evacms_Smartfilter__bodyLocked");
        ec.actions.fireAction("smartfilter_layout_sync:" + filterId);
    });

    cur.listenAction("smartfilter_reset_all:" + filterId, function () {
        resetAllInputs();
    });

    cur.listenAction("smartfilter_reset_item:" + filterId, function (inputId) {
        resetSingleInput(inputId);
    });

    cur.listenAction("smartfilter_found_items:" + filterId, function (ob) {
        if (ob && typeof ob.num !== "undefined") {
            $root.find(".js-esf-apply-label").text((cfg.apply_btn_text || "Показать") + " (" + ob.num + ")");
        } else if (ob && ob.str) {
            $root.find(".js-esf-apply-label").text(ob.str);
        }
    });

    var lastUrlSeen = window.location.pathname + window.location.search;
    cur.listenAction(historyAction, function () {
        var nowUrl = window.location.pathname + window.location.search;
        if (nowUrl === lastUrlSeen && !$root.hasClass("is-loading")) {
            return;
        }
        lastUrlSeen = nowUrl;
        delete props.uri;
        props.opened_wrappers = openedWrappers;
        props.mobile_visible = mobileVisible;
        $root.addClass("is-loading");
        cur.refreshMe(props);
    });

    if (mobileVisible) {
        $("body").addClass("Evacms_Smartfilter__bodyLocked");
    } else {
        $("body").removeClass("Evacms_Smartfilter__bodyLocked");
    }

    restoreLocalState();

    // Уведомляем внешние Selected и Trigger о текущем состоянии (работает и после SSR, и после AJAX)
    ec.actions.fireAction("smartfilter_ready:" + filterId, {
        filter_id: filterId,
        tags: Array.isArray(cfg.selected_tags) ? cfg.selected_tags : [],
        active_count: typeof cfg.active_count === "number" ? cfg.active_count : 0,
        total_count: typeof cfg.total_count === "number" ? cfg.total_count : 0,
        reset_btn_text: cfg.reset_btn_text || "Сбросить всё"
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
