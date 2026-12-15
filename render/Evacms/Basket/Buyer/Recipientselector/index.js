(function (ec, cur, props) {
    var $root = $(cur);

    $root.on("click", ".js-eb-rec-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_recipient_selector");
    });

    $root.on("change", ".js-eb-rec-radio", function () {
        if ($(this).is(":checked")) {
            $root.find(".js-eb-rec-item").removeClass("is-selected");
            $(this).closest(".js-eb-rec-item").addClass("is-selected");
        }
    });

    $root.on("click", ".js-eb-rec-add", function (e) {
        e.preventDefault();
        ec.actions.fireAction("show_recipient_editor", 0);
    });

    $root.on("click", ".js-eb-rec-edit", function (e) {
        e.preventDefault();
        e.stopPropagation();
        ec.actions.fireAction("show_recipient_editor", $(this).attr("data-item-id"));
    });

    $root.on("click", ".js-eb-rec-confirm", function (e) {
        e.preventDefault();
        var $sel = $root.find(".js-eb-rec-item.is-selected");
        if ($sel.length) {
            ec.actions.fireAction("basket_set_structure_part", "recipient.recipient_id", parseInt($sel.attr("data-item-id"), 10) || 0);
        }
        ec.actions.fireAction("close_recipient_selector");
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
