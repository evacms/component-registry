(function (ec, cur, props) {

    $(cur).find(".prevPage").on("click", function (){
        ec.actions.fireAction("slink_move_next", props.code);
    });

    $(cur).find(".nextPage").on("click", function (){
        ec.actions.fireAction("slink_move_prev", props.code);
    });

    // ec.scripts.pushWaiter("lightgallery.js",function() {
    //     lightGallery($(cur).find(".slink-slides-wrap")[0],{
    //         dynamic: true,
    //         thumbnail:true,
    //         dynamicEl: props.lg_obs,
    //         showThumbByDefault: true,
    //         exThumbImage:'data-exthumbimage'
    //     });
    // });

    const showPopup=function(index){
        $(cur).on("onCloseAfter.lg", function () {
            var uid = $(cur).attr("lg-uid");
            window.lgData[uid].destroy(true);
        });
        lightGallery($(cur)[0], {
            dynamic: true,
            dynamicEl: props.lg_obs,
            index: index
        });
    };

    const mouseDown={x:0,y:0};
    $(cur).find(".lightGalleryIniter").on("mousedown",function (e) {
        mouseDown.x=e.clientX;
        mouseDown.y=e.clientY;
    });
    $(cur).find(".lightGalleryIniter").on("mouseup",function (e) {
        if(!$(this).is(".disableLightGallery")) {
            if (Math.abs(e.clientX - mouseDown.x) < 3 && Math.abs(e.clientY - mouseDown.y) < 3) {
                showPopup($(this).data().lgIndex);
                return false;
            }
        }
    });

}(EvaComponent, CurComponentObject, CurComponentProps));