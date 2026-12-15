(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = null;

    function getSig(data) {
        return JSON.stringify({
            delivery: data ? data.delivery : null,
            addrTown: (data && data.address) ? (data.address.post_town || "") : "",
            addrId: (data && data.address) ? (data.address.address_id || 0) : 0
        });
    }

    cur.listenAction("basket", function (data) {
        var sig = getSig(data);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            $root.addClass("is-loading");
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
