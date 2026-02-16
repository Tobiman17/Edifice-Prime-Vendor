'use strict';
var WunderMaps = {
	initialized: false,
	mapsKey: null,
	mapsJsSrc: function () {
		if (this.mapsKey === null) {
			return null;
		}

		return 'https://maps.googleapis.com/maps/api/js?callback=WunderMaps.initAll&key=' + this.mapsKey;
	},
	detectIE: function () {
		var ua = window.navigator.userAgent;

		var msie = ua.indexOf('MSIE ');
		if (msie > 0) {
			// IE 10 or older => return version number
			return parseInt(ua.substring(msie + 5, ua.indexOf('.', msie)), 10);
		}

		var trident = ua.indexOf('Trident/');
		if (trident > 0) {
			// IE 11 => return version number
			var rv = ua.indexOf('rv:');
			return parseInt(ua.substring(rv + 3, ua.indexOf('.', rv)), 10);
		}

		var edge = ua.indexOf('Edge/');
		if (edge > 0) {
			// Edge (IE 12+) => return version number
			return parseInt(ua.substring(edge + 5, ua.indexOf('.', edge)), 10);
		}

		// other browser
		return false;
	},
	initSingle: function (element) {
		var initFunction = element.dataset.googleMapsInit;

		window[initFunction]();
	},
	initAll: function () {
		var maps = document.querySelectorAll('[data-google-maps-init]');
		if (maps.length !== 0) {
			maps.forEach((element, key, parent) => {
				this.initSingle(element);
			});
		}
	},
	init: function (mapsKey = null) {
		if (mapsKey !== null) {
			this.mapsKey = mapsKey;
		}

		if (this.mapsKey !== null) {
			if (this.initialized) {
				return;
			}

			var mapsJS = document.createElement('script');
			mapsJS.src = this.mapsJsSrc();
			document.getElementsByTagName('head')[0].appendChild(mapsJS);

			this.initialized = true;

			return;
		}

		console.error('WunderMaps could not be initialized, maps key is missing!');
	},
	setMapsKey: function (mapsKey) {
		this.mapsKey = mapsKey;
	}
};