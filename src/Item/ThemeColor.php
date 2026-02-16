<?php

namespace NoirAtelier\EdificePrime\Item;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\TabSet;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBHTMLText;
use TractorCow\Colorpicker\Color;
use TractorCow\Colorpicker\Forms\ColorField;

/**
 * Class ThemeColor
 *
 * @property string $Title
 * @property string $Color
 */
class ThemeColor extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'ThemeColor';

	/**
	 * @var array
	 */
	private static array $db = [
		'Title' => 'HTMLText',
		'Color' => Color::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Title'        => 'Titel',
		'ColorPreview' => 'Farbe',
	];
	private static array $default_records = [
		['Title' => 'Schwarz', 'Color' => '000000',],
		['Title' => 'Weiß', 'Color' => 'FFFFFF',],
		['Title' => 'Hellgrau', 'Color' => 'DEDEDE',],
		['Title' => 'Dunkelgrau', 'Color' => '666666',],
	];

	/**
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText
	 */
	public function getColorPreview(): DBHTMLText
	{
		$obj = DBHTMLText::create();
		$html = sprintf('<div class="gridfield-color-preview" style="background:#%s"></div>', $this->Color);
		$obj->setValue($html);

		return $obj;
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 */
	public function getCMSFields(): FieldList
	{
		return FieldList::create(
			TabSet::create(
				'Root',
				Tab::create(
					'Main',
					TextField::create('Title', 'Titel', $this->Title),
					ColorField::create('Color', 'Farbe', $this->Color)
						->setDescription('Die Farbe MUSS als 6-stelliger HEX-Code angegeben werden!')
				)
			)
		);
	}

	/**
	 * Sets and writes this DataObject at a glance. Also sets the has_many on CurrentSiteConfig
	 *
	 * @param string $title Name of the Color
	 * @param string $color Color Code (without #)
	 * @param bool $write   Optional (defaults to true)
	 *
	 * @return \NoirAtelier\EdificePrime\Item\ThemeColor
	 */
	public function set(string $title, string $color, bool $write = true): ThemeColor
	{
		$this->Title = $title;
		$this->Color = $color;

		if ($write) {
			$this->write();
		}

		return $this;
	}
}
