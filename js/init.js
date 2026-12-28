jQuery(document).ready(function($) {
  // $('header nav > ul > li').hover(
  //   function() {
  //     $(this).addClass('hover');
  //   }, function() {
  //     $(this).removeClass('hover');
  //   }
  // );
  $("input[type=tel]").mask("+7 (799) 999-99-99");

  $('.mobMenu').on('click',function(){
    if ($('body').hasClass("mobmenu")) {
      $('body').removeClass('mobmenu');
    }else{
      $('body').addClass('mobmenu');
    }
	});
});
