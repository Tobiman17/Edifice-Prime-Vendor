<?php


namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Forms\DropdownField;

/**
 * Class IconDropdownField
 *
 * @package NoirAtelier\EdificePrime\Field
 */
class IconDropdownField extends DropdownField
{

	/**
	 * IconDropdownField constructor.
	 *
	 * @param string $name
	 * @param null $title
	 * @param array $source
	 * @param null $value
	 */
	public function __construct($name, $title = null, $source = [], $value = null)
	{
		parent::__construct($name, $title, $source, $value);
		$this->addExtraClass('dropdown');
		$this->setHasEmptyDefault(true);
		$this->setEmptyString('--- Bitte wählen Sie ein Icon ---');
	}
}
