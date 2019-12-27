/*

first approach by fcroller
$(document).ready(function($){
    scroller = $('body').fcroller().data('scroller').addAction({
        when : 'before',
        repeat: 1,
        where: 1,
        do: function(finish){
            cutTheRope(finish);
            this.disable();
        },
        by: []

    });


});

*/

/*

scound approach
*/
$(document).ready(function($) {
    $('body').scrollTop(0);

    var scrollHandle = function() {
        if ($(document).scrollTop() > 120) {
            cutTheRope();
            $(document).unbind('scroll', scrollHandle);
        }
    };
    $(document).scroll(scrollHandle);

});
