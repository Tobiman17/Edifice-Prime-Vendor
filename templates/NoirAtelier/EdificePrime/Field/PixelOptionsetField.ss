<div $AttributesHTML>
	<% loop $Options %>
		<div class="category">
			<h5>$Title</h5>
			<% loop $Values %>
				<div class="radio form-check $Class">
					<input class="form-check-input" id="$ID" name="$Name" type="radio" value="$Value"<% if $isChecked %> checked<% end_if %><% if $isDisabled %> disabled<% end_if %> <% if $Up.Required %>required<% end_if %>>
					<label class="form-check-label" for="$ID">
						<img class="icon" src="$IconURL" alt="$Title">
						<span class="text">
							<span class="title">$Title</span>
							<span class="description">$Description</span>
						</span>
					</label>
				</div>
			<% end_loop %>
		</div>
	<% end_loop %>
</div>
