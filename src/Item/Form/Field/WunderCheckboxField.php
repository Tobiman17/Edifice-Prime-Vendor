<?php


namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;

/**
 * Class WunderCheckboxField.php
 *
 * @property string $Description
 */
class WunderCheckboxField extends WunderFormField
{
	private static string $table_name = 'WunderCheckboxField';
	private static string $singular_name = 'Kontrollkästchen';
	private static string $plural_name = 'Kontrollkästchen';

	private static array $db = [
		'Description' => 'HTMLText',
	];

	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			static function (FieldList $fields) {
				$fields->removeByName('Placeholder');
				$fields->addFieldToTab(
					'Root.Main',
					HTMLEditorField::create('Description', 'Beschreibung')
						->setRows(5),
					'LinkedSubmitField'
				);
			}
		);

		return parent::getCMSFields();
	}

	public function beforeUpdateFormField(): FormField
	{
		$field = CheckboxField::create($this->getName(), $this->Title)
			->addExtraClass('form-check-input');

		$field->setDescription($this->dbObject('Description'));

		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
