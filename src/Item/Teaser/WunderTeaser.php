<?php

namespace NoirAtelier\EdificePrime\Item\Teaser;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use Colymba\BulkUpload\BulkUploader;
use ReflectionException;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use SilverStripe\ORM\FieldType\DBHTMLText;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
use UncleCheese\DisplayLogic\Forms\Wrapper;

/**
 * Class WunderTeaser
 *
 * @property string $Alignment
 * @property string $MediaType
 * @property string $LinkHandling
 * @property string $ImageRatio
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Teaser\WunderTeaserItem[] WunderTeaserItems()
 */
class WunderTeaser extends WunderItem
{
	public const ALIGNMENT_LEFT = 'left';
	public const ALIGNMENT_RIGHT = 'right';
	public const ALIGNMENT_CENTER = 'center';

	public const MEDIATYPE_ICON = 'icon';
	public const MEDIATYPE_IMAGE = 'image';

	public const LINK_SELF = '_self';
	public const LINK_BLANK = '_blank';

	public const RATIO_SQUARE = 'square';
	public const RATIO_WIDE = 'wide';

	/**
	 * @var string
	 */
	private static string $table_name = 'WunderTeaser';

	/**
	 * @var array
	 */
	private static array $db = [
		'Alignment'    => 'Enum("' .
			self::ALIGNMENT_LEFT . ',' .
			self::ALIGNMENT_RIGHT . ',' .
			self::ALIGNMENT_CENTER . '", "' .
			self::ALIGNMENT_CENTER . '")',
		'MediaType'    => 'Enum("' .
			self::MEDIATYPE_ICON . ',' .
			self::MEDIATYPE_IMAGE . '", "' .
			self::MEDIATYPE_IMAGE . '")',
		'LinkHandling' => 'Enum("' . self::LINK_SELF . ',' . self::LINK_BLANK . '", "' . self::LINK_SELF . '")',
		'ImageRatio'   => 'Enum("' . self::RATIO_SQUARE . ',' . self::RATIO_WIDE . '", "' . self::RATIO_SQUARE . '")',
	];

	private static array $example_data = [
		'Alignment'    => self::ALIGNMENT_CENTER,
		'MediaType'    => self::MEDIATYPE_IMAGE,
		'LinkHandling' => self::LINK_SELF,
		'ImageRatio'   => self::RATIO_SQUARE,
	];

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderTeaserItems' => WunderTeaserItem::class,
	];

	/**
	 * @var array
	 */
	private static array $cascade_deletes = [
		'WunderTeaserItems',
	];

	private static array $cascade_duplicates = [
		'WunderTeaserItems',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Thumbnail'     => 'Vorschau',
		'WunderPreview' => 'Inhalt',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Teaser';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Teaser';

	private static string $wunder_type = 'Teaser';

	private static string $wunder_category = Wunder::CAT_TEASER;

	private static string $wunder_description = 'Zum Verlinken von diversen Inhalten.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderTeaser.png';

	/**
	 * @return bool|DBHTMLText|null
	 */
	public function getWunderPreview(): ?DBHTMLText
	{
		$obj = DBHTMLText::create();
		$html = '';
		$i = 0;

		$items = $this->WunderTeaserItems()->sort('SortOrder ASC');

		if (!$items) {
			return null;
		}
		/** @var WunderTeaserItem $item */
		foreach ($items as $item) {
			$html .= '<div style = "
                      float: left;
                      margin-right: 8px;
                      width: 100px;
                      height: 100px;">' . $item->getThumbnail() . '</div>';

			if ($i > 2) {
				break;
			}
			$i++;
		}
		$obj->setValue($html);

		return $obj;
	}

	/**
	 * @return FieldList
	 * @throws ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$config = GridFieldConfig_RelationEditor::create(50);
				$config->addComponent(new GridFieldOrderableRows('SortOrder'));
				$config->removeComponentsByType(
					[
						GridFieldAddExistingAutocompleter::class,
						GridFieldFilterHeader::class,
						GridFieldSortableHeader::class,
					]
				);

				if ($this->MediaType === self::MEDIATYPE_IMAGE) {
					$config->addComponent(new BulkUploader());
				}

				$fields->addFieldsToTab(
					'Root.Main',
					[
						DropdownField::create(
							'MediaType',
							'Typ',
							[
								self::MEDIATYPE_ICON  => 'Icons',
								self::MEDIATYPE_IMAGE => 'Bilder',
							]
						),
						DropdownField::create(
							'LinkHandling',
							'Links',
							[
								self::LINK_BLANK => 'In neuem Tab öffnen',
								self::LINK_SELF  => 'Im selben Tab öffnen',
							]
						),
						DropdownField::create(
							'Alignment',
							'Textausrichtung',
							[
								self::ALIGNMENT_LEFT   => 'Linksbündig',
								self::ALIGNMENT_RIGHT  => 'Rechtsbündig',
								self::ALIGNMENT_CENTER => 'Zentriert',
							]
						),
						GridField::create('WunderTeaserItems', 'Teaser', $this->WunderTeaserItems(), $config),
					]
				);

				$fields->addFieldToTab(
					'Root.Main',
					Wrapper::create(
						DropdownField::create(
							'ImageRatio',
							'Bildformat',
							[
								self::RATIO_SQUARE => 'Quadratisch',
								self::RATIO_WIDE   => 'Breitformat',
							]
						)
					)->displayIf('MediaType')->isEqualTo(self::MEDIATYPE_IMAGE)->end(),
					'LinkHandling'
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return static|null
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		for ($i = 1; $i <= 6; $i++) {
			$temp = WunderTeaserItem::create();
			$temp->HolderID = $item->ID;
			$temp->SortOrder = $i;
			$temp->Title = "Teaser #$i";
			$temp->TitleThin = "Teaser Sub #$i";
			$temp->Description = self::getLoremIpsum();
			$temp->ImgID = self::url2image("https://picsum.photos/1600/900.jpg?random=$i#.jpg")->ID;
			$temp->write();
		}

		return $item;
	}
}
