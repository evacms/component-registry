(function (ec, cur, props) {
    var $root = $(cur);
    var selectedId = parseInt(props.selected_id, 10) || 0;
    var searchTimer = null;

    cur.listenAction("pickup_item_selected", function (id) {
        selectedId = parseInt(id, 10) || 0;
    });

    $root.on("click", ".js-eb-pickup-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_pickup_selector");
    });

    $root.on("input", ".js-eb-pickup-search", function () {
        var val = $(this).val();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            ec.actions.fireAction("pickup_search", val);
        }, 300);
    });

    $root.on("click", ".js-eb-pickup-confirm", function (e) {
        e.preventDefault();
        if (selectedId > 0) {
            ec.actions.fireAction("basket_set_structure_part", "courier.courier_id", selectedId);
        }
        ec.actions.fireAction("close_pickup_selector");
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
