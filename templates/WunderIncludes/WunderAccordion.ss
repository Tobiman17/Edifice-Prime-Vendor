<% require css('noiratelier/edificeprime:javascript/vendor/fancybox/jquery.fancybox.min.css') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/fancybox/jquery.fancybox.min.js') %>

<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>

<div class="row">
	<div class="col-12">
		<div class="accordion" id="accordion_{$ID}">
			<% loop $WunderAccordionItems.sort('SortOrder ASC') %>
				<div class="card">
					<div class="card-header" id="heading{$Holder.ID}_{$ID}">
						<h2 class="mb-0">
							<button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse{$Holder.ID}_{$ID}" aria-expanded="<% if $Open %>true<% else %>false<% end_if %>" aria-controls="collapse{$Holder.ID}_{$ID}">
								$Title
							</button>
						</h2>
					</div>

					<div id="collapse{$Holder.ID}_{$ID}" class="collapse <% if $Open %>show<% end_if %>" aria-labelledby="heading{$Holder.ID}_{$ID}" data-parent="#accordion_{$Holder.ID}">
						<div class="card-body">
							<div class="row">
								<% if $Img %>
									<div class="col-md-8">
										<div class="typography">
											$Description
										</div>
									</div>
									<div class="col-md-4">
										<a href="$Img.ScaleWidth(2000).Link" class="portfolio-image-wrap" data-fancybox="image">
											<img src="$Img.Fit(800,500).URL" class="img-fluid" alt="$Img.Title">
										</a>
									</div>
								<% else %>
									<div class="col-12">
										<div class="typography">
											$Description
										</div>
									</div>
								<% end_if %>
							</div>
						</div>
					</div>
				</div>
			<% end_loop %>
		</div>
	</div>
</div>
