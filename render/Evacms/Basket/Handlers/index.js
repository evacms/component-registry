(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = null;

    function getSig(data) {
        return JSON.stringify((data && data.handlers) ? data.handlers : null);
    }

    $root.on("click", ".js-eb-handler", function (e) {
        e.preventDefault();
        if (!window.ShopBasket) {
            return;
        }
        var $btn = $(this);
        var handler = $btn.attr("data-handler");
        var current = [];
        $root.find(".js-eb-handler.is-selected").each(function () {
            var h = $(this).attr("data-handler");
            if (h) {
                current.push(h);
            }
        });
        var idx = current.indexOf(handler);
        if (idx > -1) {
            current.splice(idx, 1);
        } else if (handler) {
            current.push(handler);
        }
        $root.addClass("is-loading");
        ShopBasket.setHandlers(current).then(function (data) {
            if (data && data.answer) {
                data.answer.errors = data.errors || [];
                ec.actions.fireAction("basket", data.answer);
            }
        });
    });

    cur.listenAction("basket", function (data) {
        var sig = getSig(data);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
