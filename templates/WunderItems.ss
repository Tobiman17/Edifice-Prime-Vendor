<% loop $WunderItems.filter("HideElement", 0) %>
	<div id="$WunderItemSelector" class="$WunderClassName">
		<div class="$ContainerClass">
			$Me
		</div>
	</div>
<% end_loop %>
