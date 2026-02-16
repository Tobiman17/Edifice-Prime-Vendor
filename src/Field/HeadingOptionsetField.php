<?php

namespace NoirAtelier\EdificePrime\Field;

use NoirAtelier\EdificePrime\Item\HeadingOption;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\SiteConfig\SiteConfigLeftAndMain;
use SilverStripe\View\ArrayData;

/**
 * Class HeadingOptionsetField
 *
 * @package NoirAtelier\App\HeadingOptionsetField
 */
class HeadingOptionsetField extends OptionsetField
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

		$this->setFieldHolderTemplate('NoirAtelier/EdificePrime/Field/HeadingOptionsetField_holder');

		$this->setTemplate('NoirAtelier/EdificePrime/Field/HeadingOptionsetField');

		$this->setDescription(
			_t(
				'HeadingOptionField.HeadingSettingsLink',
				'<a href="{link}">Überschriften verwalten...</a>',
				[
					'link' => SiteConfigLeftAndMain::singleton()->Link() . '#Root_berschriften',
				]
			)
		);
	}

	/**
	 * @param mixed $value
	 * @param string $title
	 * @param bool $odd
	 *
	 * @return \SilverStripe\View\ArrayData
	 */
	protected function getFieldOption($value, $title, $odd): ArrayData
	{
		/** @var \NoirAtelier\EdificePrime\Item\HeadingOption $option */
		$option = HeadingOption::get()->byID($value);

		return new ArrayData(
			[
				'ID'         => $this->getOptionID($value),
				'Class'      => $this->getOptionClass($value, $odd),
				'Role'       => 'option',
				'Name'       => $this->getOptionName(),
				'Value'      => $value,
				'Title'      => $title,
				'isChecked'  => $this->isSelectedValue($value, $this->getValue()),
				'isDisabled' => $this->isDisabledValue($value),
				'Option'     => $option,
			]
		);
	}
}
