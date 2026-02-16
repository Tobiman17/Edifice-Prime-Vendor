<% if $Title %>
	<div class="row">
		<div class="col-12">$TitleHTML</div>
	</div>
<% end_if %>

<% if $AllowFunctionalCookies %>
	<% require javascript('noiratelier/edificeprime:javascript/vendor/jquery-form/dist/jquery.form.min.js') %>
	<div class="row">
		<div class="col-md-6">
			<% if $Description %>
				<div class="typography">$Description</div>
			<% end_if %>
		</div>
		<div class="col-sm-6">
			<form id="wunderFormForm_{$ID}" method="post" action="$FormActionURL">
				<input type="hidden" name="wunderFormID" value="$ID">
				<% loop $WunderNewsletterFormFields %>
					<% if $Type = 'Textarea' %>
						<div class="form-group field">
							<textarea $InputAttributesHTML rows="6" class="field form-control<% if $Required %> required<% end_if %>" placeholder="$Title<% if $Required %>*<% end_if %>"></textarea>
						</div>
					<% else_if $Type = 'Checkbox'%>
						<div class="form-group field">
							<div class="custom-cbx-holder">
								<div class="checkbox custom-cbx">
									<label class="right" for="$ID">
										<input $InputAttributesHTML type="checkbox" id="$ID" required class="checkbox custom-cbx d-none field required" data-rule="required">
										<span class="custom-cbx"></span>
										<span class="custom-cbx-text">$Text</span>
									</label>
								</div>
							</div>
						</div>
					<% else %>
						<div class="form-group field">
							<input $InputAttributesHTML class="field form-control<% if $Required %> required<% end_if %>" placeholder="$Title<% if $Required %>*<% end_if %>">
						</div>
					<% end_if %>
				<% end_loop %>
				<% if $SiteConfig.RecaptchaKey %>
					<div class="form-group field">
						<div id="recaptcha-{$ID}"></div>
					</div>
				<% end_if %>
				<button type="submit" class="btn btn-secondary">Absenden</button>
			</form>
			<div id="wunderFormLoading_{$ID}" class="text-center" style="display: none;">Ihre Nachricht wird versendet...</div>
			<div id="wunderFormResponse_{$ID}" class="text-center"></div>
		</div>
	</div>
	<% if $SiteConfig.RecaptchaKey %>
		<script src="https://www.google.com/recaptcha/api.js?onload=recaptchaCallback{$ID}&render=explicit" async defer></script>
		<script>
			var recaptchaCallback{$ID} = function () {
				if (jQuery("#recaptcha-{$ID}").length) {
					grecaptcha.render('recaptcha-{$ID}', {
						'sitekey': '$SiteConfig.RecaptchaKey',
						'theme': 'light',
					});
				}
			};
		</script>
	<% end_if %>

	<script>
		jQuery(document).ready(function () {
			var options = {
				target: '#wunderFormResponse_{$ID}',
				beforeSubmit: showRequest{$ID},
				complete: showResponse{$ID},
				error: showError{$ID}
			};

			jQuery('#wunderFormForm_{$ID}').ajaxForm(options);
		});

		function showRequest{$ID}(formData, jqForm, options) {
			jQuery('#wunderFormForm_{$ID}').slideUp();
			jQuery('#wunderFormLoading_{$ID}').slideDown();
			return true;
		}

		function showResponse{$ID}(responseText, statusText, xhr, form) {
			jQuery('#wunderFormLoading_{$ID}').slideUp();
		}

		function showError{$ID}(jqXHR, textStatus, errorThrown) {
			jQuery('#wunderFormForm_{$ID}').slideDown();
			jQuery('#wunderFormResponse_{$ID}').html(jqXHR.responseText);
		}
	</script>
<% else %>
	<div class="text-center">
		<a href="javascript:void(0)" onclick="CookieConsent.showPopup()"><%t WunderForm.CookieNotAllowed 'Bitte erlauben Sie funktionale Cookies um diesen Inhalt anzuzeigen' %></a>
	</div>
<% end_if %>
