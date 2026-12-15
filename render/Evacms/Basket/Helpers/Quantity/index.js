(function (ec, cur, props) {
    if (props.readonly || !props.uid) {
        return;
    }

    var $root = $(cur);
    var multiplicity = parseFloat(props.multiplicity) || 1;
    var minOrder = parseFloat(props.min_order) || 1;
    var maxQty = (props.max !== null && typeof props.max !== "undefined") ? parseFloat(props.max) : null;
    var unit = props.unit || "шт";

    function roundQty(num) {
        return Math.round((num + Number.EPSILON) * 1000) / 1000;
    }

    var curQuantity = roundQty(parseFloat(props.quantity) || minOrder);
    var debounceTimer = null;

    function syncQuantity() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            if (!window.ShopBasket) {
                return;
            }
            ShopBasket.changeQuantity(props.uid, curQuantity).then(function (data) {
                if (data && data.answer) {
                    data.answer.errors = data.errors || [];
                    ec.actions.fireAction("basket", data.answer);
                }
            });
        }, 450);
    }

    function updateInput() {
        $root.find(".js-eb-qty-input").val(curQuantity + " " + unit);
    }

    $root.find(".js-eb-qty-plus").on("click", function () {
        var next = roundQty(curQuantity + multiplicity);
        if (maxQty !== null && !isNaN(maxQty) && next > maxQty) {
            ec.actions.fireAction("toast_message", "Достигнуто максимальное доступное количество товара", true);
            return;
        }
        curQuantity = next;
        updateInput();
        syncQuantity();
    });

    $root.find(".js-eb-qty-minus").on("click", function () {
        var next = roundQty(curQuantity - multiplicity);
        if (next < minOrder) {
            next = minOrder;
        }
        if (next === curQuantity) {
            return;
        }
        curQuantity = next;
        updateInput();
        syncQuantity();
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
