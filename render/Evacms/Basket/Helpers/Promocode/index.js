(function (ec, cur, props) {
    var $root = $(cur);

    function applyPromo() {
        if (!window.ShopBasket) {
            return;
        }
        var $btn = $root.find(".js-eb-promo-apply");
        var val = String($root.find(".js-eb-promo-input").val() || "").trim();
        $btn.addClass("btnLoading");
        ShopBasket.setPromocode(val).then(function (data) {
            $btn.removeClass("btnLoading");
            if (data && data.answer) {
                data.answer.errors = data.errors || [];
                ec.actions.fireAction("basket", data.answer);
            }
        });
    }

    $root.on("click", ".js-eb-promo-apply", function (e) {
        e.preventDefault();
        applyPromo();
    });

    $root.on("keydown", ".js-eb-promo-input", function (e) {
        if (e.which === 13) {
            e.preventDefault();
            applyPromo();
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
