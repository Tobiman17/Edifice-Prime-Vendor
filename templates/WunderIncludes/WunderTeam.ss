<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>
<div class="row">
	<% loop $WunderTeamItems %>
		<div class="col-xl-<% if $TotalItems = 2 %>6<% else_if $TotalItems = 3 %>4<% else_if $TotalItems = 4 %>3<% else %>4<% end_if %> col-lg-6 mb-4">
			<div class="card h-100 text-center">
				<% if $Img %>
					<img alt="$Title" class="card-img-top img-fluid" src="$Img.ScaleWidth(800).Link">
				<% else %>
					<img alt="$Title" class="card-img-top img-fluid" src="$ThemeDir/img/profile-placeholder.jpg">
				<% end_if %>
				<div class="card-body">
					<h4 class="card-title">$Title</h4>
					<h6 class="card-subtitle mb-2 text-muted">$Position</h6>
				</div>
				<div class="card-footer">
					<% if $Email %>
						<div>
							<a href="mailto:{$Email}">$Email</a>
						</div>
					<% end_if %>
					<% if $Tel %>
						<div>
							<a href="tel:{$Tel}">$Tel</a>
						</div>
					<% end_if %>
				</div>
			</div>
		</div>
	<% end_loop %>
</div>

