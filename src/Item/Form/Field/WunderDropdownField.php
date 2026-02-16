<?php


namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\ORM\FieldType\DBText;

/**
 * Class WunderDropdownField.php
 *
 * @property string $Values
 */
class WunderDropdownField extends WunderFormField
{
	private static string $table_name = 'WunderDropdownField';
	private static string $singular_name = 'Auswahlfeld';
	private static string $plural_name = 'Auswahlfelder';

	private static array $db = [
		'Values' => DBText::class,
	];

	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->addFieldToTab(
					'Root.Main',
					TextareaField::create('Values', 'Werte')
						->setDescription('Ein Wert pro Zeile')
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return array
	 */
	public function getSource(): array
	{
		$values = explode("\n", $this->Values);

		return array_combine($values, $values);
	}

	public function beforeUpdateFormField(): FormField
	{
		$field = DropdownField::create($this->getName(), $this->Title, $this->getSource())
			->setHasEmptyDefault(true)
			->setEmptyString($this->Placeholder ?? _t('WunderDropdownField.EmptyString', '--- Bitte wählen Sie ---'))
			->addExtraClass('form-control');

		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
