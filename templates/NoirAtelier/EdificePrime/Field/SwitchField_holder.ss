<div id="$HolderID" class="form-group field<% if $extraClass %> $extraClass<% end_if %>">
	<% if $Title %>
		<label for="$ID" id="title-$ID" class="form__field-label">$Title</label>
	<% end_if %>
	<div class="form__field-holder<% if not $Title %> form__field-holder--no-label<% end_if %>">
		<label class="form-check-label form-switch">
			$Field
			<% if $RightTitle %>
				<span class="form-switch-right-label">$RightTitle</span>
			<% end_if %>
		</label>
		<% if $Message %><p class="alert $MessageType" role="alert" id="message-$ID">$Message</p><% end_if %>
		<% if $Description %>
			<p class="form__field-description form-text" id="describes-$ID">$Description</p><% end_if %>
	</div>
</div>
