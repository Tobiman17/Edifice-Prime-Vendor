<?php



namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\FormField;
use SilverStripe\Forms\TextField;

/**
 * Class WunderPhoneField.php
 *
 */
class WunderPhoneField extends WunderFormField
{
	private static string $table_name = 'WunderPhoneField';
	private static string $singular_name = 'Telefonfeld';
	private static string $plural_name = 'Telefonfelder';

	public function beforeUpdateFormField(): FormField
	{
		$field = TextField::create($this->getName(), $this->Title)
			->addExtraClass('form-control')
			->setAttribute('placeholder', $this->Placeholder)
			->setAttribute('type', 'tel')
			->setAttribute('pattern', '\+?[0-9 ]{6,24}[0-9]');

		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
