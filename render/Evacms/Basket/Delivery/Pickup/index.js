(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = null;

    if (props.auto_set_pickpoint && parseInt(props.auto_set_pickpoint, 10) > 0) {
        ec.actions.fireAction("basket_set_structure_part", "courier.courier_id", parseInt(props.auto_set_pickpoint, 10));
    }

    $root.on("click", ".js-eb-choose-pickup", function (e) {
        e.preventDefault();
        props.show_pickup_selector = 1;
        cur.refreshMe(props);
    });

    cur.listenAction("close_pickup_selector", function () {
        if (props.show_pickup_selector) {
            props.show_pickup_selector = 0;
            cur.refreshMe(props);
        }
    });

    cur.listenAction("basket", function (data) {
        var sig = JSON.stringify(data ? data.courier : null);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            props.show_pickup_selector = 0;
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
