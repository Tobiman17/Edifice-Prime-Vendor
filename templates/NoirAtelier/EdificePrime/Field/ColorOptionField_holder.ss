<div id="$HolderID" class="form-group field<% if $extraClass %> $extraClass<% end_if %>">
	<% if $Title %>
		<label for="$ID" id="title-$ID" class="form__field-label">$Title</label>
	<% end_if %>
	<div class="form__field-holder<% if not $Title %> form__field-holder--no-label<% end_if %>">
		<label class="form-color">
			$Field
		</label>
		<div class="clearfix"></div>
		<% if $RightTitle %><label class="right">$RightTitle</label><% end_if %>
		<% if $Message %><span class="message $MessageType">$Message</span><% end_if %>
		<% if $Description %><span class="description">$Description</span><% end_if %>
	</div>
</div>
