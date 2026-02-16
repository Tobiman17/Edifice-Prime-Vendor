<?php

namespace NoirAtelier\EdificePrime\Item\Form;

use NoirAtelier\EdificePrime\Item\Form\Field\WunderFormField;
use NoirAtelier\EdificePrime\Item\WunderFormController;
use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use ReflectionException;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Convert;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use SilverStripe\Forms\HiddenField;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;
use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\View\Requirements;
use Symbiote\GridFieldExtensions\GridFieldAddNewMultiClass;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

/**
 * Class WunderForm
 *
 * @property string $bottomFormText
 * @property string $Email
 * @property string $Subject
 * @property string $Description
 * @property string $Address
 * @property string $Phone
 * @property string $Fax
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Form\Field\WunderFormField[] WunderFormFields()
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Form\WunderFormSubmission[] WunderFormSubmissions()
 * @mixin \NoirAtelier\App\Extension\WunderFormExtension
 */
class WunderForm extends WunderItem
{
	private static string $table_name = 'WunderForm';

	private static array $db = [
		'Email'       => DBText::class,
		'Subject'     => DBText::class,
		'Description' => 'HTMLText',
		'Address'     => DBText::class,
		'Phone'       => DBVarchar::class,
		'Fax'         => DBVarchar::class,
	];

	private static array $example_data = [
		'Email'       => 'tobi.angermair@gmail.com',
		'Subject'     => 'WunderTest ContactForm',
		'Description' => 'Lorem Ipsum dolor sit amet, this is a description...',
		'Address'     => 'Schörgenhubstraße 41, 4030 Linz, Austria',
		'Phone'       => '0123 456789',
		'Fax'         => '0123 456789-10',
	];

	private static array $has_many = [
		'WunderFormFields'      => WunderFormField::class,
		'WunderFormSubmissions' => WunderFormSubmission::class,
	];

	private static array $cascade_deletes = [
		'WunderFormFields',
	];

	private static array $cascade_duplicates = [
		'WunderFormFields',
	];

	private static array $summary_fields = [
		'Title',
	];

	private static string $singular_name = 'Kontaktformular';
	private static string $plural_name = 'Kontaktformulare';

	private static string $wunder_type = 'Form';
	private static string $wunder_category = Wunder::CAT_EXTRA;
	private static string $wunder_description = 'Frei-definierbares E-Mail-Kontakt-Formular.';
	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderForm.png';

	/**
	 * @return null|string
	 */
	public function getWunderPreview(): string
	{
		$preview = '';
		foreach ($this->WunderFormFields() as $item) {
			$preview .= $item->Title . ', ';
		}

		return $preview;
	}

	/**
	 * @return FieldList
	 * @throws ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->removeByName('WunderFormFields');
				$config = GridFieldConfig_RelationEditor::create(50);
				$config->addComponent(new GridFieldOrderableRows('SortOrder'));
				$config->addComponent(new GridFieldAddNewMultiClass('buttons-before-left'));
				$config->removeComponentsByType(
					[
						GridFieldAddNewButton::class,
						GridFieldAddExistingAutocompleter::class,
						GridFieldFilterHeader::class,
						GridFieldSortableHeader::class,
					]
				);

				$fields->addFieldToTab(
					'Root.Main',
					GridField::create('WunderFormFields', 'Eingabefelder', $this->WunderFormFields(), $config)
				);

				$fields->addFieldsToTab(
					'Root.FormularEinstellungen',
					[
						TextField::create('Email', 'Ziel E-Mail Adresse für Kontaktformular'),
						TextField::create('Subject', 'Betreff'),
						TextareaField::create('Address', 'Adresse'),
						TextField::create('Phone', 'Telefon'),
						TextField::create('Fax', 'Fax'),
						HTMLEditorField::create('Description', 'Beschreibung zum Formular (Adressdaten etc.)'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	public function getFormFields(): array
	{
		$fields = [];
		foreach ($this->WunderFormFields() as $field) {
			$fields[] = $field->getFormField();
		}

		return $fields;
	}

	public function getFormActions(): array
	{
		return [
			FormAction::create('submit', _t('WunderForm.Submit', 'Absenden'))
				->addExtraClass('btn btn-secondary wunderform-submit')
				->setUseButtonTag(true),
		];
	}

	public function getForm(): Form
	{
		/** @var SiteConfig|\NoirAtelier\EdificePrime\Extension\PixelSiteConfigExtension $siteConfig */
		$siteConfig = SiteConfig::current_site_config();
		if ($siteConfig && $siteConfig->RecaptchaKey) {
			Requirements::javascript(
				'https://www.google.com/recaptcha/api.js?render=explicit&onload=onRecaptchaLoadCallback'
			);
			Requirements::customScript(
				"
			    function onRecaptchaLoadCallback() {
					window.recaptchaKey = grecaptcha.render('recaptcha-badge', {
						'sitekey': '{$siteConfig->RecaptchaKey}',
						'badge': 'inline',
						'size': 'invisible'
					});
				}
				",
				'recaptcha-init'
			);
		}

		$form = Form::create(
			WunderFormController::create(),
			'submit',
			FieldList::create($this->getFormFields()),
			FieldList::create($this->getFormActions())
		)->setName($this->ID)
			->setFormAction($this->getFormActionURL());

  $form->Fields()->push(HiddenField::create('id', 'id', $this->ID)->setValue($this->ID));

		$this->extend('getUpdateForm', $form);

		return $form;
	}

	/**
	 * @param HTTPRequest $request
	 *
	 * @return DBHTMLText
	 */
	public function generateContent(HTTPRequest $request): DBHTMLText
	{
		$req = $request->requestVars();

		$content = '';
		foreach ($this->WunderFormFields() as $field) {
			$fieldKey = 'formField_' . $field->ID;
			if (isset($req[$fieldKey])) {
				$content .= '<strong>' . $field->Title . ':</strong> ' . htmlentities($req[$fieldKey]) . '<br>';
			}
		}

		$refCode = $request->getSession()->get('RefCode');

		if ($refCode) {
			$content .= '<br><br>Ref-Code: ' . $refCode;
		}

		return DBHTMLText::create()->setValue($content);
	}

	/**
	 * @param HTTPRequest $request
	 *
	 * @return string
	 */
	public function generateContentWithoutTags(HTTPRequest $request): string
	{
		$req = $request->requestVars();
		$content = '';
		foreach ($this->WunderFormFields() as $field) {
			$fieldKey = 'formField_' . $field->ID;
			if (isset($req[$fieldKey])) {
				$content .= $field->Title . ':' . Convert::raw2sql($req[$fieldKey]) . "\n";
			}
		}

		return $content;
	}

	/**
	 * Get the URL for form submitting
	 *
	 * @return string
	 */
	public function getFormActionURL(): string
	{
		return WunderFormController::singleton()->Link('submit');
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\Form\WunderForm
	 *         instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		return $item;
	}
}
