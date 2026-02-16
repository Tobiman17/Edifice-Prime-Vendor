<?php

namespace NoirAtelier\EdificePrime\Item\NewsletterForm;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Item\WunderNewsletterFormController;
use NoirAtelier\EdificePrime\Wunder;
use ReflectionException;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Convert;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBText;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

/**
 * Class WunderNewsletterForm
 *
 * @property string $Email
 * @property string $Subject
 * @property string $Description
 * @property string $iFrameLink
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterFormField[] WunderNewsletterFormFields()
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterFormSubmission[] WunderNewsletterFormSubmissions()
 */
class WunderNewsletterForm extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderNewsletterForm';

	/**
	 * @var array
	 */
	private static array $db = [
		'Email'       => DBText::class,
		'Subject'     => DBText::class,
		'Description' => 'HTMLText',
		'iFrameLink'  => DBText::class,
	];
	/**
	 * @var array
	 */
	private static array $example_data = [
		'Email'       => 'tobi.angermair@gmail.com',
		'Subject'     => 'Newsletter Form Test',
		'Description' => 'This is a text for newsletter form test',
	];

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderNewsletterFormFields'      => WunderNewsletterFormField::class,
		'WunderNewsletterFormSubmissions' => WunderNewsletterFormSubmission::class,
	];

	private static array $cascade_deletes = [
		'WunderNewsletterFormFields',
	];

	private static array $cascade_duplicates = [
		'WunderNewsletterFormFields',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Title',
	];

	/**
	 * @var array
	 */
	private static array $defaults = [
		'PaddingTop'    => 50,
		'PaddingBottom' => 50,
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Newsletter-Anmeldung';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Newsletter-Anmeldungen';

	private static string $wunder_type = 'NewsletterForm';

	private static string $wunder_category = Wunder::CAT_EXTRA;

	private static string $wunder_description = 'Frei-definierbares Newsletter-Anfrageformular.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderNewsletterForm.png';

	/**
	 * @return null|string
	 */
	public function getWunderPreview(): string
	{
		$preview = '';
		foreach ($this->WunderNewsletterFormFields() as $item) {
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
				$config = GridFieldConfig_RelationEditor::create(50);
				$config->addComponent(new GridFieldOrderableRows('SortOrder'));
				$config->removeComponentsByType(
					[
						GridFieldAddExistingAutocompleter::class,
						GridFieldFilterHeader::class,
						GridFieldSortableHeader::class,
					]
				);

				$fields->addFieldsToTab(
					'Root.Main',
					[
						HTMLEditorField::create('Description', 'Text über Anmeldebutton'),
						GridField::create(
							'WunderNewsletterFormFields',
							'Eingabefelder',
							$this->WunderNewsletterFormFields(),
							$config
						),
					]
				);

				$fields->addFieldsToTab(
					'Root.FormularEinstellungen',
					[
						TextField::create('Email', 'Ziel E-Mail Adresse für Kontaktformular'),
						TextField::create('Subject', 'Betreff'),
						TextField::create('iFrameLink', 'iFrame-Link'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @param HTTPRequest $request
	 *
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText
	 */
	public function generateContent(HTTPRequest $request): DBHTMLText
	{
		$req = $request->requestVars();

		$content = '';
		foreach ($this->WunderNewsletterFormFields() as $field) {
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
		foreach ($this->WunderNewsletterFormFields() as $field) {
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
		return WunderNewsletterFormController::singleton()->Link('submit');
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\WunderNewsletterForm instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var \NoirAtelier\EdificePrime\WunderNewsletterForm $item */
		$item = parent::createExample($holder);

		$field = WunderNewsletterFormField::create();
		$field->Title = 'Name';
		$field->Text = 'Name';
		$field->HolderID = $item->ID;
		$field->SortOrder = 1;
		$field->Type = WunderNewsletterFormField::TYPE_TEXTFIELD;
		$field->write();

		$field = WunderNewsletterFormField::create();
		$field->Title = 'Email';
		$field->Text = 'Email';
		$field->HolderID = $item->ID;
		$field->SortOrder = 2;
		$field->Type = WunderNewsletterFormField::TYPE_TEXTFIELD;
		$field->write();

		return $item;
	}
}
