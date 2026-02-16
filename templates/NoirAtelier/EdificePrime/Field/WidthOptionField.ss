<ul $AttributesHTML>
	<% loop $Options %>
		<li class="$Class">
			<input id="$ID" class="radio radio_width_field" name="$Name" type="radio" value="$Value"<% if $isChecked %> checked<% end_if %><% if $isDisabled %> disabled<% end_if %> <% if $Up.Required %>required<% end_if %> />
			<label for="$ID" class="radio_width">
				$Title <% if not $Title %>Standard<% end_if %>
				<div class="width-icon" style="background-image: url($Background)">
				</div>
			</label>
		</li>
	<% end_loop %>
</ul>
