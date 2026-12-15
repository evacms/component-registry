(function (ec, cur, props) {
    if (typeof window.ShopBasket === "undefined" && typeof evaShopBasket === "function") {
        window.ShopBasket = new evaShopBasket();
    }

    function createStructureManager() {
        var self = {
            struct: {},
            listeners: {},
            timers: {},
            dirtySections: {}
        };

        self.addListener = function (inputStr, callback, delay) {
            var arr = Array.isArray(inputStr) ? inputStr : [inputStr];
            var returns = [];
            for (var i = 0; i < arr.length; i++) {
                var str = arr[i];
                if (!self.listeners[str]) {
                    self.listeners[str] = [];
                }
                self.listeners[str].push({ callback: callback, delay: delay || 0 });
                (function (key, idx) {
                    returns.push(function () {
                        if (self.listeners[key]) {
                            self.listeners[key][idx] = null;
                        }
                    });
                })(str, self.listeners[str].length - 1);
            }
            return function () {
                for (var j = 0; j < returns.length; j++) {
                    returns[j]();
                }
            };
        };

        self.fireListener = function (str) {
            var list = self.listeners[str];
            if (!list) {
                return;
            }
            for (var i = 0; i < list.length; i++) {
                var callOb = list[i];
                if (!callOb) {
                    continue;
                }
                if (callOb.delay) {
                    var timerKey = str + "-" + i;
                    if (self.timers[timerKey]) {
                        clearTimeout(self.timers[timerKey]);
                    }
                    (function (cb, key) {
                        self.timers[key] = setTimeout(function () {
                            cb(self.getStructurePart(str));
                        }, callOb.delay);
                    })(callOb.callback, timerKey);
                } else {
                    callOb.callback(self.getStructurePart(str));
                }
            }
        };

        self.setCurrentStructure = function (val) {
            if (!val || typeof val !== "object") {
                return;
            }
            var next = JSON.parse(JSON.stringify(val));
            var emptyCheck = ["order", "courier", "delivery", "payment", "recipient", "buyer", "address", "fields"];
            for (var i = 0; i < emptyCheck.length; i++) {
                var code = emptyCheck[i];
                if (!next[code] || (Array.isArray(next[code]) && next[code].length === 0)) {
                    next[code] = {};
                }
                // Preserve locally edited dirty section until its debounced/flushed save finishes
                if (self.dirtySections[code] && self.struct[code] && typeof self.struct[code] === "object") {
                    next[code] = $.extend({}, next[code], self.struct[code]);
                }
            }
            self.struct = next;
        };

        self.setStructurePart = function (str, val) {
            var ex = String(str).split(".");
            var part = self.struct;
            for (var i = 0; i < ex.length; i++) {
                var curCode = ex[i];
                if (i === ex.length - 1) {
                    part[curCode] = val;
                } else {
                    if (!part[curCode] || typeof part[curCode] !== "object" || Array.isArray(part[curCode])) {
                        part[curCode] = {};
                    }
                    part = part[curCode];
                }
            }

            if (ex.length === 1 && val && typeof val === "object") {
                self.fireListener(str);
                var allKeys = Object.keys(self.struct[str] || {}).concat(Object.keys(val));
                var seen = {};
                for (var k = 0; k < allKeys.length; k++) {
                    var key = allKeys[k];
                    if (!seen[key]) {
                        seen[key] = true;
                        self.fireListener(str + "." + key);
                    }
                }
            } else {
                self.fireListener(str);
                if (ex.length > 1) {
                    self.fireListener(ex[0]);
                }
            }
        };

        self.getStructurePart = function (str) {
            var ex = String(str).split(".");
            var part = self.struct;
            for (var i = 0; i < ex.length; i++) {
                if (part === null || typeof part !== "object") {
                    return undefined;
                }
                part = part[ex[i]];
            }
            return part;
        };

        return self;
    }

    var $root = $(cur);
    var manager = createStructureManager();
    if (props.struct) {
        manager.setCurrentStructure(props.struct);
    }
    window.evaBasketStructureManager = manager;

    var lastBasketData = null;

    function fireBasketResponse(data) {
        if (!data || !data.answer) {
            return;
        }
        data.answer.errors = data.errors || [];
        ec.actions.fireAction("basket", data.answer);
    }

    function markDirtyAndSet(fieldName, val) {
        var section = String(fieldName).split(".")[0];
        if (section === "buyer" || section === "address" || section === "recipient") {
            manager.dirtySections[section] = true;
        }
        manager.setStructurePart(fieldName, val);
    }

    // Bind reactive fields strictly within this basket container
    $root.on("input change", "[data-basket-field-name]", function (e) {
        var $el = $(this);
        var fieldName = $el.attr("data-basket-field-name");
        if (!fieldName) {
            return;
        }
        if ($el.is("input[type='checkbox']")) {
            if (e.type !== "change") {
                return;
            }
            markDirtyAndSet(fieldName, $el.is(":checked") ? 1 : 0);
        } else if ($el.is("input[type='radio']")) {
            if (e.type !== "change" || !$el.is(":checked")) {
                return;
            }
            markDirtyAndSet(fieldName, $el.val());
        } else if ($el.is("select")) {
            if (e.type !== "change") {
                return;
            }
            markDirtyAndSet(fieldName, $el.val());
        } else {
            markDirtyAndSet(fieldName, $el.val());
        }
    });

    manager.flushPending = function () {
        for (var tKey in manager.timers) {
            if (Object.prototype.hasOwnProperty.call(manager.timers, tKey)) {
                clearTimeout(manager.timers[tKey]);
                delete manager.timers[tKey];
            }
        }
        // Sync current DOM values into struct before saving
        $root.find("[data-basket-field-name]").each(function () {
            var $el = $(this);
            var fieldName = $el.attr("data-basket-field-name");
            if (!fieldName) { return; }
            var sec = String(fieldName).split(".")[0];
            if (sec !== "buyer" && sec !== "address" && sec !== "recipient") { return; }
            if ($el.is("input[type='checkbox']")) {
                if (!manager.struct[sec]) { manager.struct[sec] = {}; }
                manager.struct[sec][fieldName.split(".")[1]] = $el.is(":checked") ? 1 : 0;
            } else if (!$el.is("input[type='radio']") || $el.is(":checked")) {
                var val = $el.val();
                if (!manager.struct[sec]) { manager.struct[sec] = {}; }
                if (manager.struct[sec][fieldName.split(".")[1]] !== val) {
                    manager.struct[sec][fieldName.split(".")[1]] = val;
                    manager.dirtySections[sec] = true;
                }
            }
        });

        var promises = [];
        if (window.ShopBasket) {
            if (manager.dirtySections.buyer) {
                manager.dirtySections.buyer = false;
                promises.push(ShopBasket.setBuyer(manager.getStructurePart("buyer") || {}));
            }
            if (manager.dirtySections.recipient) {
                manager.dirtySections.recipient = false;
                promises.push(ShopBasket.setRecipient(manager.getStructurePart("recipient") || {}));
            }
            if (manager.dirtySections.address) {
                manager.dirtySections.address = false;
                promises.push(ShopBasket.setAddress(manager.getStructurePart("address") || {}));
            }
        }
        return $.when.apply($, promises);
    };

    // Debounced address text fields
    manager.addListener([
        "address.post_index",
        "address.post_town",
        "address.post_street",
        "address.post_building",
        "address.post_housing",
        "address.post_flat",
        "address.post_office",
        "address.post_map_lat",
        "address.post_map_lng",
        "address.post_country",
        "address.post_entrance",
        "address.post_floor",
        "address.post_house",
        "address.address",
        "address.comments"
    ], function () {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.address = false;
        ShopBasket.setAddress(manager.getStructurePart("address") || {}).then(function (data) {
            fireBasketResponse(data);
        });
    }, 450);

    // Immediate saved address selection
    manager.addListener([
        "address.address_id"
    ], function () {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.address = false;
        ShopBasket.setAddress(manager.getStructurePart("address") || {}).then(function (data) {
            fireBasketResponse(data);
        });
    });

    manager.addListener("address.id", function (part) {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.address = false;
        ShopBasket.setAddress({ id: part }).then(function (data) {
            fireBasketResponse(data);
        });
    });

    // Recipient
    manager.addListener(["recipient.recipient_not_me", "recipient.recipient_id"], function () {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.recipient = false;
        ShopBasket.setRecipient(manager.getStructurePart("recipient") || {}).then(function (data) {
            fireBasketResponse(data);
        });
    });

    manager.addListener(["recipient.email", "recipient.fio", "recipient.tel"], function () {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.recipient = false;
        ShopBasket.setRecipient(manager.getStructurePart("recipient") || {});
    }, 450);

    // Buyer
    manager.addListener(["buyer.buyer_id"], function () {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.buyer = false;
        ShopBasket.setBuyer(manager.getStructurePart("buyer") || {}).then(function (data) {
            fireBasketResponse(data);
        });
    });

    manager.addListener([
        "buyer.email",
        "buyer.fio",
        "buyer.tel",
        "buyer.legal_inn",
        "buyer.legal_kpp",
        "buyer.legal_ogrn",
        "buyer.legal_name",
        "buyer.legal_address",
        "buyer.legal_rs",
        "buyer.legal_bank_bik",
        "buyer.legal_bank_ks",
        "buyer.legal_bank_name"
    ], function () {
        if (!window.ShopBasket) {
            return;
        }
        manager.dirtySections.buyer = false;
        ShopBasket.setBuyer(manager.getStructurePart("buyer") || {});
    }, 450);

    // Delivery (resets courier when switching delivery)
    manager.addListener("delivery.id", function (part) {
        if (!window.ShopBasket) {
            return;
        }
        var applyDelivery = function () {
            ShopBasket.setDelivery({ id: part }).then(function (data) {
                fireBasketResponse(data);
            });
        };
        if (lastBasketData && lastBasketData.courier && lastBasketData.courier.structure && lastBasketData.courier.structure.courier_id) {
            ShopBasket.setCourier({}).then(applyDelivery);
        } else {
            applyDelivery();
        }
    });

    // Courier / pickup point
    manager.addListener("courier.courier_id", function (part) {
        if (!window.ShopBasket) {
            return;
        }
        ShopBasket.setCourier({ courier_id: part }).then(function (data) {
            fireBasketResponse(data);
        });
    });

    // Payment
    manager.addListener("payment.id", function (part) {
        if (!window.ShopBasket) {
            return;
        }
        ShopBasket.setPayment({ id: part }).then(function (data) {
            fireBasketResponse(data);
        });
    });

    cur.listenAction("basket_set_structure_part", function (part, value) {
        manager.setStructurePart(part, value);
    });

    cur.listenAction("basket_success", function () {
        $root.find(".js-eb-loading").addClass("is-hidden");
        $root.find(".js-eb-full").addClass("is-hidden");
        $root.find(".js-eb-empty").addClass("is-hidden");
        $root.find(".js-eb-success").removeClass("is-hidden");
    });

    cur.listenAction("refresh_basket", function () {
        if (!window.ShopBasket) {
            return;
        }
        ShopBasket.getMyBasket().then(function (data) {
            $root.find(".js-eb-loading").addClass("is-hidden");
            if (data && data.answer) {
                fireBasketResponse(data);
            }
        });
    });

    cur.listenAction("basket", function (data) {
        if (!data) {
            return;
        }
        lastBasketData = data;
        if (data.full_structure) {
            manager.setCurrentStructure(data.full_structure);
        }
        $root.find(".js-eb-loading").addClass("is-hidden");
        var items = Array.isArray(data.items) ? data.items : [];
        if (items.length === 0) {
            $root.find(".js-eb-full").addClass("is-hidden");
            $root.find(".js-eb-empty").removeClass("is-hidden");
        } else {
            $root.find(".js-eb-full").removeClass("is-hidden");
            $root.find(".js-eb-empty").addClass("is-hidden");
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
