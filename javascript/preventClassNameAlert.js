'use strict';

(function ($) {
	$.entwine('ss', function ($) {
		$('.cms-edit-form :input[name=ClassName]').entwine({
			onchange: function onchange() {
				console.log('ClassName changed to "' + this.val() + '" without firing an alert.\nYou are welcome \uD83D\uDE09');
			}
		});
	});
})(jQuery);