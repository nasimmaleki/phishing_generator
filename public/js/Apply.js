/**
 * Created by Niloufar on 12/5/2015.
 */
$(document).ready(function () {
    $('.form-control li').click(function(){
        $(this).toggleClass('active');
    });

    // click on mentors menu elements
    $('#mentors-menu li').click(function (e){
        $('#mentors-menu li').removeClass('active');
        $(this).addClass('active');
        var layoutId = e.target.id + '-layer';
        $('#mentors-form > div').each(function (i, o) {
            o = $(o);
            if (o.attr('id') != layoutId && o.css('display') != 'none')
                o.fadeOut();
            $('#' + layoutId).fadeIn();
        });
    });
    //

    $('.read-more-content').addClass('hide')
    $('.read-more-show, .read-more-hide').removeClass('hide')

    $('.read-more-show').on('click', function(e) {
        $(this).next('.read-more-content').removeClass('hide');
        $(this).addClass('hide');
        e.preventDefault();
    });

// Changes contributed by @diego-rzg
    $('.read-more-hide').on('click', function(e) {
        var p = $(this).parent('.read-more-content');
        p.addClass('hide');
        p.prev('.read-more-show').removeClass('hide'); // Hide only the preceding "Read More"
        e.preventDefault();
    });
    $('#startups-page').height($('#startups').height()+200);
    $('#startups-menu li').click(function(){
        $('#startups-menu li').removeClass('active');
        $(this).addClass('active');
    });
    $('body').click(function(e) {
        if (!($(e.target).parent("div").hasClass('startups-box')) && !($(e.target).parent("div").hasClass('startups'))) {
            $('#startups-box').css('display','none');
        }
    });
    $('.startup').click(function(){
        var startupTop = $('.startup:first-child').offset().top - 500 - $('#startups').height();
        $('#startups-box').css('top',startupTop);
        $('#startups-box').css('display','block');
    });
});