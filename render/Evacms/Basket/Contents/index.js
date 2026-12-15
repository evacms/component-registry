(function (ec, cur, props) {
    var $root = $(cur);
    var lastSignature = null;

    function buildSignature(data) {
        var items = (data && Array.isArray(data.items)) ? data.items : [];
        var parts = [items.length];
        for (var i = 0; i < items.length; i++) {
            var it = items[i] || {};
            var st = it.structure || {};
            parts.push([
                st.uid || "",
                st.type || "",
                st.category_code || "",
                st.category_id || "",
                st.item_id || "",
                st.price_id || "",
                st.for_uid || "",
                it.quantity || 0,
                it.price_per_one || 0,
                it.summary || 0
            ].join(":"));
        }
        return parts.join("|");
    }

    $root.on("click", ".js-eb-delete-item", function (e) {
        e.preventDefault();
        var uid = $(this).attr("data-uid");
        if (!uid || !window.ShopBasket) {
            return;
        }
        var $btn = $(this);
        $btn.addClass("is-busy");
        ShopBasket.deleteItemFromBasket(uid).then(function (data) {
            if (data && data.answer) {
                data.answer.errors = data.errors || [];
                ec.actions.fireAction("basket", data.answer);
            }
        });
    });

    cur.listenAction("basket", function (data) {
        var sig = buildSignature(data);
        if (lastSignature === null || sig !== lastSignature) {
            lastSignature = sig;
            $root.addClass("is-loading");
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
