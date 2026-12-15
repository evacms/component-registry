(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = $root.attr("data-initial-sig") || null;
    var useDadata = $root.attr("data-use-dadata") === "1";

    function getSig(data) {
        return JSON.stringify({
            buyer_id: parseInt((data && data.buyer) ? data.buyer.buyer_id : 0, 10) || 0,
            client_type: (data && data.buyer) ? (data.buyer.client_type || "") : "",
            recipient_not_me: (data && data.recipient && data.recipient.recipient_not_me) ? 1 : 0,
            recipient_id: parseInt((data && data.recipient) ? data.recipient.recipient_id : 0, 10) || 0
        });
    }

    cur.listenAction("basket", function (data) {
        var sig = getSig(data);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            cur.refreshMe(props);
        }
    });

    $root.on("click", ".js-eb-show-buyer-form", function (e) {
        e.preventDefault();
        props.force_form = 1;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-add-legal", function (e) {
        e.preventDefault();
        props.show_legal_editor = 1;
        props.legal_id = 0;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-show-legal-selector", function (e) {
        e.preventDefault();
        props.show_legal_selector = 1;
        props.force_legal_select = 0;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-show-recipient-selector", function (e) {
        e.preventDefault();
        props.show_recipient_selector = 1;
        props.force_recipient_select = 0;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-client-type", function (e) {
        e.preventDefault();
        var nextType = $(this).attr("data-client-type") || "individual";
        if (props.guest_client_type !== nextType) {
            props.guest_client_type = nextType;
            cur.refreshMe(props);
        }
    });

    // Guest legal INN/OGRN and BIK autofill
    $root.on("input", ".js-eb-guest-inn", function () {
        if (!useDadata) {
            return;
        }
        var val = String($(this).val() || "").trim();
        if (val.length === 10 || val.length === 12) {
            utils.apiPost("/eva2/modules/addModules/shop/api.php?operation=dadata_getByInn", { inn: val }).then(function (ret) {
                if (ret && ret.answer && ret.answer.data) {
                    var d = ret.answer.data;
                    var compName = (d.name && d.name.short_with_opf) ? d.name.short_with_opf : (ret.answer.value || "");
                    if (compName) {
                        $root.find(".js-eb-guest-legal-name").val(compName).trigger("input");
                    }
                    if (d.kpp) {
                        $root.find(".js-eb-guest-kpp").val(d.kpp).trigger("input");
                    }
                    if (d.ogrn) {
                        $root.find(".js-eb-guest-ogrn").val(d.ogrn).trigger("input");
                    }
                }
            });
        }
    });

    $root.on("input", ".js-eb-guest-bik", function () {
        var val = String($(this).val() || "").trim();
        if (val.length === 9) {
            utils.apiGet("https://bik-info.ru/api.html?type=json&bik=" + encodeURIComponent(val)).then(function (ret) {
                if (ret && !ret.error) {
                    if (ret.ks) {
                        $root.find(".js-eb-guest-ks").val(ret.ks).trigger("input");
                    }
                    if (ret.name) {
                        var bName = String(ret.name).replace(/&quot;/gi, '"');
                        $root.find(".js-eb-guest-bank-name").val(bName).trigger("input");
                    }
                }
            });
        }
    });

    // Modal callbacks
    cur.listenAction("close_legal_selector", function () {
        props.show_legal_selector = 0;
        cur.refreshMe(props);
    });

    cur.listenAction("show_legal_editor", function (id) {
        props.show_legal_editor = 1;
        props.legal_id = parseInt(id, 10) || 0;
        cur.refreshMe(props);
    });

    cur.listenAction("close_legal_editor", function (savedId) {
        props.show_legal_editor = 0;
        props.legal_id = 0;
        if (savedId) {
            props.show_legal_selector = 1;
            props.force_legal_select = parseInt(savedId, 10) || 0;
        }
        cur.refreshMe(props);
    });

    cur.listenAction("close_recipient_selector", function () {
        props.show_recipient_selector = 0;
        cur.refreshMe(props);
    });

    cur.listenAction("show_recipient_editor", function (id) {
        props.show_recipient_editor = 1;
        props.recipient_id = parseInt(id, 10) || 0;
        cur.refreshMe(props);
    });

    cur.listenAction("close_recipient_editor", function (savedId) {
        props.show_recipient_editor = 0;
        props.recipient_id = 0;
        if (savedId) {
            props.show_recipient_selector = 1;
            props.force_recipient_select = parseInt(savedId, 10) || 0;
        }
        cur.refreshMe(props);
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
