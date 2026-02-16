<ul $AttributesHTML>
	<% loop $Options %>
		<li class="$Class">
			<input id="$ID" class="radio radio_color_field" name="$Name" type="radio" value="$Value"<% if $isChecked %> checked<% end_if %><% if $isDisabled %> disabled<% end_if %> <% if $Up.Required %>required<% end_if %> />
			<label for="$ID" class="radio_color">
				$Title <% if not $Title %>Standard<% end_if %>
				<div class="color-preview" style="<% if $Value %>background-color:#$Value;<% else %>background: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAIAAAAC64paAAAAK0lEQVQ4y2P8//8/A25w7949PLJMDBSAUc0jQzML/jSkpKQ0GmCjminRDADJNQjBr5nbigAAAABJRU5ErkJggg==') repeat top left<% end_if %>">
				</div>
			</label>
		</li>
	<% end_loop %>
</ul>
