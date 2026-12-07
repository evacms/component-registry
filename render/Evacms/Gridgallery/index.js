(function (ec, cur, props) {

    ec.scripts.pushWaiter("lightgallery.js",function() {
        lightGallery($(cur).find(".lightGalleryHere")[0],{
            thumbnail:true,
            showThumbByDefault: true,
            exThumbImage:'data-exthumbimage'
        });
    });

    $(cur).find(".showAll").on("click",function(){
        delete props.show_all_button;
        delete props.id;
        cur.refreshMe(props);
    });

}(EvaComponent, CurComponentObject, CurComponentProps));