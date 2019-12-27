
(function($){
    var Fcroller = function(element, options){

        var _this = this;
        var id = '.fcroller-' + ($('.fcroller').length + 1);

        var style = $('<style>' +
            id + '::-webkit-scrollbar{' +
            'width: 0;' +
            '}' +
            '</style>');
        element.addClass('fcroller', id);
        $('head').append(style);

        var defaults = {
<<<<<<< HEAD
            duration: 150,
            easing: 'easeInOutQuart'
=======
            duration: 100,
            easing: 'linear',
            status: 'enabled'
>>>>>>> bf64a665b2e478330d896a734af390b1b785c690

        };

        var scrollbar = $('<div class="scrollbar"></div>');
        scrollbar.css({
            position: 'fixed',
            width: '10px',
            top: 0,
            rigth: 0,
            bottom: 0,
            background: 'black'
        });
        var thumb = $('<div class="thumb"></div>');
        thumb.css({
            position: 'absolute',
            width: '100%',
            top: 0,
            rigth: 0,
            height: '30px',
            background: 'white'
        });
        scrollbar.append(thumb);



        var currentTop = $(element).scrollTop();


        var dragging = false;

        thumb.mousedown(function(e){
            if(e.which === 1){
                dragging = true;
            }
        });

        $(document).mousemove(function() {
            if (dragging) {
                thumb.css('top', e.pageY + 'px');
                scroll(e.pageX / scrollbar.outerHeight(true))
            }
        }).mouseup(function(e){
            if(e.which === 1) {
                dragging = false;
            }
        });



        var actions = [];

        options = $.extend(defaults,options);


        //element.css({
        //    position: 'relative',
        //    width: '100%'
        //});
        //
        //element.parent().css({
        //    overflow: 'hidden'
        //});

        var animating;
        var scroll =  function(to){
            animating =true;
            var newTop = 0;
            if(to.substr(-1) == '%'){
                if(to.substr(0,2) == '-='){
                    to = 1 - to.substr(2, to.length -1);
                }else if(to.substr(0,2) == '+='){
                    to = 1 + to.substr(2, to.length -1);
                }
                newTop = to.substr(0, to.length) * scrollbar.outerHeight(true);
            }else {
                if(to.substr(0,2) == '-='){
                    to = $(element).scrollTop() - to.substr(2);
                }else if(to.substr(0,2) == '+='){
                    to = $(element).scrollTop() + 1*to.substr(2);
                }
                newTop = to;
            }
            var beforeDones = 0;
            var befores = [];
            var afters = [];
            var belongs = [];
            actions.forEach(function(action){
                if( action.where > currentTop && action.where <= newTop) {
                    if (action.when == 'before')
                        befores.push(action);
                    else if (action.when == 'after')
                        afters.push(action);
                    else if (action.when == 'belong')
                        belongs.push(action);
                }
            });

            //console.log(newTop);
            befores.forEach(function(action){
                action.do.apply(_this, action.by.concat([function(){
                    beforeDones ++;
                    if (beforeDones == befores.length) {
                        beforeDones =0;
                        element.stop().animate({
                            scrollTop: newTop,
                            easing: options.easing
                        }, options.duration, function () {
                            currentTop = newTop;
                            afters.forEach(function (action) {
                                action.do(action.by);
                            });
                            animating =false;
                        });
                    }
                }]));
                action.repeated ++;

            });

            if(befores.length == 0){
                element.stop().animate({
                    scrollTop: newTop,
                    easing: options.easing
                }, options.duration, function () {
                    currentTop = newTop;
                    afters.forEach(function (action) {
                        action.do(action.by);
                    });
                    animating =false;
                });
            }



        } ;

        this.enable = function(){
            options.status = 'enabled';
        };

        this.disable = function(){
            options.status = 'disabled';
        };


        $(document).ready(function() {
            element.keydown(function (e) {

                if(options.status == 'enabled') {
                    if (e.keyCode == 40)
                        scroll('+=150');
                    if (e.keyCode == 38)
                        scroll('-=150');
                    if ([37, 38, 39, 40].indexOf(e.keyCode) > -1) {
                        e.preventDefault();
                        return false;
                    }
                }else if(animating){
                    e.preventDefault();
                    return false;
                }
            }).bind('mousewheel', function(e){

                if(options.status == 'enabled') {

                    if (e.originalEvent.wheelDelta / 120 > 0) {
                        scroll('-=' + e.originalEvent.wheelDeltaY);
                    }
                    else {
                        scroll('+=' + (-1 * e.originalEvent.wheelDeltaY));
                    }
                    //if (e.preventDefault)
                    //    e.preventDefault();
                    //e.returnValue = false;
                }else if(animating){
                    e.preventDefault();
                    return false;
                }
            }).swipe( {
                //Generic swipe handler for all directions
                swipe:function(event, direction, distance, duration, fingerCount, fingerData) {

                    if (options.status == 'enabled') {

                        if (direction == 'down') {
                            scroll('-=' + distance);
                        }
                        else if(direction == 'up'){
                            scroll('+=' +  distance);
                        }
                        //if (e.preventDefault)
                        //    e.preventDefault();
                        //e.returnValue = false;
                    } else if (animating) {
                        e.preventDefault();
                        return false;
                    }
                }
            });

        });

        this.addAction = function(action){
            actions.push(action);
        };
    };

    $.fn.fcroller = function(options){
        return this.each(function(){
            var element = $(this);
            var scroller = new Fcroller(element, options);
            element.data('scroller', scroller);
            return element;
        });
    };

})(jQuery);



















