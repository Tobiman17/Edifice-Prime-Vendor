<?php

namespace NoirAtelier\EdificePrime\Item\Gallery;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use Colymba\BulkUpload\BulkUploader;
use ReflectionException;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldButtonRow;
use SilverStripe\Forms\GridField\GridFieldConfig;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldToolbarHeader;
use SilverStripe\ORM\FieldType\DBHTMLText;
use Symbiote\GridFieldExtensions\GridFieldEditableColumns;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
use Symbiote\GridFieldExtensions\GridFieldTitleHeader;

/**
 * Class WunderGallery
 *
 * @property string $ShowTitleOption
 * @property string $ImageRatio
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Gallery\WunderGalleryItem[] WunderGalleryItems()
 */
class WunderGallery extends WunderItem
{
	public const SHOWTITLEOPTION_SHOWBOTH = 'ShowBoth';
	public const SHOWTITLEOPTION_ONLYONHOVER = 'OnlyOnHover';
	public const SHOWTITLEOPTION_ONLYLIGHTBOX = 'OnlyLightBox';
	public const SHOWTITLEOPTION_NEVER = 'Never';

	public const RATIO_SQUARE = 'square';
	public const RATIO_WIDE = 'wide';

	/**
	 * @var string
	 */
	private static string $table_name = 'WunderGallery';

	/**
	 * @var array
	 */
	private static array $db = [
		'ShowTitleOption' => "Enum('" .
			self::SHOWTITLEOPTION_SHOWBOTH . "," .
			self::SHOWTITLEOPTION_ONLYONHOVER . "," .
			self::SHOWTITLEOPTION_ONLYLIGHTBOX . "," .
			self::SHOWTITLEOPTION_NEVER . "')",
		'ImageRatio'      => 'Enum("' .
			self::RATIO_SQUARE . ',' .
			self::RATIO_WIDE . '", "' .
			self::RATIO_SQUARE . '")',
	];

	private static array $example_data = [
		'ShowTitleOption' => self::SHOWTITLEOPTION_SHOWBOTH,
		'ImageRatio'      => self::RATIO_WIDE,
	];

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderGalleryItems' => WunderGalleryItem::class,
	];

	private static array $cascade_deletes = [
		'WunderGalleryItems',
	];

	private static array $cascade_duplicates = [
		'WunderGalleryItems',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Title',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Galerie';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Galerien';

	private static string $wunder_type = 'Gallery';

	private static string $wunder_category = Wunder::CAT_IMAGES;

	private static string $wunder_description = 'Mehrere Bilder nebeneinander. (vergrößerbar)';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderGallery.png';

	/**
	 * @return DBHTMLText|null
	 */
	public function getWunderPreview(): ?DBHTMLText
	{
		$html = '';
		$items = $this->WunderGalleryItems();

		if (!$items) {
			return null;
		}

		foreach ($items as $item) {
			if ($item->Img() === null || !$item->Img()->exists()) {
				continue;
			}

			$imgURL = $item->Img()->Pad(80, 60, 'F7F7F7', 100)->URL;
			$html .= '<div style="float: left;
                                  margin-right: 8px;
                                  background-repeat: no-repeat;
                                  background-image: url(' . $imgURL . ');
                                  width: 80px;
                                  height: 60px;"></div>';
		}

		return DBHTMLText::create()->setValue($html);
	}

	/**
	 * @return array
	 */
	public function TitleOptionsText(): array
	{
		return [
			self::SHOWTITLEOPTION_SHOWBOTH     => 'Bildtitel bei Mousover und in Lightbox anzeigen',
			self::SHOWTITLEOPTION_ONLYONHOVER  => 'Bildtitel nur bei Mousover anzeigen',
			self::SHOWTITLEOPTION_ONLYLIGHTBOX => 'Bildtitel nur in Lightbox anzeigen',
			self::SHOWTITLEOPTION_NEVER        => 'Bildtitel nicht anzeigen',
		];
	}

	/**
	 * @return int
	 */
	public function getColWidth(): int
	{
		$count = $this->WunderGalleryItems()->count();
		if ($count === 0) {
			return 0;
		}

		if ($count > 4) {
			return 4;
		}

		return 12 / $count;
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
				$config = GridFieldConfig::create()
					->addComponent(new GridFieldButtonRow('before'))
					->addComponent(new GridFieldToolbarHeader())
					->addComponent(new GridFieldTitleHeader())
					->addComponent(new GridFieldEditableColumns())
					->addComponent(new GridFieldDeleteAction())
					->addComponent(new GridFieldOrderableRows('SortOrder'))
					->addComponent(new BulkUploader());

				$fields->addFieldsToTab(
					'Root.Main',
					[
						DropdownField::create('ShowTitleOption', 'Bildtitel Optionen', $this->TitleOptionsText()),
						DropdownField::create(
							'ImageRatio',
							'Bildformat',
							[
								self::RATIO_SQUARE => 'Quadratisch',
								self::RATIO_WIDE   => 'Breitformat',
							]
						),
						GridField::create(
							'WunderGalleryItems',
							'Bilder',
							$this->WunderGalleryItems(),
							$config
						),
					]
				);

				$fields->removeFieldFromTab('Root.Design', 'Color');
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\Gallery\WunderGallery
	 *         instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		for ($i = 1; $i <= 10; $i++) {
			$temp = WunderGalleryItem::create();
			$temp->SortOrder = $i;
			$temp->HolderID = $item->ID;
			$temp->ImgID = self::url2image("https://picsum.photos/1600/900.jpg?random=$i#.jpg")->ID;
			$temp->Title = "Gallery Image #$i";
			$temp->Description = self::getLoremIpsum(true);
			$temp->write();
		}

		return $item;
	}
}
