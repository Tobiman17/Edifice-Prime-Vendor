'use strict';

(function ($) {
	$.entwine('ss', function ($) {
		$('.icondropdown select').entwine({
			onchange: function onchange() {
				var value = this.children("option:selected").val();
				this.parent().parent().children(".icondropdown-preview").children('i').attr('class', value);
			}
		});
	});
})(jQuery);
