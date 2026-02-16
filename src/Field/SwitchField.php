<?php


namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Forms\CheckboxField;

/**
 * Class SwitchField.php
 */
class SwitchField extends CheckboxField
{
	/**
	 * SwitchField constructor.
	 *
	 * @param string $name
	 * @param string|null $title
	 * @param null $value
	 */
	public function __construct(string $name, ?string $title = null, $value = null)
	{
		parent::__construct($name, $title, $value);

		$this->setFieldHolderTemplate('NoirAtelier/EdificePrime/Field/SwitchField_holder');
		$this->setSmallFieldHolderTemplate('NoirAtelier/EdificePrime/Field/SwitchField_holder_small');
		$this->setTemplate('NoirAtelier/EdificePrime/Field/SwitchField');
	}
}
