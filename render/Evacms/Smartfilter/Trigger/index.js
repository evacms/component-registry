(function (ec, cur, props) {
    var $root = $(cur);
    var filterId = $root.attr("data-filter-id") || (props && props.filter_id) || "default";
    var $count = $root.find(".js-esf-trigger-count");

    function updateCount(num) {
        var n = parseInt(num, 10) || 0;
        if (n > 0) {
            $count.text(n).addClass("is-visible");
        } else {
            $count.text("").removeClass("is-visible");
        }
    }

    $root.on("click", ".js-esf-trigger-open", function (e) {
        e.preventDefault();
        ec.actions.fireAction("smartfilter_mobile_open:" + filterId);
    });

    var last = ec.actions.getLastCall("smartfilter_ready:" + filterId);
    if (last && last[0]) {
        updateCount(last[0].active_count);
    }

    cur.listenAction("smartfilter_ready:" + filterId, function (payload) {
        if (payload) {
            updateCount(payload.active_count);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
