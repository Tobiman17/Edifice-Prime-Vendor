<?php


namespace NoirAtelier\EdificePrime\Item;

use NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterForm;
use NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterFormSubmission;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Control\Email\Email;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Convert;
use SilverStripe\ORM\ValidationException;
use SilverStripe\SiteConfig\SiteConfig;

/**
 * Class WunderNewsletterFormController
 *
 */
class WunderNewsletterFormController extends Controller
{
	/**
	 * @var array
	 */
	private static array $allowed_actions = [
		'index'  => true,
		'submit' => true,
	];

	/**
	 * @var string
	 */
	private static string $url_segment = 'wundernewsletterform';

	/**
	 * @throws \SilverStripe\Control\HTTPResponse_Exception
	 */
	public function index()
	{
		return $this->httpError(404);
	}

	/**
	 * @param \SilverStripe\Control\HTTPRequest $request
	 * @param string $action
	 *
	 * @return bool
	 */
	private function validateRecaptcha(HTTPRequest $request, string $action = 'submit'): bool
	{
		/** @var SiteConfig|\NoirAtelier\EdificePrime\Extension\PixelSiteConfigExtension $siteConfig */
		$siteConfig = SiteConfig::current_site_config();

		if (!$siteConfig->RecaptchaSecret || !$siteConfig->RecaptchaKey) {
			return true;
		}

		$client = new Client(['base_uri' => 'https://www.google.com/recaptcha/api/']);

		try {
			$r = $client->request(
				'POST',
				'siteverify',
				[
					'form_params' => [
						'secret'   => $siteConfig->RecaptchaSecret,
						'response' => $request->requestVar('g-recaptcha-response'),
						'remoteip' => $request->getIP(),
					],
				]
			);
			$result = json_decode($r->getBody()->getContents(), false, 512, JSON_THROW_ON_ERROR);
		} catch (GuzzleException $e) {
			if (!$request->requestVar('g-recaptcha-response')) {
				return true;
			}
		} catch (\JsonException $e) {
			return true;
		}

		return isset($result) &&
			($result->success === 'true' || $result->success === true) &&
			$result->action === $action &&
			$result->score >= $siteConfig->RecaptchaMinScore;
	}

	/**
	 * @param \SilverStripe\Control\HTTPRequest $request
	 *
	 * @return \SilverStripe\Control\HTTPResponse|string|void
	 * @throws \SilverStripe\Control\HTTPResponse_Exception
	 */
	public function submit(HTTPRequest $request)
	{
		$siteConfig = SiteConfig::current_site_config();
		$senderMail = !empty($siteConfig->SetFrom) ? $siteConfig->SetFrom : 'webmaster@' . Director::host();
		$req = $request->requestVars();

		if (count($req) === 0) {
			return $this->httpError(400);
		}

		if (!$this->validateRecaptcha($request, 'submit')) {
			return $this->getResponse()
				->setBody(
					_t(
						'WunderFormController.InvalidRecaptchaError',
						'Das reCAPTCHA ist falsch, bitte versuchen Sie es noch einmal!'
					)
				)
				->setStatusCode(400);
		}

		$wunderFormID = Convert::raw2sql($req['wunderNewsletterFormID']);

		/** @var WunderNewsletterForm $wunderForm */
		$wunderForm = WunderNewsletterForm::get()->byID($wunderFormID);
		$content = $wunderForm->generateContent($request);

		$submission = WunderNewsletterFormSubmission::create();

		$submission->WunderNewsletterFormID = $wunderForm->ID;
		$submission->Message = $wunderForm->generateContentWithoutTags($request);

		if ($refCode = $request->getSession()->get('RefCode')) {
			$submission->RefCode = $refCode;
		}
		/** @var \NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterFormField $field */
		foreach ($wunderForm->WunderNewsletterFormFields() as $field) {
			$fieldKey = 'formField_' . $field->ID;
			if (isset($req[$fieldKey])) {
				$input = $req[$fieldKey];
				$validation = $field->validateInput($input);

				if ($validation !== true) {
					return $this->getResponse()->setBody(
						'<div class="alert alert-danger" role="alert">' . $validation . '</div>'
					)->setStatusCode(400);
				}

				if ($field->LinkedSubmitField) {
					$varName = $field->LinkedSubmitField;
					$submission->$varName = Convert::raw2sql($req['formField_' . $field->ID]);
				}
			} elseif ($field->Required && !isset($req[$fieldKey])) {
				return $this->getResponse()->setBody(
					'<div class="alert alert-danger" role="alert">' .
					_t(
						self::class . '.FieldIsRequiredError',
						'{field} ist ein Pflichtfeld',
						['field' => $field->Title]
					) .
					'</div>'
				)->setStatusCode(400);
			}
		}

		try {
			$submission->write();
		} catch (ValidationException $e) {
			user_error('Could not write WunderFormSubmission to database', E_USER_NOTICE);
		}

		$email = Email::create();

		$recipientMail = $wunderForm->Email ?? $siteConfig->Email;

		if (empty($recipientMail)) {
			user_error('There must be set an recipient e-mail address in SiteConfig or WunderForm', E_USER_ERROR);
		}

		$email->setTo(trim($recipientMail));
		$email->setSubject(trim($wunderForm->Subject));
		$email->setFrom(trim($senderMail));
		$email->setHTMLTemplate('email/WunderFormMail');
		$email->setData(['Content' => $content]);
		$email->send();

		return _t(self::class . '.ThankYouForYourMessage', 'Vielen Dank für Ihre Nachricht!');
	}
}
