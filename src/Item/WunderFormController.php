<?php



namespace NoirAtelier\EdificePrime\Item;

use NoirAtelier\EdificePrime\Item\Form\Field\WunderDropzoneField;
use NoirAtelier\EdificePrime\Item\Form\WunderForm;
use NoirAtelier\EdificePrime\Item\Form\WunderFormSubmission;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use SilverStripe\AssetAdmin\Controller\AssetAdmin;
use SilverStripe\Assets\File;
use SilverStripe\Assets\Folder;
use SilverStripe\Assets\Upload;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Control\Email\Email;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\HTTPResponse;
use SilverStripe\Core\Convert;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\ValidationException;
use SilverStripe\SiteConfig\SiteConfig;

/**
 * Class WunderFormController
 *
 */
class WunderFormController extends Controller
{
	/**
	 * @var array
	 */
	private static array $allowed_actions = [
		'index'  => true,
		'submit' => true,
		'upload' => true,
	];

	/**
	 * @var string
	 */
	private static string $url_segment = 'wunderform';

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
	 * @return \SilverStripe\Control\HTTPResponse
	 * @throws \JsonException
	 */
	public function submit(HTTPRequest $request): HTTPResponse
	{
		if (!$request->isPOST()) {
			return $this->getResponse()
				->setBody(_t('WunderFormController.NotPostError', 'Not found!'))
				->setStatusCode(404);
		}

		/** @var SiteConfig|\NoirAtelier\EdificePrime\Extension\PixelSiteConfigExtension $siteConfig */
		$siteConfig = SiteConfig::current_site_config();
		$req = $request->requestVars();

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

		/** @var WunderForm $wunderForm */
		$wunderForm = WunderForm::get()->byID(Convert::raw2sql($req['id']));
		$submission = WunderFormSubmission::create();

		if (empty($req['id']) || !$wunderForm) {
			return $this->getResponse()
				->setBody(_t('WunderFormController.InvalidIdError', 'Ein unbekannter Fehler ist aufgetreten!'))
				->setStatusCode(400);
		}

		$serializedData = [];

		foreach ($wunderForm->WunderFormFields() as $field) {
			$fieldId = 'wff_' . $field->ID;

			if ($field->Required && empty($req[$fieldId])) {
				return $this->getResponse()
					->setBody(
						_t(
							'WunderFormController.FieldIsRequiredError',
							'{field} ist ein Pflichtfeld',
							['field' => $field->Title]
						)
					)
					->setStatusCode(400);
			}

			if (!empty($req[$fieldId])) {
				$input = $req[$fieldId];

				if ($validationError = $field->validateInput($input)) {
					return $this->getResponse()
						->setBody($validationError)
						->setStatusCode(400);
				}

				if ($field instanceof WunderDropzoneField) {
					$files = array_filter(explode(';', $input));
					$submission->Files()->addMany($files);
				} else {
					$serializedData[$field->Title . ' (#' . $field->ID . ')'] = $input;
				}

				if ($field->LinkedSubmitField) {
					$varName = $field->LinkedSubmitField;
					$submission->$varName = Convert::raw2sql($req[$fieldId]);
				}
			}
		}

		$submission->WunderFormID = $wunderForm->ID;
		$submission->SerializedData = json_encode($serializedData, JSON_THROW_ON_ERROR);
		if ($refCode = $request->getSession()->get('RefCode')) {
			$submission->RefCode = $refCode;
		}
		
		$this->extend('onBeforeSubmit', $request, $submission, $wunderForm);

		try {
			$submission->write();
		} catch (ValidationException $e) {
			return $this->getResponse()
				->setBody(_t('WunderFormController.WriteError', 'Ein unbekannter Fehler ist aufgetreten!'))
				->setStatusCode(400);
		}
		$recipientMail = $wunderForm->Email ?? $siteConfig->Email;
		if ($recipientMail) {
			$email = Email::create();
			$senderMail = !empty($siteConfig->SetFrom) ? $siteConfig->SetFrom : 'webmaster@' . Director::host();

			$email->setTo(trim($recipientMail));
			$email->setSubject(trim($wunderForm->Subject));
			$email->setFrom(trim($senderMail));
			$email->setHTMLTemplate('email/WunderFormMail');
			$email->setData(['Content' => DBHTMLText::create()->setValue($submission->data2html())]);

			foreach ($submission->Files() as $file) {
				$email->addAttachmentFromData($file->getString(), $file->File->getBasename());
			}

			$email->send();
		}
		
		$this->extend('onAfterSubmit', $request, $submission, $wunderForm);

		return $this->getResponse()
			->setBody(_t('WunderFormController.ThankYouForYourMessage', 'Vielen Dank für Ihre Nachricht!'))
			->setStatusCode(200);
	}

	/**
	 * @return \SilverStripe\Assets\Upload
	 */
	protected function getUpload(): Upload
	{
		$upload = Upload::create();
		$upload->getValidator()->setAllowedExtensions(
			array_filter(File::config()->get('allowed_extensions'))
		);

		$upload->getValidator()->setAllowedMaxFileSize(
			AssetAdmin::config()->max_upload_size
		);

		return $upload;
	}

	/**
	 * @return \SilverStripe\Assets\Folder
	 */
	protected function getFolder(): Folder
	{
		$path = BASE_PATH . '/public/assets/Formular';

		if (
			!is_dir($path) &&
			!mkdir($concurrentDirectory = $path, 0777, true) &&
			!is_dir($concurrentDirectory)
		) {
			throw new \RuntimeException(sprintf('Directory "%s" was not created', $concurrentDirectory));
		}

		$folderName = explode('/', $path);
		$folder = Folder::find_or_make($folderName[count($folderName) - 1]);

		if (!$folder) {
			throw new \RuntimeException(sprintf('Directory was not found'));
		}

		$folder->OwnerID = 1;

		if ($folder->isChanged() || !$folder->isInDB()) {
			try {
				$folder->write();
			} catch (ValidationException $e) {
				throw new \RuntimeException(sprintf('Directory was not written'));
			}
			$folder->publishFile();
			$folder->publishRecursive();
		}

		return $folder;
	}

	/**
	 * @param \SilverStripe\Control\HTTPRequest $request
	 *
	 * @return false|string|null
	 * @throws \SilverStripe\Control\HTTPResponse_Exception
	 * @throws \Exception
	 */
	public function upload(HTTPRequest $request)
	{
		if ($request->httpMethod() !== 'POST') {
			$this->httpError(404);
		}

		// When creating new files, rename on conflict
		$upload = $this->getUpload();
		$upload->setReplaceFile(false);

		$parentRecord = $this->getFolder();
		$tmpFile = $request->postVar('file');

		if (!$upload->validate($tmpFile)) {
			$errors = $upload->getErrors();
			$message = array_shift($errors);
			$this->httpError(400, $message);

			return null;
		}

		$fileClass = File::get_class_for_file_extension(File::get_file_extension($tmpFile['name']));
		/** @var File $file */
		$file = Injector::inst()->create($fileClass);

		$uploadResult = $upload->loadIntoFile($tmpFile, $file, $parentRecord ? $parentRecord->getFilename() : '/');
		if (!$uploadResult) {
			$this->httpError(400, _t(__CLASS__ . '.LoadIntoFileFailed', 'Failed to load file'));

			return null;
		}

		$file->ParentID = $parentRecord->ID ?? 0;

		return $file->write();
	}
}
