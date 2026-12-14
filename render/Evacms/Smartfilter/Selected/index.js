(function (ec, cur, props) {
    var $root = $(cur);
    var filterId = $root.attr("data-filter-id") || (props && props.filter_id) || "default";
    var defaultResetText = $root.attr("data-reset-text") || "Сбросить всё";
    var $list = $root.find(".js-esf-selected-list");

    function escapeHtml(str) {
        return String(str == null ? "" : str)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    function renderTags(payload) {
        var tags = (payload && Array.isArray(payload.tags)) ? payload.tags : [];
        var resetText = (payload && payload.reset_btn_text) ? payload.reset_btn_text : defaultResetText;

        if (!tags.length) {
            $root.addClass("is-empty");
            $list.empty();
            return;
        }

        var html = "";
        for (var i = 0; i < tags.length; i++) {
            var t = tags[i];
            html +=
                '<span class="Evacms_SmartfilterSelected__chip">' +
                    '<span class="Evacms_SmartfilterSelected__chipName">' + escapeHtml(t.name) + ':</span>' +
                    '<span class="Evacms_SmartfilterSelected__chipVal">' + escapeHtml(t.value) + '</span>' +
                    '<button type="button" class="Evacms_SmartfilterSelected__chipRemove js-esf-chip-remove" data-reset-id="' + escapeHtml(t.input_id) + '" aria-label="Удалить фильтр ' + escapeHtml(t.name) + '">' +
                        '<span class="mdi mdi-close" aria-hidden="true"></span>' +
                    '</button>' +
                '</span>';
        }
        html +=
            '<button type="button" class="Evacms_SmartfilterSelected__resetBtn js-esf-selected-reset">' +
                '<span>' + escapeHtml(resetText) + '</span>' +
                '<span class="mdi mdi-close" aria-hidden="true"></span>' +
            '</button>';

        $list.html(html);
        $root.removeClass("is-empty");
    }

    $root.on("click", ".js-esf-chip-remove", function (e) {
        e.preventDefault();
        var resetId = $(this).attr("data-reset-id");
        if (resetId) {
            ec.actions.fireAction("smartfilter_reset_item:" + filterId, resetId);
        }
    });

    $root.on("click", ".js-esf-selected-reset", function (e) {
        e.preventDefault();
        ec.actions.fireAction("smartfilter_reset_all:" + filterId);
    });

    var last = ec.actions.getLastCall("smartfilter_ready:" + filterId);
    if (last && last[0]) {
        renderTags(last[0]);
    }

    cur.listenAction("smartfilter_ready:" + filterId, function (payload) {
        renderTags(payload);
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
