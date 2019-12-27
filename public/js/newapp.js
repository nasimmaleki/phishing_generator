$.extend($.easing, {
			fluorescentLamp: function (x, t, b, c, d) {
				x*=1.5;
				switch (true){
					case x < 0.1 :
						return b;
						break;
					case x < 0.2 :
						return c;
						break;
					case x < 0.3 :
						return b;
						break;
					case x < 0.4 :
						return c;
						break;
					case x < 0.5 :
						return b;
						break;
					case x < 1 :
						return c;
						break;
					case x < 1.45 :
						return b;
						break;
					default :
						return c;
						break
				}
			}
		}
);

$(document).ready(function () {

	var minh = $(window).height() / 2;
	var curPage = -1;

	//initialize
	$('.page.mh').css('min-height', $(window).height());
	animatePageMenu(5);
	$(document).scroll(0);

	
	var allPanels = $('.accordion > dd').hide();
	var allItems = $('.accordion > dd, .accordion > dt');
    
	$('.accordion > dt > .teaser').click(function() {
		allPanels.slideUp();
		allItems.removeClass('active');
		$(this).parent().addClass('active');
		$(this).parent().next().addClass('active').slideDown();;
		return false;
	});



	//flider
	$('#ipad-slider').flider({
		duration: 400,
		autoPlay: false,
		pager: true,
	});

	$('#iphone-slider').flider({
		duration: 400,
		autoPlay: false,
		pager: true
	});

	$('#team-slider').flider({
		autoPlay: false,
		pager: true,
		pagerPosition: 'top',
		effect: 'fade',
		before: {
			do: function(slide, currentSlide, nextSlide){
				var deltaLeft = nextSlide.data('pointer').position().left - this.pager.find('.float-line').position().left;
				var deltaRight = - nextSlide.data('pointer').width() + this.pager.find('.float-line').width() - deltaLeft;
				if(deltaLeft > 0)
					this.pager.find('.float-line').animate({
						right : '-=' +  Math.abs(deltaRight)
					}).animate({
						left: '+=' +  Math.abs(deltaLeft)
					});
				else
					this.pager.find('.float-line').animate({
						left: '-=' + Math.abs(deltaLeft)
					}).animate({
						right : '+=' +  Math.abs(deltaRight)
					});
				slide.apply();
			}
		}
	}).find('.flider-pager').append($('<i class="float-line"></i>'));

	$('#core-team-slider, #mentors-slider, #advisers-slider, #partners-slider').flider({
		autoPlay: true,
		pager: true,
		controls: true,
		controlsPosition: 'bottom',
		pagerPosition: 'bottom',
		itemsPerSlide: 4,
		delay: 5000,
		before: {
			do: function(slide, currentSlide, nextSlide){
				var deltaLeft = nextSlide.data('pointer').position().left - this.pager.find('.float-line').position().left;
				var deltaRight = - nextSlide.data('pointer').width() + this.pager.find('.float-line').width() - deltaLeft;
				if(deltaLeft > 0)
					this.pager.find('.float-line').animate({
						right : '-=' +  Math.abs(deltaRight)
					}).animate({
						left: '+=' +  Math.abs(deltaLeft)
					});
				else
					this.pager.find('.float-line').animate({
						left: '-=' + Math.abs(deltaLeft)
					}).animate({
						right : '+=' +  Math.abs(deltaRight)
					});
				slide.apply();
			}
		}
	}).find('.flider-pager').append($('<i class="float-line"></i>'));

	$('#lamp-on-slider > .inner').flider({
		effect: 'simple',
		delay: 5000,
		autoPlay: true,
		before: {
			do: function(slide,currentSlide,nextSlide) {
				var items = currentSlide.find('.visible');
				var animated = 0;
				items.animate({
					height: 0
				}, {
					duration: 200,
					easing: 'linear',
					complete: function () {
						animated++;
						if(items.length == animated)
							slide.apply()
					}
				});
				nextSlide.find('.visible').css('height', '0');
			}
		},
		after: {
			do: function(finish,currentSlide){
				var items = currentSlide.find('.visible');
				var animated = 0;
				items.animate({
					height: '100%'
				}, {
					duration: 1000,
					easing: 'fluorescentLamp',
					complete: function(){
						animated++;
						if(items.length == animated)
							finish.apply()
					}
				});
			}

		}

	});
	//end flider


	$('#pages-menu .title').click(function(){
		var id = $(this).attr('href');
		$("html, body").animate({ scrollTop: $(id).offset().top }, {duration:1200,  easing: "easeInOutQuad"});
		return false;
	});



	$(document).scroll(function() {
		$("#join.page .item").each(function(index, item){
			if($(item).offset().top  <  ($(document).scrollTop() + $(window).height()/2 + $(item).height() ))
				$(item).addClass( "show" );
		});

		animatePageMenu(1200);		
	});


	function animatePageMenu (dur) {
		$(".page-menu").each(function(index, item){
			var itemBottom = $(item).offset().top + $(item).height();
			var pageMiddle = minh + $(document).scrollTop();
			var itemTop = $(item).offset().top;

			if(itemTop < pageMiddle && itemBottom > pageMiddle && curPage != index){
				
				var line = $('#pages-menu li .vertical-line')[index];
				var newtop = $(line).offset().top - $(document).scrollTop() - 2;
				var newbottom = $(window).height() - line.offsetTop -7;
				if(curPage < index)
					$('#pages-menu .animate-line').stop().animate({bottom: newbottom}).animate({top: newtop}, {duration:dur, queue: false});
				else
					$('#pages-menu .animate-line').stop().animate({top: newtop}).animate({bottom: newbottom}, {duration:dur, queue: false});

				// if($('#pages-menu .animate-line').css('opacity') == 0) 
				// 	$('#pages-menu .animate-line').delay(1200).animate({opacity:1}, 1);

				curPage = index;
			}
		});
	}

	var isMobile = false; //initiate as false
	// device detection
	if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent)
			|| /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) isMobile = true;

	window.addEventListener("orientationchange", function() {
		$('.page.mh').css('min-height', $(window).height());
	}, false);



	$("#iphone.page .iphone-box .events .item").click(function(e){
		$("#iphone.page .iphone-box .events .item").removeClass( "active" );
		$(this).addClass( "active" );
	});

	//
	//$('#news.page .news').mCustomScrollbar();
	//$('#iphone.page .tasks').mCustomScrollbar();
	//$('#ipad.page .ipad-slider .slide').mCustomScrollbar();
	//

	// Key on off
	$('#lamp.page .key-container .key .on').click(function(){
		$('#lamp.page .key-container .key .on').hide();
		$('#lamp.page .key-container .key .off').show();
	});
	$('#lamp.page .key-container .key .off').click(function(){
		$('#lamp.page .key-container .key .on').show();
		$('#lamp.page .key-container .key .off').hide();
	});


	$(window).resize(function(){


		if(isMobile == false)
		// set pages minimum height
			$('.page.mh').css('min-height', $(window).height());


	});


});