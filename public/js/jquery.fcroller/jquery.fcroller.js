(function($){
    var Fcroller = function(element, options){

        var defaults = {
            duration: 100,
            easing: 'swing'

        };

        var actions = [];

        options = $.extend(defaults,options);
        var currentTop = element.offset().top;


        element.css({
            position: 'relative',
            width: '100%'
        });

        element.parent().css({
            overflow: 'hidden'
        });

        var scroll =  function(delta){

            var newTop = currentTop - delta ;
            var beforeDones = 0;
            var befores = [];
            var afters = [];
            var belongs = [];
            actions.forEach(function(action){
               if( -action.where < currentTop && -action.where >= newTop) {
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
                action.by.push(
                    function(){
                       beforeDones ++;
                       if (beforeDones == befores.length) {
                           beforeDones =0;
                           element.finish().animate({
                               top: newTop + 'px',
                               easing: 'easeInOutQuart'
                           }, 500, function () {
                               afters.forEach(function (action) {
                                   action.do(action.by);
                               });
                           });
                       }
                   }
                );
                action.do.apply(null, action.by);

            });

            if(befores.length == 0){
                element.finish().animate({
                    top: newTop + 'px',
                    easing: 'easeInOutQuart'
                }, 500, function () {
                    afters.forEach(function (action) {
                        action.do(action.by);
                    });
                });
            }


            currentTop = newTop;
        } ;

        $(document).ready(function() {
            element.keydown(function (e) {
                if (e.keyCode == 40)
                    scroll(100);
                if (e.keyCode == 38)
                    scroll(-100);
            });
            element.swipe({
                swipe:function(event, direction, distance, duration, fingerCount, fingerData) {
                    console.log(distance);
                    switch (direction){
                        case 'up':
                            scroll(distance);
                            break;

                        case 'down':
                            scroll(-distance);

                            break;
                    }
                },
                //swipeStatus:function(event, phase, direction, distance) {
                //
                //},
                    //Default is 75px, set to 0 for demo so any distance triggers swipe
                threshold: 0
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



















