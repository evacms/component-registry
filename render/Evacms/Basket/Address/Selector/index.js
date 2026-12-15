(function (ec, cur, props) {
    var $root = $(cur);

    $root.on("click", ".js-eb-addr-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_address_selector");
    });

    $root.on("change", ".js-eb-addr-radio", function () {
        if ($(this).is(":checked")) {
            $root.find(".js-eb-addr-item").removeClass("is-selected");
            $(this).closest(".js-eb-addr-item").addClass("is-selected");
        }
    });

    $root.on("click", ".js-eb-addr-add", function (e) {
        e.preventDefault();
        ec.actions.fireAction("show_address_editor", 0);
    });

    $root.on("click", ".js-eb-addr-edit", function (e) {
        e.preventDefault();
        e.stopPropagation();
        ec.actions.fireAction("show_address_editor", $(this).attr("data-address-id"));
    });

    $root.on("click", ".js-eb-addr-confirm", function (e) {
        e.preventDefault();
        var $sel = $root.find(".js-eb-addr-item.is-selected");
        if ($sel.length) {
            var id = parseInt($sel.attr("data-address-id"), 10) || 0;
            ec.actions.fireAction("basket_set_structure_part", "address", { address_id: id });
        }
        ec.actions.fireAction("close_address_selector");
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
