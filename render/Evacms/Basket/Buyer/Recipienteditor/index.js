(function (ec, cur, props) {
    var $root = $(cur);

    function collectData() {
        var data = {};
        $root.find("[name]").each(function () {
            data[$(this).attr("name")] = $(this).val();
        });
        return data;
    }

    $root.on("click", ".js-eb-re-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_recipient_editor", 0);
    });

    $root.on("click", ".js-eb-re-delete", function (e) {
        e.preventDefault();
        var id = $(this).attr("data-item-id");
        if (!id || !confirm("Удалить получателя?")) {
            return;
        }
        utils.apiPost("/sysapi/category/shop_recipient/delete", { items: [id] }).then(function () {
            ec.actions.fireAction("close_recipient_editor", 0);
        });
    });

    $root.on("click", ".js-eb-re-save", function (e) {
        e.preventDefault();
        var $btn = $(this);
        if ($btn.hasClass("btnLoading")) {
            return;
        }
        $btn.addClass("btnLoading");
        var endpoint = props.item_id
            ? ("/sysapi/category/shop_recipient/data/" + props.item_id)
            : "/sysapi/category/shop_recipient/data/add";
        var payload = collectData();
        payload.owner = props.owner;
        payload.button = "apply";
        utils.apiPost(endpoint, payload).then(function (res) {
            $btn.removeClass("btnLoading");
            if (res && res.answer && !res.errors) {
                ec.actions.fireAction("close_recipient_editor", res.answer.return_value || props.item_id || 0);
            } else {
                utils.isGlobalError(res, false, $root.find(".js-eb-re-errors"));
            }
        });
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
