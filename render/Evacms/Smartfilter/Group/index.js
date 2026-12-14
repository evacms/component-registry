(function (ec, cur, props) {
    var $group = $(cur);
    var filterId = $group.attr("data-filter-id") || (props && props.filter_id) || "default";
    var fieldCode = $group.attr("data-field-code") || (props && props.field && props.field.code) || "";
    var $header = $group.children(".js-esf-group-toggle");
    var $content = $group.children(".Evacms_Smartfilter__groupContent");
    var $inner = $content.children(".Evacms_Smartfilter__groupInner");
    var animTimer = null;

    $header.on("click", function (e) {
        e.preventDefault();
        clearTimeout(animTimer);

        var innerHeight = $inner.outerHeight(true) || 0;
        var isOpen = $group.hasClass("is-open");

        if (isOpen) {
            $content.css("height", innerHeight + "px");
            // Принудительный reflow перед переходом в 0
            $content[0] && $content[0].offsetHeight;
            $content.css("height", "0px");
            $group.removeClass("is-open");
            $header.attr("aria-expanded", "false");
            ec.actions.fireAction("smartfilter_group_toggle:" + filterId, fieldCode, false);
        } else {
            $group.addClass("is-open");
            $header.attr("aria-expanded", "true");
            $content.css("height", innerHeight + "px");
            animTimer = setTimeout(function () {
                if ($group.hasClass("is-open")) {
                    $content.css("height", "auto");
                }
                ec.actions.fireAction("smartfilter_layout_sync:" + filterId);
            }, 220);
            ec.actions.fireAction("smartfilter_group_toggle:" + filterId, fieldCode, true);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
