<?php


namespace NoirAtelier\EdificePrime\Item\Form\Field;

use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\FormField;

/**
 * Class WunderEmailField.php
 *
 */
class WunderEmailField extends WunderFormField
{
	private static string $table_name = 'WunderEmailField';
	private static string $singular_name = 'E-Mail-Feld';
	private static string $plural_name = 'E-Mail-Felder';

	public function beforeUpdateFormField(): FormField
	{
		$field = EmailField::create($this->getName(), $this->Title)
			->addExtraClass('form-control')
			->setAttribute('placeholder', $this->Placeholder);

		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
