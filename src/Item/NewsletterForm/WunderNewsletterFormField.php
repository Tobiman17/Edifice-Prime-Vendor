<?php

namespace NoirAtelier\EdificePrime\Item\NewsletterForm;

use NoirAtelier\EdificePrime\Field\SwitchField;
use SilverStripe\Core\Convert;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;
use UncleCheese\DisplayLogic\Forms\Wrapper;

/**
 * Class WunderNewsletterFormField
 *
 * @property int $SortOrder
 * @property string $Title
 * @property string $Text
 * @property string $Type
 * @property bool $Required
 * @property string $LinkedSubmitField
 * @property int $HolderID
 * @method \NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterForm Holder()
 */
class WunderNewsletterFormField extends DataObject
{
	public const TYPE_TEXTFIELD = 'Textfield';
	public const TYPE_EMAIL = 'Email';
	public const TYPE_TEXTAREA = 'Textarea';
	public const TYPE_PHONE = 'Phone';
	public const TYPE_CHECKBOX = 'Checkbox';

	/**
	 * @var string
	 */
	private static string $table_name = 'WunderNewsletterFormField';

	/**
	 * @var array
	 */
	private static array $db = [
		'SortOrder'         => DBInt::class,
		'Title'             => DBVarchar::class,
		'Text'              => 'HTMLText',
		'Type'              => 'Enum("Textfield,Email,Textarea,Phone,Checkbox", "Textfield")',
		'Required'          => DBBoolean::class,
		'LinkedSubmitField' => DBVarchar::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Holder' => WunderNewsletterForm::class,
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Title',
		'Type',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Eingabefeld';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Eingabefelder';

	/**
	 * @var string
	 */
	private static string $default_sort = 'SortOrder ASC';

	/**
	 * @return string
	 */
	public function getTitle(): ?string
	{
		if ($this->Type === self::TYPE_CHECKBOX) {
			/** @var DBHTMLText $text */
			$text = $this->dbObject('Text');

			return $text->LimitCharacters(50);
		}

		return parent::getTitle();
	}

	/**
	 * @return array
	 */
	public function getWunderNewsletterFormFieldTypes(): array
	{
		return [
			'Textfield' => 'Textfeld',
			'Textarea'  => 'Mehrzeiliges Textfeld',
			'Email'     => 'E-Mail-Feld',
			'Phone'     => 'Telefon-Feld',
			'Checkbox'  => 'Datenschutz-Checkbox',
		];
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$submitFields = [];

				$submitBasicFieldsArray = WunderNewsletterFormSubmission::singleton()->getFrontEndFields()->map(
					'Title'
				);

				foreach ($submitBasicFieldsArray as $var => $val) {
					$submitFields[$var] = $var;
				}

				$titleField = Wrapper::create(TextField::create('Title', 'Feld-Beschreibung', $this->Title));
				$textField = Wrapper::create(HTMLEditorField::create('Text', 'Feld-Text', $this->Text));
				$titleField->displayIf('Type')->isNotEqualTo('Checkbox')->end();
				$textField->displayIf('Type')->isEqualTo('Checkbox')->end();

				$fields->removeFieldsFromTab('Root.Main', ['SortOrder', 'HolderID', 'Title', 'Text']);

				$fields->addFieldsToTab(
					'Root.Main',
					[
						$titleField,
						$textField,
						DropdownField::create('Type', 'Typ', $this->getWunderNewsletterFormFieldTypes()),
						DropdownField::create('LinkedSubmitField', 'Feld für Mail-Admin', $submitFields)
							->setEmptyString('Bitte auswählen'),
						SwitchField::create('Required', 'Pflichtfeld?', $this->Required)->setRightTitle('Pflichtfeld'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 *
	 */
	public function getInputAttributesHTML(): DBHTMLText
	{
		$attributes = [];
		$types = [
			'Textfield' => 'text',
			'Email'     => 'email',
			'Phone'     => 'text',
			'Checkbox'  => 'checkbox',
		];

		if (isset($types[$this->Type])) {
			$attributes['type'] = $types[$this->Type];
		}

		if ($this->Required) {
			$attributes['required'] = 'required';
		}

		$attributes['name'] = $this->getNameAttribute();

		$array = [];
		foreach ($attributes as $key => $val) {
			$array[] = $key . '="' . $val . '"';
		}

		return DBHTMLText::create()->setValue(implode(' ', $array));
	}

	/**
	 * Validate front-end input.
	 *
	 * @param $input
	 *
	 * @return bool|string
	 */
	public function validateInput($input)
	{
		if ($this->Required) {
			if ($this->Type === self::TYPE_EMAIL && !filter_var($input, FILTER_VALIDATE_EMAIL)) {
				return _t(self::class . '.EmailValidationError', 'Die angegebene E-Mail-Adresse ist ungültig.');
			}

			if ($this->Type === self::TYPE_PHONE) {
				$filteredTel = filter_var($input, FILTER_SANITIZE_NUMBER_INT);
				if (strlen($filteredTel) < 5) {
					return _t(self::class . '.PhoneValidationError', 'Die angegebene Telefonnummer ist ungültig.');
				}
			}
		}

		return true;
	}

	/**
	 * @return string
	 */
	public function getNameAttribute(): string
	{
		return 'formField_' . $this->ID;
	}

	/**
	 *
	 */
	protected function onBeforeWrite()
	{
		parent::onBeforeWrite();
		if ($this->Type === 'Checkbox' && empty($this->Text)) {
			$this->Text = 'Ja, ich bin einverstanden, dass meine Kontaktdaten über die Vertragsabwicklung hinaus' .
				' für interne marketingtechnische Zwecke verwendet werden. Ich kann meine Einwilligung jederzeit' .
				' widerrufen.  ( <a href="/datenschutz">zu den Datenschutzrichtlinien</a>)';
		}

		if ($this->Type !== 'Checkbox') {
			$this->Text = '';
		}
	}

	/**
	 * Get a FormField by HTML name attribute
	 *
	 * @param string $name
	 *
	 * @return \NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterFormField|null
	 */
	public static function get_by_name(string $name): ?WunderNewsletterFormField
	{
		$id = substr($name, -1);
		$id = Convert::raw2sql($id);

		/** @var \NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterFormField|null $obj */
		$obj = self::get()->byID($id);

		return $obj;
	}
}
