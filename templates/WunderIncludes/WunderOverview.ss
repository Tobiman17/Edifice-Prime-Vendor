<div class="row">
	<div class="col-12">$TitleHTML</div>
</div>

<div class="row">
	<% loop $TeaserItems %>
		<div class="col-xl-<% if $TotalItems = 2 %>6<% else_if $TotalItems = 3 %>4<% else_if $TotalItems = 4 %>3<% else %>4<% end_if %> col-lg-6 mb-4">
			<div class="card h-100 text-{$Up.Alignment}">
				<% if $LinkAttributesHTML %>
				<a $LinkAttributesHTML>
				<% end_if %>
				<% if $Image %>
					<img alt="$Image.Title" class="img-fluid card-img-top" src="$Image.ScaleWidth(1200).URL">
				<% end_if %>
				<% if $LinkAttributesHTML %>
				</a>
				<% end_if %>
				<div class="card-body">
					<h2 class="card-title">
						<a $LinkAttributesHTML>$Title</a>
					</h2>
					<div class="card-text">
						$Description
					</div>
				</div>
				<% if $LinkAttributesHTML %>
					<div class="card-footer">
						<a $LinkAttributesHTML class="btn btn-secondary"><%t WunderOverview.ReadMore 'Mehr erfahren' %></a>
					</div>
				<% end_if %>
			</div>
		</div>
	<% end_loop %>
</div>


