<?php

namespace NoirAtelier\EdificePrime\Field;

use NoirAtelier\EdificePrime\Wunder;
use SilverStripe\Forms\FormField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\ORM\ArrayList;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\ArrayData;

/**
 * Class PixelOptionsetField
 *
 * @package NoirAtelier\EdificePrime\Field
 */
class PixelOptionsetField extends OptionsetField
{
	/**
	 * Gets all valid values for this field.
	 *
	 * Does not include "empty" value if specified
	 *
	 * @return array
	 */
	public function getValidValues(): array
	{
		$source = $this->getSource();
		$validValues = [];

		foreach ($source as $category => $items) {
			foreach ($items as $item) {
				$validValues[] = $item['Value'];
			}
		}

		return $validValues;
	}

	/**
	 * @param array $properties
	 *
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function Field($properties = []): DBHTMLText
	{
		$source = $this->getSource();
		$options = [];

		if ($source) {
			foreach ($source as $category => $items) {
				$values = [];
				$odd = 0;

				foreach ($items as $item) {
					$itemID = $this->ID() . '_' . preg_replace('/[^a-zA-Z0-9]/', '', $item['Value']);
					$odd = ($odd + 1) % 2;
					$extraClass = $odd ? 'odd' : 'even';
					$extraClass .= ' val' . preg_replace('/[^a-zA-Z0-9\-_]/', '_', $item['Value']);

					$values[] = ArrayData::create(
						[
							'ID'          => $itemID,
							'Class'       => $extraClass,
							'Name'        => $this->name,
							'Value'       => $item['Value'],
							'Title'       => $item['WunderTitle'],
							'Description' => $item['WunderDesc'],
							'IconURL'     => $item['IconURL'],
							'isChecked'   => $item['Value'] == $this->value,
							'isDisabled'  => $this->disabled || in_array($item['Value'], $this->disabledItems, false),
						]
					);
				}

				$options[] = ArrayData::create(
					[
						'Title'  => Wunder::inst()->getTypeCategoryName($category),
						'Values' => ArrayList::create($values),
					]
				);
			}
		}

		$properties = array_merge(
			$properties,
			[
				'Options' => new ArrayList($options),
			]
		);

		return FormField::Field($properties);
	}
}
