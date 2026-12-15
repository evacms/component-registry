(function (ec, cur, props) {
    var $root = $(cur);

    function applyWallet() {
        if (!window.ShopBasket) {
            return;
        }
        var raw = String($root.find(".js-eb-wallet-input").val() || "").replace(",", ".");
        var val = parseFloat(raw);
        if (isNaN(val) || val < 0) {
            val = 0;
        }
        var $btn = $root.find(".js-eb-wallet-apply");
        $btn.addClass("btnLoading");
        ShopBasket.useInternalAccount(val).then(function (data) {
            $btn.removeClass("btnLoading");
            if (data && data.answer) {
                data.answer.errors = data.errors || [];
                ec.actions.fireAction("basket", data.answer);
            }
        });
    }

    $root.on("click", ".js-eb-wallet-apply", function (e) {
        e.preventDefault();
        applyWallet();
    });

    $root.on("keydown", ".js-eb-wallet-input", function (e) {
        if (e.which === 13) {
            e.preventDefault();
            applyWallet();
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
