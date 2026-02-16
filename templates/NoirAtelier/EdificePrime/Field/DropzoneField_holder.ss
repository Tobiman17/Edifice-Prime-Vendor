<div id="$HolderID" class="mb-4 field dropzonefield col-12 <% if $HalfWidth %>col-lg-6<% end_if %>">
	<% if $Title %><label class="left" for="$ID">$Title</label><% end_if %>
	$Field
	<% if $RightTitle %><label class="right" for="$ID">$RightTitle</label><% end_if %>
	<% if $Message %><span class="message $MessageType">$Message</span><% end_if %>
	<% if $Description %><span class="description">$Description</span><% end_if %>
</div>