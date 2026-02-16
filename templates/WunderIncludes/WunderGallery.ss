<% require css('noiratelier/edificeprime:javascript/vendor/fancybox/jquery.fancybox.min.css') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/fancybox/jquery.fancybox.min.js') %>

<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>

<div class="portfolio-grid-fit row">
	<% loop $WunderGalleryItems.sort('SortOrder ASC') %>
		<div class="col-lg-{$Holder.ColWidth}">
			<% if $Img %>
				<div class="portfolio-item">
					<div class="portfolio-box item-box">
						<a href="$Img.ScaleWidth(2000).Link" class="portfolio-image-wrap" data-fancybox="image" <% if $Holder.ShowTitleOption = "ShowBoth" || Holder.ShowTitleOption = "OnlyLightBox" %>data-caption="$Title"<% end_if %>>
							<img alt="$Img.Title" src="$ResizedImage.URL" class="item-container">
							<% if $Holder.ShowTitleOption = "ShowBoth" || $Holder.ShowTitleOption = "OnlyOnHover" %>
								<% if $Title %>
									<div class="item-mask">
										<div class="item-caption typography">
											<i class="fal fa-2x fa-plus-circle mb-3 text-white"></i>
											<h5 class="white">$Title</h5>
											<p class="white">$Description.LimitCharacters(80, '...')</p>
										</div>
									</div>
								<% end_if %>
							<% end_if %>
						</a>
					</div>
				</div>
			<% end_if %>
		</div>
	<% end_loop %>
</div>

