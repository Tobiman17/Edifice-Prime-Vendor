<?php


namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Core\Manifest\ModuleResourceLoader;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\View\ArrayData;
use SilverStripe\View\ViewableData_Customised;

/**
 * Class ColorOptionField.php
 */
class WidthOptionField extends OptionsetField
{
	/**
	 * ColorOptionField constructor.
	 *
	 * @param string $name
	 * @param string|null $title
	 * @param array $source
	 */
    public function __construct(
        string $name,
        ?string $title = null,
        ?array $source = null
    ) {

        if ($source === null) {
			$source = [
				0 => _t('WidthOptionField.Container', 'Zentriert'),
				1 => _t('WidthOptionField.ContainerFluid', 'Volle Bildschirmbreite'),
			];
		}

		parent::__construct($name, $title, $source);

		$this->setFieldHolderTemplate('NoirAtelier/EdificePrime/Field/WidthOptionField_holder');

		$this->setTemplate('NoirAtelier/EdificePrime/Field/WidthOptionField');
	}

	/**
	 * @param mixed $value
	 * @param string $title
	 * @param bool $odd
	 *
	 * @return ArrayData|ViewableData_Customised
	 */
	protected function getFieldOption($value, $title, $odd)
	{
		$fieldOption = parent::getFieldOption($value, $title, $odd);
		$fieldOption = $fieldOption->customise(
			[
				'Background' => ModuleResourceLoader::resourceURL(
					'noiratelier/edificeprime: icons/width-' . str_replace(' ', '-', strtolower($value)) . '.png'
				),
			]
		);

		return $fieldOption;
	}
}
