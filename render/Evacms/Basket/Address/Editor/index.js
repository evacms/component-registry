(function (ec, cur, props) {
    var $root = $(cur);
    var curData = (props.cur_data && typeof props.cur_data === "object" && !Array.isArray(props.cur_data))
        ? props.cur_data
        : {};

    $root.on("input change", ".js-eb-ae-field", function () {
        var key = $(this).attr("data-key");
        if (!key) {
            return;
        }
        curData[key] = $(this).val();
        if (["post_town", "post_street", "post_house", "post_housing", "post_building"].indexOf(key) !== -1) {
            curData.post_map_lat = "";
            curData.post_map_lng = "";
        }
        props.cur_data = curData;
    });

    cur.listenAction("enterManualAddress", function () {
        props.hide_autocomplete = 1;
        props.cur_data = curData;
        cur.refreshMe(props);
    });

    cur.listenAction("dadata_address", function (addr) {
        var clearKeys = ["post_street", "post_town", "post_house", "post_housing", "post_building", "post_flat", "post_office", "post_index", "post_floor", "post_entrance", "post_map_lng", "post_map_lat"];
        for (var i = 0; i < clearKeys.length; i++) {
            curData[clearKeys[i]] = "";
        }
        if (addr && typeof addr === "object") {
            for (var k in addr) {
                if (Object.prototype.hasOwnProperty.call(addr, k)) {
                    curData[k] = addr[k];
                }
            }
        }
        props.cur_data = curData;
        props.hide_autocomplete = 1;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-ae-other", function (e) {
        e.preventDefault();
        props.hide_autocomplete = 0;
        props.cur_data = curData;
        cur.refreshMe(props);
    });

    $root.on("click", ".js-eb-ae-cancel", function (e) {
        e.preventDefault();
        ec.actions.fireAction("close_address_editor", 0);
    });

    $root.on("click", ".js-eb-ae-delete", function (e) {
        e.preventDefault();
        var id = $(this).attr("data-id");
        if (!id || !confirm("Удалить адрес?")) {
            return;
        }
        utils.apiPost("/sysapi/category/shop_client_address/delete", { items: [id] }).then(function () {
            ec.actions.fireAction("close_address_editor", 0);
        });
    });

    $root.on("click", ".js-eb-ae-save", function (e) {
        e.preventDefault();
        var $btn = $(this);
        if ($btn.hasClass("btnLoading")) {
            return;
        }
        $btn.addClass("btnLoading");
        var endpoint = props.address_id
            ? ("/sysapi/category/shop_client_address/data/" + props.address_id)
            : "/sysapi/category/shop_client_address/data/add";

        utils.apiPost(endpoint, {
            name: "",
            address__index: curData.post_index || "",
            address__town: curData.post_town || "",
            address__street: curData.post_street || "",
            address__house: curData.post_house || "",
            address__housing: curData.post_housing || "",
            address__building: curData.post_building || "",
            address__flat: curData.post_flat || "",
            address__office: curData.post_office || "",
            address__entrance: curData.post_entrance || "",
            address__floor: curData.post_floor || "",
            address__map__lat: curData.post_map_lat || "",
            address__map__lng: curData.post_map_lng || "",
            comment: curData.comments || "",
            owner: props.user_id,
            button: "apply"
        }).then(function (res) {
            $btn.removeClass("btnLoading");
            if (res && res.answer && !res.errors) {
                ec.actions.fireAction("close_address_editor", res.answer.return_value || props.address_id || 0);
            } else {
                utils.isGlobalError(res, false, $root.find(".js-eb-ae-errors"));
            }
        });
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
