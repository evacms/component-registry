(function (ec, cur, props) {
    var $root = $(cur);
    var useDadata = $root.attr("data-use-dadata") === "1";

    function collectData() {
        var data = {};
        $root.find("[name]").each(function () {
            data[$(this).attr("name")] = $(this).val();
        });
        return data;
    }

    function applyCompany(res) {
        if (!res || !res.data) {
            return;
        }
        var d = res.data;
        if (d.inn) { $root.find("[name='legal_entity__inn']").val(d.inn); }
        if (d.kpp) { $root.find("[name='legal_entity__kpp']").val(d.kpp); }
        if (d.ogrn) { $root.find("[name='legal_entity__ogrn']").val(d.ogrn); }
        if (d.name && d.name.short_with_opf) {
            $root.find("[name='legal_entity__name']").val(d.name.short_with_opf);
        }
    }

    $root.on("input", "[name='legal_entity__inn']", function () {
        if (!useDadata) { return; }
        var val = String($(this).val() || "").trim();
        if (val.length === 10 || val.length === 12) {
            utils.apiPost("/eva2/modules/addModules/shop/api.php?operation=dadata_getByInn", { inn: val }).then(function (ret) {
                if (ret && ret.answer) { applyCompany(ret.answer); }
            });
        }
    });

    $root.on("input", "[name='legal_entity__ogrn']", function () {
        if (!useDadata) { return; }
        var val = String($(this).val() || "").trim();
        if (val.length === 13 || val.length === 15) {
            utils.apiPost("/eva2/modules/addModules/shop/api.php?operation=dadata_getByOgrn", { ogrn: val }).then(function (ret) {
                if (ret && ret.answer) { applyCompany(ret.answer); }
            });
        }
    });

    $root.on("input", "[name='legal_entity__bank_bik']", function () {
        var val = String($(this).val() || "").trim();
        if (val.length === 9) {
            utils.apiGet("https://bik-info.ru/api.html?type=json&bik=" + encodeURIComponent(val)).then(function (ret) {
                if (ret && !ret.error) {
                    if (ret.ks) { $root.find("[name='legal_entity__bank_ks']").val(ret.ks); }
                    if (ret.name) {
                        var city = ret.city ? (" г. " + ret.city) : "";
                        $root.find("[name='legal_entity__bank_name']").val(String(ret.name).replace(/&quot;/gi, '"') + city);
                    }
                }
            });
        }
    });

    $root.on("click", ".js-eb-le-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_legal_editor", 0);
    });

    $root.on("click", ".js-eb-le-delete", function (e) {
        e.preventDefault();
        var id = $(this).attr("data-item-id");
        if (!id || !confirm("Удалить организацию?")) {
            return;
        }
        utils.apiPost("/sysapi/category/shop_buyer/delete", { items: [id] }).then(function () {
            ec.actions.fireAction("close_legal_editor", 0);
        });
    });

    $root.on("click", ".js-eb-le-save", function (e) {
        e.preventDefault();
        var $btn = $(this);
        if ($btn.hasClass("btnLoading")) {
            return;
        }
        $btn.addClass("btnLoading");
        var endpoint = props.item_id
            ? ("/sysapi/category/shop_buyer/data/" + props.item_id)
            : "/sysapi/category/shop_buyer/data/add";
        var payload = collectData();
        payload.owner = props.owner;
        payload.button = "apply";
        utils.apiPost(endpoint, payload).then(function (res) {
            $btn.removeClass("btnLoading");
            if (res && res.answer && !res.errors) {
                ec.actions.fireAction("close_legal_editor", res.answer.return_value || props.item_id || 0);
            } else {
                utils.isGlobalError(res, false, $root.find(".js-eb-le-errors"));
            }
        });
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
