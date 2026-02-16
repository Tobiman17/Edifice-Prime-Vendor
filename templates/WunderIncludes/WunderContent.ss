<% require css('noiratelier/edificeprime:javascript/vendor/fancybox/jquery.fancybox.min.css') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/fancybox/jquery.fancybox.min.js') %>

<div class="row">
	<div class="$ContentCSSClasses">
		<div class="typography">
			$TitleHTML

			$Content

			<% if $ButtonEnabled %>
				<div class="<% if $ButtonPos == "Center" %>text-center<% else_if $ButtonPos == "Right" %>text-right<% end_if %>">
					<a href="$ButtonHref" title="$ButtonText" class="btn btn-secondary mb-4">$ButtonText</a>
				</div>
			<% end_if %>
		</div>
	</div>
	<% if $MediaType != "None" %>
		<div class="$MediaCSSClasses">
			<% if $MediaType = "Image" %>
				<% if $EnableZoom %>
				<a href="$Img.ScaleMaxWidth(2000).Link" class="portfolio-image-wrap" data-fancybox="image">
				<% end_if %>
				<img src="$Img.ScaleWidth(2000).URL" alt="$Img.Title" class="img-fluid center-block mx-auto d-block">
				<% if $EnableZoom %>
				</a>
				<% end_if %>
			<% else_if $MediaType = "Video" %>
				<div class="youtube-container">
					<video <% if $VideoAutoplay %>autoplay muted<% end_if %> <% if $VideoControls %>controls<% end_if %> <% if $VideoLoop %>loop<% end_if %> playsinline>
						<source src="$Video.URL" type="video/mp4">
						Your browser does not support the video tag.
					</video>
				</div>
			<% else_if $MediaType = "YouTube" %>
				<div class="youtube-container">
					<iframe src="$YouTubeEmbedLink" allowfullscreen="allowfullscreen"></iframe>
				</div>
			<% else %>
				<!-- No Valid Media Type !! THIS SHOULD NOT HAPPEN !! -->
			<% end_if %>
		</div>
	<% end_if %>
</div>
