$(function () {
	$('.owl-carousel.logo-slider').owlCarousel({
		loop: false,
		margin: 50,
		nav: false,
		responsive: {
			0: {
				items: 1
			},
			600: {
				items: 2
			},
			1000: {
				items: 5
			}
		}
	});
});