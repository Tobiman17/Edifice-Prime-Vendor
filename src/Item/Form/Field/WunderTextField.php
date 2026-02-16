<?php



namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\FormField;
use SilverStripe\Forms\TextField;

/**
 * Class WunderTextField.php
 *
 */
class WunderTextField extends WunderFormField
{
	private static string $table_name = 'WunderTextField';
	private static string $singular_name = 'Textfeld';
	private static string $plural_name = 'Textfelder';

	public function beforeUpdateFormField(): FormField
	{
		$field = TextField::create($this->getName(), $this->Title)
			->addExtraClass('form-control')
			->setAttribute('placeholder', $this->Placeholder);

		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
