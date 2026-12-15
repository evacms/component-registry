(function (ec, cur, props) {
    var $root = $(cur);
    var lastSig = null;
    var activeReq = null;

    function getSig(data) {
        if (!data) {
            return "";
        }
        return JSON.stringify({
            summary: data.summary || 0,
            summary_original: data.summary_original || 0,
            promo_code: data.promo_code || "",
            options: data.options || [],
            errors: data.errors || [],
            internal: data.internal_accaunt_actual_used || null,
            payment: (data.payment && data.payment.structure) ? data.payment.structure : null,
            delivery: (data.delivery && data.delivery.structure) ? data.delivery.structure : null,
            delivery_sum: (data.delivery && data.delivery.summary) ? data.delivery.summary : 0,
            courier: (data.courier && data.courier.structure) ? data.courier.structure : null,
            courier_sum: (data.courier && data.courier.summary) ? data.courier.summary : 0,
            items_cnt: Array.isArray(data.items) ? data.items.length : 0,
            prod_sum: (data.product_summary && data.product_summary.summary) ? data.product_summary.summary : 0
        });
    }

    function syncPolicyState() {
        var $chk = $root.find(".js-eb-accept-policy");
        var $btn = $root.find(".js-eb-public-order");
        if (!$chk.length || !$btn.length) {
            return;
        }
        var ok = $chk.is(":checked");
        props.accept_policy = ok ? 1 : 0;
        $btn.prop("disabled", !ok).toggleClass("is-disabled", !ok);
    }

    $root.on("change", ".js-eb-accept-policy", syncPolicyState);
    syncPolicyState();

    $root.on("click", ".js-eb-auth-checkout", function (e) {
        e.preventDefault();
        var url = $(this).attr("data-checkout-url") || "";
        var actionName = $(this).attr("data-auth-action") || "showUserPopup";
        ec.actions.fireAction(actionName, {
            on_success_url: url,
            title: "Для оформления заказа войдите в учётную запись или зарегистрируйтесь."
        });
    });

    $root.on("click", ".js-eb-clear-promo", function (e) {
        e.preventDefault();
        if (!window.ShopBasket) {
            return;
        }
        ShopBasket.setPromocode("").then(function (data) {
            if (data && data.answer) {
                data.answer.errors = data.errors || [];
                ec.actions.fireAction("basket", data.answer);
            }
        });
    });

    $root.on("click", ".js-eb-clear-wallet", function (e) {
        e.preventDefault();
        if (!window.ShopBasket) {
            return;
        }
        ShopBasket.useInternalAccount(0).then(function (data) {
            if (data && data.answer) {
                data.answer.errors = data.errors || [];
                ec.actions.fireAction("basket", data.answer);
            }
        });
    });

    $root.on("click", ".js-eb-public-order", function (e) {
        e.preventDefault();
        var $btn = $(this);
        var $chk = $root.find(".js-eb-accept-policy");
        if ($chk.length && !$chk.is(":checked")) {
            return;
        }
        if ($btn.hasClass("btnLoading") || !window.ShopBasket) {
            return;
        }

        $btn.addClass("btnLoading");
        var $errors = $root.find(".js-eb-order-errors");
        $errors.empty();

        var flushPromise = (window.evaBasketStructureManager && typeof window.evaBasketStructureManager.flushPending === "function")
            ? window.evaBasketStructureManager.flushPending()
            : $.Deferred().resolve().promise();

        flushPromise.then(function () {
            return ShopBasket.getMyBasket();
        }).then(function (curBasket) {
            if (!curBasket || !curBasket.answer || !curBasket.answer.basket) {
                $btn.removeClass("btnLoading");
                return;
            }
            var signature = curBasket.answer;
            ShopBasket.publicOrder(signature.basket).then(function (data) {
                $btn.removeClass("btnLoading");
                var hasGlobalErr = utils.isGlobalError(data, false, $errors);
                if (!hasGlobalErr && data && data.answer && data.answer.order_id) {
                    ec.actions.fireAction("basket_success", data.answer);
                    ec.actions.fireAction("evacms_basket_order_created", {
                        order: data.answer,
                        basket: signature
                    });
                } else {
                    if ($errors.text().trim() === "") {
                        var msgs = [];
                        if (data && Array.isArray(data.errors)) {
                            for (var i = 0; i < data.errors.length; i++) {
                                if (data.errors[i] && data.errors[i].str) {
                                    msgs.push(data.errors[i].str);
                                }
                            }
                        }
                        if (msgs.length === 0) {
                            msgs.push("Не удалось оформить заказ. Проверьте заполненные данные.");
                        }
                        var html = "";
                        for (var j = 0; j < msgs.length; j++) {
                            html += "<div>" + $("<div>").text(msgs[j]).html() + "</div>";
                        }
                        $errors.html(html);
                    }
                }
            });
        });
    });

    cur.listenAction("basket", function (data) {
        var sig = getSig(data);
        if (lastSig === null || sig !== lastSig) {
            lastSig = sig;
            if (activeReq && typeof activeReq.abort === "function") {
                activeReq.abort();
            }
            var $chk = $root.find(".js-eb-accept-policy");
            if ($chk.length) {
                props.accept_policy = $chk.is(":checked") ? 1 : 0;
            }
            $root.addClass("is-loading");
            activeReq = cur.refreshMe(props);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
