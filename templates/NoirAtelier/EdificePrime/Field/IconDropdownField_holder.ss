<div id="$HolderID" class="form-group field<% if $extraClass %> $extraClass<% end_if %>">
	<% if $Title %>
		<label for="$ID" id="title-$ID" class="form__field-label">$Title</label>
	<% end_if %>
	<div class="form__field-holder<% if not $Title %> form__field-holder--no-label<% end_if %>">
		$Field
		<% if $Message %><p class="alert $AlertType" role="alert" id="message-$ID">$Message</p><% end_if %>
		<% if $Description %>
			<p class="form__field-description form-text" id="describes-$ID">$Description</p><% end_if %>
	</div>
	<p class="form__field-extra-label icondropdown-preview" id="extra-label-$ID">
		<i class="$Value"></i>
	</p>
</div>
<% require css('noiratelier/edificeprime:css/fontawesome/css/all.min.css') %>
<% require javascript('noiratelier/edificeprime:javascript/iconDropdownField.js') %>
