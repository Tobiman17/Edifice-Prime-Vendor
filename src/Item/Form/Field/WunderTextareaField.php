<?php



namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\FormField;
use SilverStripe\Forms\TextareaField;

/**
 * Class WunderTextareaField.php
 *
 */
class WunderTextareaField extends WunderFormField
{
	private static string $table_name = 'WunderTextareaField';
	private static string $singular_name = 'Mehrzeiliges Textfeld';
	private static string $plural_name = 'Mehrzeilige Textfelder';

	public function beforeUpdateFormField(): FormField
	{
		$field = TextareaField::create($this->getName(), $this->Title)
			->addExtraClass('form-control')
			->setAttribute('placeholder', $this->Placeholder);
		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
