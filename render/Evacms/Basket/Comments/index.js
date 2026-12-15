(function (ec, cur, props) {
    var $root = $(cur);
    cur.listenAction("basket", function (data) {
        var next = (data && data.address && typeof data.address.comments === "string") ? data.address.comments : "";
        var $ta = $root.find("textarea");
        if ($ta.length && !$ta.is(":focus") && $ta.val() !== next) {
            $ta.val(next);
        }
    });
}(EvaComponent, CurComponentObject, CurComponentProps));
