<% require javascript('noiratelier/edificeprime:javascript/vendor/jquery-form/dist/jquery.form.min.js') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/jquery-validation/dist/jquery.validate.min.js') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/jquery-validation/dist/additional-methods.min.js') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/jquery-validation/dist/localization/messages_de.min.js') %>
<% if $SiteConfig.RecaptchaKey %>
	<% require javascript('https://www.google.com/recaptcha/api.js?render=explicit') %>
<% end_if %>

<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>

<% if $Description %>
	$Description
<% end_if %>

$Form

<div id="form_result_$ID"></div>
<script>
	$(function () {
		let form = $('#{$Form.FormName}');
		form.validate({
			submitHandler: function (form) {
				<% if $SiteConfig.RecaptchaKey %>
					grecaptcha.ready(function () {
						grecaptcha.execute(window.recaptchaKey, {action: 'submit'})
								.then(function (token) {
									$(form).ajaxSubmit({
										target: '#form_result_$ID',
										data: {'g-recaptcha-response': token},
										error: function (data, textStatus, xhr, form) {
											$('#form_result_$ID').html('<span class="text-danger">' + data.responseText + '</span>');
										},
										success: function (data, textStatus, xhr, form) {
											$(form).slideUp();
											if (typeof gtag === "function") {
												gtag('event', 'engagement', {
													'event_category': 'generate_lead',
													'event_label': 'Anfrage',
													'value': '$Holder.Title'
												});
												gtag('event', 'conversion', {'send_to': 'AW-627147458/qgiKCOPCpeMBEMKFhqsC'});
											}
										}
									})
								})
					});
				<% else %>
					$(form).ajaxSubmit({
						target: '#form_result_$ID',
					})
				<% end_if %>
			},
			errorClass: 'text-danger',
			errorElement: 'span',
			wrapper: 'div',
			ignore: '',
			errorPlacement: function (error, element) {
				error.appendTo(element.parent());
			}
		});
	});
</script>
