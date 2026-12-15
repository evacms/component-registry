(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = null;

    function getSig(data) {
        return JSON.stringify({
            intervals: (data && data.delivery && data.delivery.detail) ? (data.delivery.detail.time_intervals || null) : null,
            courier: (data && data.courier) ? { s: data.courier.start_date || "", e: data.courier.end_date || "" } : null
        });
    }

    $root.on("click", ".js-eb-date-pill", function (e) {
        e.preventDefault();
        var date = $(this).attr("data-date");
        if (!date) {
            return;
        }
        $root.find(".js-eb-date-pill").removeClass("is-selected").attr("aria-selected", "false");
        $(this).addClass("is-selected").attr("aria-selected", "true");
        $root.find(".js-eb-date-panel").addClass("is-hidden");
        $root.find(".js-eb-date-panel[data-date='" + date + "']").removeClass("is-hidden");
    });

    $root.on("change", ".js-eb-interval-select", function () {
        var $sel = $(this);
        var val = $sel.val();
        var $panel = $sel.closest(".js-eb-date-panel");

        if (val === "choose_hours") {
            $panel.find(".js-eb-hours-wrap").removeClass("is-hidden");
            return;
        }
        if (!$sel.hasClass("js-eb-hours-select")) {
            $panel.find(".js-eb-hours-wrap").addClass("is-hidden");
        }
        if (!val || !window.ShopBasket) {
            return;
        }
        var $opt = $sel.find("option:selected");
        ShopBasket.setCourier({
            date: $opt.attr("data-date") || "",
            start_time: $opt.attr("data-start-time") || "",
            end_time: $opt.attr("data-end-time") || ""
        }).then(function (data) {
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
