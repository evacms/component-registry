(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = null;

    cur.listenAction("basket", function (data) {
        var sig = JSON.stringify(data ? data.payment : null);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            $root.addClass("is-loading");
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
