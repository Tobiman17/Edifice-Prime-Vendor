<ul $AttributesHTML>
	<% loop $Options %>
		<li class="$Class">
			<input id="$ID" class="radio radio_color_field" name="$Name" type="radio" value="$Value"<% if $isChecked %> checked<% end_if %><% if $isDisabled %> disabled<% end_if %> <% if $Up.Required %>required<% end_if %> />
			<label for="$ID" class="radio_color">
				$Title
				<div class="text-preview">
					<span class="text" style="$Option.Style">Aa</span>
					<span class="tag">$Option.Tag</span>
				</div>
			</label>
		</li>
	<% end_loop %>
</ul>
