<?php

namespace NoirAtelier\EdificePrime\Item\Divider;

use NoirAtelier\EdificePrime\Field\RangeField;
use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use SilverStripe\Forms\FieldList;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;

/**
 * Class WunderDivider
 *
 * @property int $Space
 */
class WunderDivider extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderDivider';

	/**
	 * @var array
	 */
	private static array $db = [
		'Space' => DBInt::class,
	];

	/**
	 * @var array
	 */
	private static array $example_data = [
		'Space' => 100,
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Space' => 'Abstand',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Abstandhalter';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Abstandhalter';

	private static string $wunder_type = 'Divider';

	private static string $wunder_category = Wunder::CAT_CONTENT;

	private static string $wunder_description = 'Definiert den Abstand zwischen zwei Elementen in Pixel.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderDivider.png';

	/**
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText
	 */
	public function getWunderPreview(): DBHTMLText
	{
		return DBHTMLText::create()->setValue(
			'<span style="font-size:3em"><i class="fas fa-arrows-alt-v"></i> ' . ($this->Space) . 'px</span>'
		);
	}

	/**
	 * @return array
	 */
	public function getWunderItemCSS(): array
	{
		$css = parent::getWunderItemCSS();

		$css['width'] = '100%';
		$css['height'] = $this->Space . 'px';
		$css['padding-top'] = '0';
		$css['padding-bottom'] = '0';

		return $css;
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 * @throws \ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->addFieldToTab(
					'Root.Main',
					RangeField::create('Space', 'Abstand (in Pixel)', 0, 0, 1000)
						->setFormat('px', 0)
						->setShowPips(false)
						->setStep(10)
				);

				$fields->removeFieldsFromTab('Root.Design', ['PaddingTop', 'PaddingBottom']);
			}
		);

		return parent::getCMSFields();
	}
}
