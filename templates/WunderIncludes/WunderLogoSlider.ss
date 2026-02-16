<% require css('noiratelier/edificeprime:javascript/vendor/owl-carousel/dist/assets/owl.carousel.min.css') %>
<% require css('noiratelier/edificeprime:javascript/vendor/owl-carousel/dist/assets/owl.theme.default.min.css') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/owl-carousel/dist/owl.carousel.min.js') %>
<% require javascript('noiratelier/edificeprime:javascript/wunderlogoslider.js') %>

<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>

<div class="owl-carousel logo-slider owl-theme">
	<% loop $WunderLogoSliderItems.sort('SortOrder ASC') %>
		<div class="item">
			<% if $ExternalLink %>
				<a href="$ExternalLink" target="_blank">
					<img alt="$Img.Title" src="$Img.ScaleWidth(800).Link">
				</a>
			<% else %>
				<img alt="$Img.Title" src="$Img.ScaleWidth(800).Link">
			<% end_if %>
		</div>
	<% end_loop %>
</div>
