(function (ec, cur, props) {
    var $root = $(cur);

    $root.on("change", ".js-eb-pickup-radio", function () {
        if ($(this).is(":checked")) {
            var id = parseInt($(this).val(), 10) || 0;
            $root.find(".js-eb-pickup-item").removeClass("is-selected");
            $(this).closest(".js-eb-pickup-item").addClass("is-selected");
            props.selected_id = id;
            ec.actions.fireAction("pickup_item_selected", id);
        }
    });

    cur.listenAction("pickup_search", function (q) {
        props.search = String(q || "");
        $root.addClass("is-loading");
        cur.refreshMe(props);
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
