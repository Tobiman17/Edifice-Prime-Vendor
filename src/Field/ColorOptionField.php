<?php


namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Forms\OptionsetField;
use SilverStripe\SiteConfig\SiteConfigLeftAndMain;

/**
 * Class ColorOptionField.php
 */
class ColorOptionField extends OptionsetField
{
	/**
	 * ColorOptionField constructor.
	 *
	 * @param string $name
	 * @param string|null $title
	 * @param null $source
	 */
    public function __construct(string $name, ?string $title = null, $source = null)
	{
		parent::__construct($name, $title, $source);

		$this->setFieldHolderTemplate('NoirAtelier/EdificePrime/Field/ColorOptionField_holder');

		$this->setTemplate('NoirAtelier/EdificePrime/Field/ColorOptionField');

		$this->setDescription(
			_t(
				'ColorOptionField.ColorSettingsLink',
				'<a href="{link}">Farben verwalten...</a>',
				[
					'link' => SiteConfigLeftAndMain::singleton()->Link() . '#Root_Farben',
				]
			)
		);
	}
}
