(function (ec, cur, props) {
    var $root = $(cur);

    $root.on("click", ".js-eb-legal-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_legal_selector");
    });

    $root.on("change", ".js-eb-legal-radio", function () {
        if ($(this).is(":checked")) {
            $root.find(".js-eb-legal-item").removeClass("is-selected");
            $(this).closest(".js-eb-legal-item").addClass("is-selected");
        }
    });

    $root.on("click", ".js-eb-legal-add", function (e) {
        e.preventDefault();
        ec.actions.fireAction("show_legal_editor", 0);
    });

    $root.on("click", ".js-eb-legal-edit", function (e) {
        e.preventDefault();
        e.stopPropagation();
        ec.actions.fireAction("show_legal_editor", $(this).attr("data-item-id"));
    });

    $root.on("click", ".js-eb-legal-confirm", function (e) {
        e.preventDefault();
        var $sel = $root.find(".js-eb-legal-item.is-selected");
        var id = $sel.length ? parseInt($sel.attr("data-item-id"), 10) : 0;
        ec.actions.fireAction("basket_set_structure_part", "buyer.buyer_id", id);
        ec.actions.fireAction("close_legal_selector");
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
