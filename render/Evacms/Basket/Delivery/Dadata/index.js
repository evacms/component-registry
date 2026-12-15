(function (ec, cur, props) {
    var $root = $(cur);
    var $input = $root.find(".js-eb-dadata-input");
    var $list = $root.find(".js-eb-dadata-list");
    var blankHtml = $list.html();
    var selectedInd = -1;
    var lastList = [];
    var trueSearch = "";
    var blurTimer = null;
    var ajaxXhr = null;

    function selectItem(ind) {
        if (!lastList[ind]) {
            return;
        }
        var selected = lastList[ind].data || {};
        var fias = parseInt(selected.fias_level, 10);

        if (fias >= 8 && fias <= 12) {
            var setAddr = {};
            if (selected.city) {
                setAddr.post_town = selected.city;
            }
            if (selected.settlement) {
                setAddr.post_town = (setAddr.post_town ? setAddr.post_town + " " : "") + (selected.settlement_with_type || selected.settlement);
            }
            if (selected.street_with_type) {
                setAddr.post_street = selected.street_with_type;
            }
            if (selected.house) {
                setAddr.post_house = (selected.house_type_full === "владение")
                    ? (selected.house_type + " " + selected.house)
                    : selected.house;
            }
            if (selected.block) {
                var blk = String(selected.block);
                if (blk.indexOf(" стр ") > -1) {
                    var ex = blk.split(" стр ");
                    setAddr.post_housing = ex[0];
                    setAddr.post_building = ex[1];
                } else if (selected.block_type_full === "строение") {
                    setAddr.post_building = blk;
                } else {
                    setAddr.post_housing = blk;
                }
            }
            if (selected.flat) {
                if (selected.flat_type_full === "офис") {
                    setAddr.post_office = selected.flat;
                } else {
                    setAddr.post_flat = selected.flat;
                }
            }
            if (selected.postal_code) {
                setAddr.post_index = selected.postal_code;
            }
            if (selected.geo_lat) {
                setAddr.post_map_lat = selected.geo_lat;
            }
            if (selected.geo_lon) {
                setAddr.post_map_lng = selected.geo_lon;
            }
            if (setAddr.post_town && !setAddr.post_street) {
                setAddr.post_street = "-";
            }

            $list.addClass("is-hidden");
            ec.actions.fireAction("dadata_address", setAddr);
        } else {
            $input.val(lastList[ind].value + " ").trigger("input");
        }
    }

    function updateSelectedInd() {
        $list.find(".js-eb-dadata-item").removeClass("is-selected");
        if (selectedInd > -1 && lastList[selectedInd]) {
            if (lastList[selectedInd].value) {
                $input.val(lastList[selectedInd].value);
            }
            var $sel = $list.find(".js-eb-dadata-item[data-index='" + selectedInd + "']");
            if ($sel.length) {
                $sel.addClass("is-selected");
                var scroller = $list[0];
                var itemEl = $sel[0];
                if (scroller && itemEl) {
                    var diff = itemEl.getBoundingClientRect().top - scroller.getBoundingClientRect().top;
                    if (diff < 0 || diff + itemEl.clientHeight > scroller.clientHeight) {
                        scroller.scrollTop = diff + scroller.scrollTop - (scroller.clientHeight / 2) + (itemEl.clientHeight / 2);
                    }
                }
            }
        } else {
            $input.val(trueSearch);
        }
    }

    $root.on("click", ".js-eb-manual-address", function (e) {
        e.preventDefault();
        ec.actions.fireAction("enterManualAddress");
    });

    $input.on("keydown", function (e) {
        var handled = false;
        if (e.which === 38) {
            selectedInd--;
            handled = true;
        } else if (e.which === 40) {
            selectedInd++;
            handled = true;
        } else if (e.which === 13) {
            if (lastList.length === 0) {
                ec.actions.fireAction("enterManualAddress");
            } else {
                selectItem(selectedInd > -1 ? selectedInd : 0);
            }
            handled = true;
        }
        if (lastList.length > 0) {
            if (selectedInd < -1) {
                selectedInd = lastList.length - 1;
            }
            if (selectedInd >= lastList.length) {
                selectedInd = 0;
            }
            updateSelectedInd();
        }
        if (handled) {
            e.preventDefault();
        }
    });

    $root.on("mousedown", ".js-eb-dadata-item", function (e) {
        e.preventDefault();
        clearTimeout(blurTimer);
        selectItem(parseInt($(this).attr("data-index"), 10));
    });

    $input.on("blur", function () {
        blurTimer = setTimeout(function () {
            $list.addClass("is-hidden");
        }, 200);
    });

    $input.on("focus", function () {
        clearTimeout(blurTimer);
        $list.removeClass("is-hidden");
    });

    $input.on("input", function () {
        selectedInd = -1;
        var val = String($(this).val() || "");
        trueSearch = val;

        if (ajaxXhr && typeof ajaxXhr.abort === "function") {
            ajaxXhr.abort();
        }

        if (val.trim().length > 0) {
            ajaxXhr = utils.apiPost("/sysapi/shop/dadata/address", { query: val });
            ajaxXhr.then(function (data) {
                var raw = (data && Array.isArray(data.answer)) ? data.answer : [];
                var filtered = [];
                for (var i = 0; i < raw.length; i++) {
                    var sug = raw[i];
                    if (sug && sug.data && ((sug.data.house && parseInt(sug.data.fias_level, 10) >= 8) || !sug.data.house)) {
                        filtered.push(sug);
                    }
                }
                lastList = filtered;
                if (filtered.length > 0) {
                    var html = "";
                    for (var j = 0; j < filtered.length; j++) {
                        var safeText = $("<div>").text(filtered[j].value || "").html();
                        html += '<div class="Evacms_Basket__dadataItem js-eb-dadata-item" role="option" data-index="' + j + '">' + safeText + "</div>";
                    }
                    $list.html(html);
                } else {
                    $list.html('<div class="Evacms_Basket__dadataHint">Ничего не найдено — нажмите Enter, чтобы ввести адрес вручную</div>');
                }
                $list.removeClass("is-hidden");
            });
        } else {
            lastList = [];
            $list.html(blankHtml).removeClass("is-hidden");
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
