"use strict";

jQuery(document).ready(function($) {
	// $(".owl-carousel").on('initialized.owl.carousel', function(event) {
	// 	portfolioH();
	// })
	$(".owl-carousel").owlCarousel({
		center: true,
		dots: true,
		nav: true,
    items: 1,
    loop: true,
    // navSpeed: 400,
		// stagePadding: 45,
		// responsiveClass:true
	});

	// $(".owl-carousel").on('resized.owl.carousel', function(event) {
	// 	portfolioH();
	// })
});

// function portfolioH () {
// 	var figure = jQuery('.owl-item a figure'),
// 			figureH = figure.width()*59.89/100;
// 	jQuery(figure).height(figureH);
// }
