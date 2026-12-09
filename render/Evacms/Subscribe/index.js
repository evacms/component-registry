(function (ec, cur, props) {

    $(cur).find("form").on("submit",function(){
        props.email=$(cur).find(".email").val();
        props.accept=$(cur).find(".accept").is(":checked")?1:0;

        $(cur).find(".Evacms_Subscribe__btn, button[type='submit']").addClass("btnLoading");
        cur.refreshMe(props);

        return false;
    })

}(EvaComponent, CurComponentObject, CurComponentProps));