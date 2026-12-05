

//smooth scroll that matches any href to an associated section id
$(function () {
    $('a[href*=\\#]:not([href=\\#])').click(function () {
		var target = $(this.hash);
		var headerHeight = $('header.HeaderMain').outerHeight();
        if (location.hostname == this.hostname) {
            if (target.length != 0) {
                $('html,body').animate({
                    scrollTop: target.offset().top - headerHeight
                }, 1000);
                return false;
            }
        }
    });
});


// Signin Popup

$('.HeaderSignin').click(function() {
    $('#SigninMain').show();
    $(".signInBox").show();
    $("#Username").focus();
	$('body').addClass('OverflowHide');
});

$('#SigninMain .CloseIcon').click(function() {
    $('#SigninMain').hide();
    $('.ForgotPasswordBox').hide();
    $('body').removeClass('OverflowHide');    
});


$('.BottomLine .registerlink').click(function() {
	$('#SigninMain').hide();
	$('body').removeClass('OverflowHide');
});

$('.forgotlink').click(function() {
	$(".signInBox").hide();
	$('.ForgotPasswordBox').show();
	$('body').addClass('OverflowHide');
});

$('.BottomLine .backSignIn').click(function() {
	$(".signInBox").show();
	$('.ForgotPasswordBox').hide();
});



if ($(window).width() < 767) {
    $('.OurJnr-List .swiper-wrapper').removeClass('transformNone');
} else {
    $('.OurJnr-List .swiper-wrapper').addClass('transformNone');
}


var btn = $('#backToTop');
btn.removeClass('show');

$(window).scroll(function() {
  if ($(window).scrollTop() > 500) {
    btn.addClass('show');
  } else {
    btn.removeClass('show');
  }
});

btn.on('click', function(e) {
  e.preventDefault();
  $('html, body').animate({scrollTop:0}, '300');
});