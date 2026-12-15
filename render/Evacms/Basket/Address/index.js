(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = $root.attr("data-initial-sig") || null;

    function getSig(data) {
        var del = (data && data.delivery && data.delivery.detail) ? data.delivery.detail : {};
        var addr = (data && data.address) ? data.address : {};
        return JSON.stringify({
            delivery_id: parseInt(del.id, 10) || 0,
            need_address: (del.need_address && String(del.need_address) !== "0") ? 1 : 0,
            need_pickup: (del.need_pickup && String(del.need_pickup) !== "0") ? 1 : 0,
            address_id: parseInt(addr.address_id, 10) || 0
        });
    }

    $root.on("click", ".js-eb-use-dadata", function (e) {
        e.preventDefault();
        props.use_dadata_mode = 1;
        props.manual_address = 0;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-show-address-selector", function (e) {
        e.preventDefault();
        props.show_address_selector = 1;
        props.force_select_address = 0;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-add-saved-address", function (e) {
        e.preventDefault();
        props.show_address_editor = 1;
        props.edit_address_id = 0;
        cur.refreshMe(props);
    });

    cur.listenAction("enterManualAddress", function () {
        if (!props.show_address_editor) {
            props.use_dadata_mode = 0;
            props.manual_address = 1;
            cur.refreshMe(props);
        }
    });

    cur.listenAction("dadata_address", function (data) {
        if (!props.show_address_editor) {
            props.use_dadata_mode = 0;
            props.manual_address = 1;
            if (window.ShopBasket) {
                ShopBasket.setAddress(data || {}).then(function (res) {
                    if (res && res.answer) {
                        res.answer.errors = res.errors || [];
                        ec.actions.fireAction("basket", res.answer);
                    }
                    cur.refreshMe(props);
                });
            } else {
                ec.actions.fireAction("basket_set_structure_part", "address", data);
                cur.refreshMe(props);
            }
        }
    });

    cur.listenAction("show_address_editor", function (addrId) {
        props.show_address_editor = 1;
        props.edit_address_id = parseInt(addrId, 10) || 0;
        cur.refreshMe(props);
    });

    cur.listenAction("close_address_editor", function (savedId) {
        if (props.show_address_editor) {
            props.show_address_editor = 0;
            props.edit_address_id = 0;
            if (savedId) {
                props.show_address_selector = 1;
                props.force_select_address = parseInt(savedId, 10) || 0;
            }
            cur.refreshMe(props);
        }
    });

    cur.listenAction("close_address_selector", function () {
        props.show_address_selector = 0;
        cur.refreshMe(props);
    });

    cur.listenAction("basket", function (data) {
        var sig = getSig(data);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
