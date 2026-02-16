<div id="$HolderID" class="form__fieldgroup-item field field--small<% if $extraClass %> $extraClass<% end_if %>">
	<% if $Title %>
		<label for="$ID" id="title-$ID" class="form__fieldgroup-label">$Title</label>
	<% end_if %>
	<label class="form-check-label form-switch">
		$Field
	</label>
</div>
