<?php

namespace NoirAtelier\EdificePrime\Item;

use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\TabSet;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;

/**
 * Class HeadingOptions
 *
 * @property string $Title
 * @property string $CustomCss
 * @property string $Heading
 * @property string $Transform
 * @property string $Font
 * @property float $FontSize
 */
class HeadingOption extends DataObject
{
	public const H1 = 1;
	public const H2 = 2;
	public const H3 = 3;
	public const H4 = 4;
	public const H5 = 5;
	public const H6 = 6;
	public const NONE = 0;

	public const TT_UPPERCASE = 1;
	public const TT_LOWERCASE = 2;
	public const TT_CAPITALIZE = 3;
	public const TT_NONE = 0;

	/**
	 * @var string
	 */
	private static string $table_name = 'HeadingOption';
	private static string $singular_name = 'Schriftvorlage';
	private static string $plural_name = 'Schriftvorlagen';

	/**
	 * @var array
	 */
	private static array $db = [
		'Title'     => DBVarchar::class,
		'CustomCss' => DBText::class,
		'Heading'   => 'Enum("' .
			self::H1 . ',' .
			self::H2 . ',' .
			self::H3 . ',' .
			self::H4 . ',' .
			self::H5 . ',' .
			self::H6 . ',' .
			self::NONE . '", "' .
			self::NONE . '")',
		'Transform' => 'Enum("' .
			self::TT_UPPERCASE . ',' .
			self::TT_LOWERCASE . ',' .
			self::TT_CAPITALIZE . ',' .
			self::TT_NONE . '", "' .
			self::TT_NONE . '")',
		'Font'      => DBVarchar::class,
		'FontSize'  => 'Decimal(5,3,1)',
	];

	/**
	 * @var array|string[]
	 */
	private static array $fonts = [
		'sans-serif',
		'serif',
	];
	private static array $defaults = [
		'FontSize' => 1,
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Title'        => 'Titel',
		'StylePreview' => 'Design',
		'Heading'      => 'Überschrift Tiefe',
	];

	/**
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText
	 */
	public function getStylePreview(): DBHTMLText
	{
		return DBHTMLText::create()->setValue('<div style="' . $this->getStyle() . ';margin:5px 0">Lorem Ipsum</div>');
	}

	/**
	 * @return array
	 */
	public function getStyleData(): array
	{
		$style = [];

		foreach (explode("\n", $this->CustomCss) as $line) {
			if (preg_match('/^([^:]+): ?([^;]+);$/', trim($line), $matches)) {
				$style[$matches[1]] = $matches[2];
			}
		}

		switch ($this->Transform) {
			case self::TT_CAPITALIZE:
				$style['text-transform'] = 'capitalize';
				break;
			case self::TT_LOWERCASE:
				$style['text-transform'] = 'lowercase';
				break;
			case self::TT_UPPERCASE:
				$style['text-transform'] = 'uppercase';
				break;
			default:
				break;
		}

		if ($this->Font) {
			$style['font-family'] = $this->Font;
		}

		if ($this->FontSize) {
			$style['font-size'] = $this->FontSize . 'rem';
		}

		return $style;
	}

	public function getTag(): string
	{
		switch ($this->Heading) {
			case self::H1:
			case self::H2:
			case self::H3:
			case self::H4:
			case self::H5:
			case self::H6:
				return 'h' . $this->Heading;
			default:
				return 'div';
		}
	}

	/**
	 * @return string
	 */
	public function getStyle(): string
	{
		$collatedStyles = '';
		foreach ($this->getStyleData() as $key => $val) {
			$collatedStyles .= $key . ': ' . $val . ';';
		}

		return $collatedStyles;
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 */
	public function getCMSFields(): FieldList
	{
		$fonts = self::config()->get('fonts');
		$fonts = array_combine($fonts, $fonts);
		$fonts[''] = 'Standard';

		$fields = FieldList::create(
			TabSet::create(
				'Root',
				Tab::create(
					'Main',
					TextField::create('Title', 'Titel', $this->Title),
					NumericField::create('FontSize', 'Schriftgröße', $this->FontSize)
						->setDescription('in rem (1rem = Schriftgröße auf body in px - default=16px)')
						->setScale(3),
					DropdownField::create('Font', 'Schriftart', $fonts),
					DropdownField::create(
						'Transform',
						'Schrift-Transformation',
						[
							self::TT_NONE       => 'Keine',
							self::TT_UPPERCASE  => 'GROßBUCHSTABEN',
							self::TT_LOWERCASE  => 'kleinbuchstaben',
							self::TT_CAPITALIZE => 'Großschreiben',
						]
					),
					DropdownField::create(
						'Heading',
						'Überschrift Tiefe für SEO',
						[
							self::H1   => 'Überschrift 1',
							self::H2   => 'Überschrift 2',
							self::H3   => 'Überschrift 3',
							self::H4   => 'Überschrift 4',
							self::H5   => 'Überschrift 5',
							self::H6   => 'Überschrift 6',
							self::NONE => 'Keine',
						]
					),
					TextareaField::create('CustomCss', 'Eigener CSS Code')
						->setDescription(
							'Hier ist nur CSS-Code erlaubt! (Regeln: Keine Klassen, nur Properties ' .
							'- Jede Property darf nur 1x vorkommen - Eine Property pro Zeile)'
						),
				)
			)
		);
		
		$this->extend('updateCMSFields', $fields);
		
		return $fields;
	}

	/**
	 *
	 */
	protected function onBeforeWrite(): void
	{
		parent::onBeforeWrite();

		$this->CustomCss = str_replace(['{', '}'], '', $this->CustomCss);
	}
}
