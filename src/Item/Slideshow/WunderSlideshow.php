<?php

namespace NoirAtelier\EdificePrime\Item\Slideshow;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use Colymba\BulkUpload\BulkUploader;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use SilverStripe\ORM\FieldType\DBHTMLText;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

/**
 * Class WunderSlideshow
 *
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Slideshow\WunderSlideshowItem[] WunderSlideshowItems()
 */
class WunderSlideshow extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderSlideshow';

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderSlideshowItems' => WunderSlideshowItem::class,
	];

	private static array $cascade_duplicates = [
		'WunderSlideshowItems',
	];

	private static array $cascade_deletes = [
		'WunderSlideshowItems',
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
	private static string $singular_name = 'Slideshow';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Slideshows';

	private static array $defaults = [
		'ElementWidth' => true,
	];

	private static string $wunder_type = 'Slideshow';

	private static string $wunder_category = Wunder::CAT_IMAGES;

	private static string $wunder_description = 'Großflächige Bilder als Slider.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderSlideshow.png';

	/**
	 * @return bool|\SilverStripe\ORM\FieldType\DBHTMLText|null
	 */
	public function getWunderPreview(): ?DBHTMLText
	{
		$html = '';
		$items = $this->WunderSlideshowItems();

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
                                  background-position: center left;
                                  background-image: url(' . $imgURL . ');
                                  width: 80px;
                                  height: 60px;"></div>';
		}

		return DBHTMLText::create()->setValue($html);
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
				$config = GridFieldConfig_RelationEditor::create(50);
				$config->addComponent(new GridFieldOrderableRows('SortOrder'));
				$config->addComponent(new BulkUploader());
				$config->removeComponentsByType(
					[
						GridFieldAddExistingAutocompleter::class,
						GridFieldFilterHeader::class,
						GridFieldSortableHeader::class,
					]
				);

				$gridField = GridField::create(
					'WunderSlideshowItems',
					'Slides',
					$this->WunderSlideshowItems(),
					$config
				);

				$fields->addFieldToTab('Root.Main', $gridField);
				$fields->removeByName(['PaddingBottom', 'PaddingTop', 'CustomTitle']);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return array
	 */
	public function getWunderItemCSS(): array
	{
		$styles = parent::getWunderItemCSS();

		$styles['padding'] = 0;

		return $styles;
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\Slideshow\WunderSlideshow
	 *         instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		for ($i = 1; $i <= 10; $i++) {
			$temp = WunderSlideshowItem::create();
			$temp->SortOrder = $i;
			$temp->HolderID = $item->ID;
			$temp->ImgID = self::url2image("https://picsum.photos/1600/900.jpg?random=$i#.jpg")->ID;
			$temp->Title = "Slideshow Image #$i";
			$temp->Description = self::getLoremIpsum(true);
			$temp->write();
		}

		return $item;
	}

	public function onBeforeWrite()
	{
		parent::onBeforeWrite();
		$this->PaddingBottom = 0;
		$this->PaddingTop = 0;
	}
}
