<% if $AllowFunctionalCookies %>
	<% if $Title %>
		<div class="row">
			<div class="col-12">$TitleHTML</div>
		</div>
	<% end_if %>

	<div class="map" id="map_{$ID}" data-google-maps-init="google_maps_init_{$ID}"></div>
	<% require javascript('noiratelier/edificeprime:javascript/wundermap.js') %>
	<script>
		$(function () {
			WunderMaps.init('$SiteConfig.GoogleFrontendApiKey');
		});

		function google_maps_init_{$ID}() {
			var mapOptions = {
				zoom: $Zoom, // How zoomed in you want the map to start at (always required)
				scrollwheel: $ScrollWheel, //set to true to enable mouse scrolling while inside the map area
				center: new google.maps.LatLng($Lat, $Lng), // The latitude and longitude to center the map (always required)
				styles: [
					{
						"featureType": "water",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"color": "#D3D3D3"
							}
						]
					},
					{
						"featureType": "transit",
						"stylers": [
							{
								"color": "#808080"
							},
							{
								"visibility": "off"
							}
						]
					},
					{
						"featureType": "road.highway",
						"elementType": "geometry.stroke",
						"stylers": [
							{
								"visibility": "on"
							},
							{
								"color": "#B3B3B3"
							}
						]
					},
					{
						"featureType": "road.highway",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"color": "#FFF"
							}
						]
					},
					{
						"featureType": "road.local",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"visibility": "on"
							},
							{
								"color": "#FFF"
							},
							{
								"weight": 1.8
							}
						]
					},
					{
						"featureType": "road.local",
						"elementType": "geometry.stroke",
						"stylers": [
							{
								"color": "#D7D7D7"
							}
						]
					},
					{
						"featureType": "poi",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"visibility": "on"
							},
							{
								"color": "#EBEBEB"
							}
						]
					},
					{
						"featureType": "administrative",
						"elementType": "geometry",
						"stylers": [
							{
								"color": "#A7A7A7"
							}
						]
					},
					{
						"featureType": "road.arterial",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"color": "#FFF"
							}
						]
					},
					{
						"featureType": "road.arterial",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"color": "#FFF"
							}
						]
					},
					{
						"featureType": "landscape",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"visibility": "on"
							},
							{
								"color": "#EFEFEF"
							}
						]
					},
					{
						"featureType": "road",
						"elementType": "labels.text.fill",
						"stylers": [
							{
								"color": "#696969"
							}
						]
					},
					{
						"featureType": "administrative",
						"elementType": "labels.text.fill",
						"stylers": [
							{
								"visibility": "on"
							},
							{
								"color": "#737373"
							}
						]
					},
					{
						"featureType": "poi",
						"elementType": "labels.icon",
						"stylers": [
							{
								"visibility": "off"
							}
						]
					},
					{
						"featureType": "poi",
						"elementType": "labels",
						"stylers": [
							{
								"visibility": "off"
							}
						]
					},
					{
						"featureType": "road.arterial",
						"elementType": "geometry.stroke",
						"stylers": [
							{
								"color": "#D6D6D6"
							}
						]
					},
					{
						"featureType": "road",
						"elementType": "labels.icon",
						"stylers": [
							{
								"visibility": "off"
							}
						]
					},
					{},
					{
						"featureType": "poi",
						"elementType": "geometry.fill",
						"stylers": [
							{
								"color": "#DADADA"
							}
						]
					}
				]
			};

			// Get the HTML DOM element that will contain your map
			// We are using a div with id="map" seen below in the <body>
			var mapElement = document.getElementById('map_{$ID}');

			// Create the Google Map using our element and options defined above
			var map = new google.maps.Map(mapElement, mapOptions);

			<% if $Description %>
				// Let's also add a marker while we're at it
				var contentString = `<div class="typography">$Description</div>`;

				var infowindow = new google.maps.InfoWindow({
					content: contentString
				});
			<% end_if %>

			var marker = new google.maps.Marker({
				position: new google.maps.LatLng($Lat, $Lng),
				map: map,
				animation: google.maps.Animation.DROP
			});

			<% if $Description %>
				marker.addListener('click', function () {
					infowindow.open(map, marker);
				});
			<% end_if %>
		}
	</script>
<% else %>
	<div class="text-center">
		<a href="javascript:void(0)" onclick="CookieConsent.showPopup()"><%t WunderMap.CookieNotAllowed 'Bitte erlauben Sie funktionale Cookies um diesen Inhalt anzuzeigen' %></a>
	</div>
<% end_if %>
