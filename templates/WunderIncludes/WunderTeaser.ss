<% require css('noiratelier/edificeprime:css/fontawesome/css/all.min.css') %>
<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>
<div class="row">
	<% loop $WunderTeaserItems %>
		<div class="col-xl-<% if $TotalItems = 2 %>6<% else_if $TotalItems = 3 %>4<% else_if $TotalItems = 4 %>3<% else %>4<% end_if %> col-lg-6 mb-4">
			<div class="card h-100 text-{$Up.Alignment}">
				<% if $LinkAttributesHTML %>
				<a $LinkAttributesHTML>
				<% end_if %>
				<% if $Img && $Up.MediaType == 'image' %>
					<img alt="$Img.Title" class="img-fluid card-img-top" src="$ResizedImage.URL">
				<% else_if $IconClass && $Up.MediaType == 'icon' %>
					<i style="font-size: 100px" class="$IconClass"></i>
				<% end_if %>
				<% if $LinkAttributesHTML %>
				</a>
				<% end_if %>
				<div class="card-body">
					<h2 class="card-title mb-0">
						<a $LinkAttributesHTML>$Title</a>
					</h2>
					<h3 class="card-title">
						<a $LinkAttributesHTML>$TitleThin</a>
					</h3>
					<div class="card-text">
						$Description
					</div>
				</div>
				<% if $LinkAttributesHTML %>
					<div class="card-footer">
						<a $LinkAttributesHTML class="btn btn-secondary"><%t WunderTeaser.ReadMore 'Mehr erfahren' %></a>
					</div>
				<% end_if %>
			</div>
		</div>
	<% end_loop %>
</div>




