<?php



namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\ORM\FieldType\DBText;

/**
 * Class WunderRadioField.php
 *
 * @property string $Values
 */
class WunderRadioField extends WunderFormField
{
	private static string $table_name = 'WunderRadioField';
	private static string $singular_name = 'Optionsfeld';
	private static string $plural_name = 'Optionsfelder';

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
				$fields->removeByName('Placeholder');
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return array
	 */
	public function getSource(): array
	{
		$values = explode("\n", $this->dbObject('Values')->RAW());
		foreach ($values as &$value) {
			$value = str_replace(["\n", "\r"], '', $value);
		}

		return array_combine($values, $values);
	}

	public function beforeUpdateFormField(): FormField
	{
		$field = OptionsetField::create($this->getName(), $this->Title, $this->getSource());

		if ($this->Required) {
			$field->setAttribute('req', 'required');
		}

		return $field;
	}
}
