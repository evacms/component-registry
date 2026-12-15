(function (ec, cur, props) {
    var $root = $(cur);
    var payClient = (typeof InstantPay === "function") ? new InstantPay() : null;

    $root.on("click", ".js-eod-pay-trigger", function (e) {
        e.preventDefault();
        var $btn = $(this);
        var paymentCode = $btn.attr("data-payment") || "";
        var subMethod = $btn.attr("data-sub-method") || "";

        if (paymentCode === "yookassa" && !subMethod) {
            props.show_yookassa_methods = 1;
            cur.refreshMe(props);
            return;
        }
        if ($btn.hasClass("btnLoading") || !payClient || !props.order_id) {
            return;
        }
        $btn.addClass("btnLoading");
        var $errors = $root.find(".js-eod-pay-errors");
        $errors.empty();
        payClient.initPayment(
            paymentCode,
            props.order_id,
            function (res) {
                $btn.removeClass("btnLoading");
                utils.isGlobalError(res, false, $errors);
            },
            props.redirect_to || false,
            subMethod ? { method: subMethod } : {}
        );
    });

    $root.on("click", ".js-eod-pay-modal-close", function (e) {
        e.preventDefault();
        props.show_yookassa_methods = 0;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eod-cashless-pdf", function (e) {
        e.preventDefault();
        var $btn = $(this);
        var pdfUrl = $btn.attr("data-pdf-url") || "";
        if (!pdfUrl || $btn.hasClass("btnLoading")) {
            return;
        }
        $btn.addClass("btnLoading");
        utils.apiPost(pdfUrl, {}).then(function (data) {
            setTimeout(function () {
                $btn.removeClass("btnLoading");
            }, 600);
            if (!utils.isGlobalError(data) && data && data.answer) {
                window.location = data.answer;
            }
        });
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
