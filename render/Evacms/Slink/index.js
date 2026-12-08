(function (ec, cur, props) {

    function sliderScroller(opts)
    {
        var self=this;

        self.slides=[];
        self.page=0;
        self.scroller_width=0;
        self.prevent_anchors=false;

        self.opts={
            ob: opts.ob,
            center: opts.center?true:false,
            scroller: opts.scroller,
            edges_width:15,
            callbacks:opts.callbacks,
        };

        if(!opts.scroller) {
            self.opts.scroller=self.opts.ob.find(".slink-scroll");
        }
        self.mouse={
          start:{x:0,y:0},
          move:{x:0,y:0}
        };
        self.edges={
            left:0,
            right:0
        };
        self.pagesMarks=[];

        self.setEdge=function(type, num) {
            if(self.edges[type] !== num) {
                self.edges[type] = num;
                self.renderEdges();
                self.renderButtons();
            }
        };
        self.renderEdges=function() {

            self.opts.ob.find(".slink-edge-left").css({
                width: self.edges.left,
            });

            self.opts.ob.find(".slink-edge-right").css({
                width: self.edges.right,
            });
        };
        self.renderButtons=function () {

            const ret={left: false, right:false};
            const leftBtns=self.opts.ob.find(".slink-btn-left");
            const rightBtns=self.opts.ob.find(".slink-btn-right");
            if(self.edges.left>=self.opts.edges_width) {
                ret.left=true;
                leftBtns.removeClass("dn").prop("disabled", false);
            } else {
                ret.left=false;
                leftBtns.addClass("dn").prop("disabled", true);
            }

            if(self.edges.right>=self.opts.edges_width) {
                ret.right=true;
                rightBtns.removeClass("dn").prop("disabled", false);
            } else {
                ret.right=false;
                rightBtns.addClass("dn").prop("disabled", true);
            }

            self.opts.ob.toggleClass("slink-no-scroll", !ret.left && !ret.right);

            this.callCalback("renderLeftRight", ret);

            console.log('self.edges',self.edges);

        };
        self.bindButtons=function() {
            self.opts.ob.find(".slink-btn-left").on("click", function () {
                self.moveLeft();
                return false;
            });
            self.opts.ob.find(".slink-btn-right").on("click", function () {
                self.moveRight();
                return false;
            });
        }
        self.moveLeft=function(){
            self.moveToPrev();
        };
        self.moveRight=function() {
            self.moveToNext();
        };
        self.moveToPrev=function(partialMode) {
            var visibleFound = false;
            var cnt=self.slides.length-1;
            if(self.opts.center) {
                var notVisSlides=[];
                for (var realI in self.slides) {
                    var i = cnt - realI;
                    var slide = self.slides[i];
                    if (visibleFound) {
                        if (!slide.visibleFull) {
                            notVisSlides.push(slide);
                        }
                    } else {
                        if (partialMode) {
                            if (slide.visiblePart) {
                                visibleFound = true;
                            }
                        } else {
                            if (slide.visibleFull) {
                                visibleFound = true;
                            }
                        }
                    }
                }
                if(notVisSlides.length) {
                    var sumLen = 0;
                    var centerMe = [];
                    for (var i in notVisSlides) {
                        if (sumLen + notVisSlides[i].widthPlus <= self.opts.scroller.width()) {
                            sumLen += notVisSlides[i].widthPlus;
                            centerMe.push(notVisSlides[i]);
                        }
                    }
                    if (centerMe.length) {
                        // Группа растёт влево от centerMe[0] — центрируем
                        // по самому левому слайду группы
                        var leftMost = centerMe[centerMe.length - 1];
                        var left = leftMost.relOffset.left - (self.opts.scroller.width() - sumLen) / 2;
                        self.animateScrollTo(left);
                        return true;
                    }
                }
                self.moveToPrev(true);
            } else {
                for (var realI in self.slides) {
                    var i = cnt - realI;
                    var slide = self.slides[i];
                    if (visibleFound) {
                        if (!slide.visibleFull) {
                            console.log('an', slide.relOffset.left + self.scroller_width - slide.widthPlus);
                            self.animateScrollTo(slide.relOffset.left - self.scroller_width + slide.widthPlus);
                            return true;
                        }
                    } else {
                        if (partialMode) {
                            if (slide.visiblePart) {
                                visibleFound = true;
                            }
                        } else {
                            if (slide.visibleFull) {
                                visibleFound = true;
                            }
                        }
                    }
                }

                self.moveToPrev(true);
            }
        }
        self.moveToNext=function(partialMode) {
            var visibleFound=false;
            if(self.opts.center) {
                var notVisSlides=[];
                for (var i in self.slides) {
                    var slide = self.slides[i];
                    if (visibleFound) {
                        if (!slide.visibleFull) {
                            notVisSlides.push(slide);

                        }
                    } else {
                        if (partialMode) {
                            if (slide.visiblePart) {
                                visibleFound = true;
                            }
                        } else {
                            if (slide.visibleFull) {
                                visibleFound = true;
                            }
                        }
                    }
                }
                if(notVisSlides.length) {
                    var sumLen=0;
                    var centerMe=[];
                    for(var i in notVisSlides) {
                        if(sumLen+notVisSlides[i].widthPlus<=self.opts.scroller.width()) {
                            sumLen+=notVisSlides[i].widthPlus;
                            centerMe.push(notVisSlides[i]);
                        }
                    }
                    if(centerMe.length) {
                        var left=centerMe[0].relOffset.left-(self.opts.scroller.width()-sumLen)/2;
                        self.animateScrollTo(left);
                        return true;
                    }
                }
                self.moveToNext(true);
            } else {
                for (var i in self.slides) {
                    var slide = self.slides[i];
                    if (visibleFound) {
                        if (!slide.visibleFull) {
                            self.animateScrollTo(slide.relOffset.left);
                            return true;
                        }
                    } else {
                        if (partialMode) {
                            if (slide.visiblePart) {
                                visibleFound = true;
                            }
                        } else {
                            if (slide.visibleFull) {
                                visibleFound = true;
                            }
                        }
                    }
                }

                self.moveToNext(true);
            }
        };
        self.bindScroll=function() {
            self.opts.scroller.on("scroll",function(){
                var me=$(this);
                var maxScroll=me[0].scrollWidth-me.width();

                var leftSlideEdge=self.slides[0].relOffset.left;
                var lastSlide=self.slides[self.slides.length - 1];
                var rightSlideEdge=me[0].scrollWidth - lastSlide.relOffset.left-lastSlide.widthPlus;

                if(me.scrollLeft() === 0) {
                    self.setEdge("left",0);
                }

                if(me.scrollLeft() === maxScroll) {
                    self.setEdge("right",0);
                }

                if(me.scrollLeft()-leftSlideEdge<=self.opts.edges_width) {
                    self.setEdge("left",me.scrollLeft()-leftSlideEdge);
                } else {
                    self.setEdge("left", self.opts.edges_width);
                }

                var rightEdge=maxScroll - me.scrollLeft();
                rightEdge-=rightSlideEdge;

                if(rightEdge<=self.opts.edges_width) {
                    self.setEdge("right", rightEdge);
                } else {
                    self.setEdge("right", self.opts.edges_width);
                }

                self.markVisible();
                self.markPage();

            })
        };
        self.markPage=function() {
            var scroller=self.opts.scroller;
            var scrollLeft=scroller.scrollLeft();
            var curScroll=scrollLeft+scroller.width()/2;
            var newPage=self.page;
            for(var i in self.pagesMarks) {
                i=parseInt(i);
                if(self.pagesMarks[i].start-2<=curScroll && self.pagesMarks[i].end+2>curScroll) {
                    newPage=i;
                }
            }
            // Доскроллили до конца контента — активна последняя страница
            // (её start может лежать дальше реально достижимого скролла)
            if(self.pagesMarks.length && scrollLeft>=(self.contentMaxScroll-2)) {
                newPage=self.pagesMarks.length-1;
            }
            if(self.page!==newPage) {
                self.page=newPage;
                self.callCalback("pageChange", newPage);
            }
        };
        self.callCalback=function()
        {
            var args = [].slice.call(arguments);
            var funcName=args.shift();
            if(typeof self.opts.callbacks[funcName] === 'function') {
                self.opts.callbacks[funcName].apply(this, args);
            }
        }
        self.markVisible=function() {
            var from=self.opts.scroller.scrollLeft();
            var to=from+self.scroller_width;

            for(var i in self.slides) {
                var slide=self.slides[i];

                var rightOffset=(slide.widthPlus+slide.relOffset.left);

                if(slide.relOffset.left>=from && rightOffset<=to) {
                    slide.ob.addClass("slink-visible-full");
                    slide.visibleFull=true;
                    slide.hidden=false;
                    slide.visiblePart=false;
                    slide.ob.removeClass("slink-visible-part");
                    slide.ob.removeClass("slink-hidden");
                } else {
                    slide.visibleFull=false;
                    slide.ob.removeClass("slink-visible-full");
                    if(
                        (rightOffset<to && rightOffset>from)
                        ||
                        (slide.relOffset.left>from && slide.relOffset.left<to)
                    ) {
                        slide.hidden=false;
                        slide.visiblePart=true;
                        slide.ob.removeClass("slink-hidden");
                        slide.ob.addClass("slink-visible-part");
                    } else {
                        slide.visiblePart=false;
                        slide.hidden=true;
                        slide.ob.removeClass("slink-visible-part");
                        slide.ob.addClass("slink-hidden");
                    }
                }
            }

        };
        self.updateStretchEdges=function() {
            var mode=self.opts.ob.attr("data-stretch-edges")||"none";
            var viewport=self.opts.ob.children(".slink-viewport")[0];
            var sliderEl=self.opts.ob[0];
            if(!viewport || !sliderEl) {
                return;
            }
            viewport.style.marginLeft="";
            viewport.style.marginRight="";
            if(mode!=="left" && mode!=="right" && mode!=="both") {
                return;
            }
            var rect=sliderEl.getBoundingClientRect();
            var cs=window.getComputedStyle(sliderEl);
            var padLeft=parseFloat(cs.paddingLeft)||0;
            var padRight=parseFloat(cs.paddingRight)||0;
            var contentLeft=rect.left + padLeft;
            var contentRight=rect.right - padRight;
            var clientWidth=document.documentElement.clientWidth;

            if(mode==="left" || mode==="both") {
                var extraLeft=Math.ceil(Math.max(0, contentLeft) * 100) / 100;
                if(extraLeft>0) {
                    viewport.style.marginLeft=(-extraLeft) + "px";
                }
            }
            if(mode==="right" || mode==="both") {
                var extraRight=Math.floor(Math.max(0, clientWidth - contentRight) * 100) / 100;
                if(extraRight>0) {
                    viewport.style.marginRight=(-extraRight) + "px";
                }
            }
        };
        self.updateScrollbarOffset=function() {
            var el=self.opts.scroller[0];
            if(!el) {
                return;
            }
            if(el.scrollWidth<=el.clientWidth) {
                el.style.marginBottom="";
                return;
            }
            var style=window.getComputedStyle(el);
            var borderY=(parseFloat(style.borderTopWidth)||0)+(parseFloat(style.borderBottomWidth)||0);
            var scrollbarHeight=Math.max(0, Math.round(el.offsetHeight - el.clientHeight - borderY));
            el.style.marginBottom=scrollbarHeight > 0 ? (-scrollbarHeight + "px") : "";
        };
        self.prepareSlides=function() {
            //
            self.updateStretchEdges();
            self.updateScrollbarOffset();
            var index=0;
            self.scroller_width=self.opts.scroller.width();
            var wrapOffset=self.opts.scroller.offset();
            self.slides=[];
            var sl=self.opts.scroller.scrollLeft();
            self.opts.ob.find(".slink-slides-wrap > .cell:not(.slink-system-slide)").each(function () {
                var slide = $(this);
                var width = slide.width();
                var widthPlus = parseInt(slide.css("padding-left"))
                    + parseInt(slide.css("padding-right"))
                    + width;

                var offset=slide.offset();


                var tmp = {
                    ob: slide,
                    width: width,
                    widthPlus: widthPlus,
                    index: index,
                    marginLeft: parseInt(slide.css("margin-left")),
                    marginRight: parseInt(slide.css("margin-right")),
                    offset: offset,
                    relOffset:{
                        left:offset.left-wrapOffset.left+sl,
                        top:offset.top-wrapOffset.top+sl
                    }
                };

                self.slides.push(tmp);
                index++;
            });

            // Позиция скролла, при которой последний слайд прижат к правому краю
            // (без правого системного отступа .firstMargin/.lastMargin)
            var lastSlide=self.slides[self.slides.length-1];
            self.contentMaxScroll=lastSlide
                ? Math.max(0, lastSlide.relOffset.left+lastSlide.widthPlus+lastSlide.marginRight-self.scroller_width)
                : 0;

            self.preparePages();

            // console.log('slides here',self.slides);
        };
        self.moveNext=function(pageNum) {
            var width=self.opts.scroller.width();
        };
        self.preparePages=function() {
            var width = self.opts.scroller.width();
            var page = 0;
            var pagesMarks=[];
            for (var i in self.slides) {
                var slide = self.slides[i];
                var pos = slide.relOffset.left;

                if(!pagesMarks[page]) {
                    pagesMarks.push({ start: pos });
                }

                // Слайд не помещается целиком в текущую страницу — начинаем с него новую
                if(typeof pagesMarks[page].end !== "undefined"
                    && pos-pagesMarks[page].start+slide.widthPlus>width) {
                    page++;
                    pagesMarks.push({ start: pos });
                }

                pagesMarks[page].end=pos+slide.widthPlus;
            }
            self.pagesMarks=pagesMarks;

            // Метки пересчитаны — сбрасываем кэш страницы, чтобы markPage
            // заново определил активную и вызвал pageChange
            self.page=-1;

            self.callCalback("pagesMarksChange", self.pagesMarks);
        };
        self.moveToSlide=function(slideNum, disableAnimation) {
            var needSlide=self.slides[slideNum];
            if(needSlide) {
                if(self.opts.center) {
                    var pos=needSlide.relOffset.left-(self.opts.scroller.width()-needSlide.width)/2;
                    self.animateScrollTo(pos, disableAnimation);
                } else {
                    var pos = needSlide.relOffset.left;
                    self.animateScrollTo(pos, disableAnimation);
                }
            }
        };
        self.moveToPage=function(pageNum, disableAnimation) {
            self.opts.scroller.stop();
            if(pageNum<0) {
                pageNum=0;
            }
            if(this.pagesMarks[pageNum]) {
                // Последняя страница считается без правого отступа:
                // не скроллим дальше, чем правый край последнего слайда
                var pos=Math.min(this.pagesMarks[pageNum].start, self.contentMaxScroll||0);
                self.animateScrollTo(pos, disableAnimation);
            }
            return true;
        };
        self.isSlideVisible=function(scrollLeft,slide) {
            var width=self.opts.scroller.width();

        };
        self.animateScrollTo=function(num,disableAnimation) {
            //animateScrollTo
            if(disableAnimation) {
                self.opts.scroller.scrollLeft(num);
            } else {
                self.opts.scroller.animate({
                    scrollLeft: num
                }, 300);
            }
        };
        self.grabRelease=function() {
            self.opts.ob.off("mousemove");
            self.opts.ob.off("mouseup");
            self.opts.scroller.removeClass("grabbing");
        };
        self.bindMouseGrabber=function() {
            self.opts.ob.find("a, .clickDisabler").on("click",function (e) {
                if(self.prevent_anchors) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });
            self.opts.ob.on("mousedown",function(e){
                if($(e.target).closest(".slink-btn-left, .slink-btn-right, .pag-button").length) {
                    return;
                }

                self.opts.scroller.addClass("grabbing");

                self.mouse.start={
                    x:e.clientX,
                    y:e.clientY,
                    scroll: self.opts.scroller.scrollLeft(),
                };

                self.opts.ob.on("mouseup",function(){
                    setTimeout(function(){
                        self.prevent_anchors=false;
                    },100);
                    self.grabRelease();
                });
                self.opts.ob.on("mouseleave",function(){
                    self.grabRelease();
                });
                self.opts.ob.on("mousemove",function(e){
                    self.mouse.move={
                        x:e.clientX,
                        y:e.clientY
                    };

                    self.moveScrollerWithMouse();
                });
            });
        };
        self.moveScrollerWithMouse=function() {
            var diff=(self.mouse.move.x - self.mouse.start.x)*-1;
            if(Math.abs(diff)>5) {
                self.prevent_anchors=true;
            } else {
                self.prevent_anchors=false;
            }
            self.opts.scroller.scrollLeft(self.mouse.start.scroll + diff);
        };
        self.init=function() {
            self.bindScroll();
            self.bindButtons();
            self.prepareSlides();
            self.bindMouseGrabber();
            self.opts.scroller.trigger("scroll");
            $(window).on("resize",function () {
                if($(window).width()!=self._lastWidthTrigger) {
                    self._lastWidthTrigger = $(window).width();
                    self.updateStretchEdges();
                    console.log("PAGE RESIZE!!");
                    clearTimeout(self._moveToPageTa);
                    self._moveToPageTa = setTimeout(function () {
                        self.prepareSlides();
                        self.opts.scroller.trigger("scroll");
                    }, 200);
                }
            });
        };

        self.init();
    }


    var scroller=new sliderScroller({
        ob: $(cur),  //,
        center: props.pages_move_to_center || false,
        callbacks:{
            pagesMarksChange:function (marks) {
                ec.actions.fireAction("slink_pages_marks_change", props.code, marks);
                if(props.enable_pages) {
                    var container=$(cur).find("[data-scroll-paginate]");
                    container.html("");
                    for(var i in marks) {
                        // Активную точку выставит pageChange после markPage
                        var button=$('<button data-pag-button data-page="'+i+'" class="pag-button"></button>');
                        container.append(button);
                    }
                    container.find("[data-page]").on("click", function () {
                        scroller.moveToPage(parseInt($(this).data().page));
                    });
                }
            },
            pageChange:function (newPage) {
                if(props.enable_pages) {
                    var container=$(cur).find("[data-scroll-paginate]");
                    container.find(".active").removeClass("active");
                    container.find("[data-page="+newPage+"]").addClass("active");
                }
                ec.actions.fireAction("slink_new_page", props.code, newPage);
                // cur.fireAction("slink_new_page",function (code,page) {
                // console.log("NEW PAGE", newPage);
            }
        }
        // scroller: $(cur).find(".scrollerHere")
    });



    window.slink=scroller;

    // Если задан margin_width_form_left_offset (id блока-ориентира),
    // ширина .firstMargin = левый оффсет этого блока относительно скроллера
    if(props.margin_width_form_left_offset) {
        var updateFirstMargin=function () {
            var refBlock=$("#"+props.margin_width_form_left_offset);
            if(!refBlock.length) {
                return;
            }
            var left=refBlock.offset().left-$(cur).find(".slink-scroll").offset().left;
            left=Math.max(0,left);
            $(cur).find(".firstMarginDynamic").each(function () {
                this.style.width="calc("+left+"px + 1rem / 4)";
                this.style.setProperty("min-width","calc("+left+"px + 1rem / 4)","important");
            });
            scroller.prepareSlides();
            scroller.opts.scroller.trigger("scroll");
        };

        updateFirstMargin();

        var firstMarginResizeTa=null;
        $(window).on("resize",function () {
            clearTimeout(firstMarginResizeTa);
            firstMarginResizeTa=setTimeout(updateFirstMargin,200);
        });
    }

    cur.listenAction("slink_move_next", function (code) {
        if (code == props.code) {
            scroller.moveLeft()
        }
    });
    cur.listenAction("slink_move_prev", function (code) {
        if (code == props.code) {
            scroller.moveRight();
        }
    });

    cur.listenAction("slink_move_to_page",function (code,page) {
        if(code==props.code) {
            scroller.moveToPage(parseInt(page)+1);
        }
    });
    $(cur).on("dragstart", "a, img", function(e){
        e.preventDefault();
    });

    const resizeChronoLine=function(){
        $(cur).find(".chronoLine").width($(cur).find(".slink-scroll")[0].scrollWidth);
    };

    if(props.chrono_line) {
        resizeChronoLine();
        $(window).on("resize",function(){
            resizeChronoLine();
        });
        cur.listenAction("popup_opened", function(ret){
            resizeChronoLine();
        })
    }

    cur.listenAction("popup_opened", function(ret){
        if(!ret) {
            scroller.init();
        }
    })

/*
    setTimeout(()=>{
        scroller.init();
    },100);
*/


}(EvaComponent, CurComponentObject, CurComponentProps));