(function (ec, cur, props) {
    if (props.redirect_url) {
        window.location = props.redirect_url;
        return;
    }

    cur.listenAction("basket_success", function (data) {
        var orderId = (data && data.order_id) ? parseInt(data.order_id, 10) : 0;
        if (orderId > 0) {
            props.order_id = orderId;
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
