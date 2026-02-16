<?php

namespace NoirAtelier\EdificePrime\Item\LogoSlider;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use Colymba\BulkUpload\BulkUploader;
use ReflectionException;
use SilverStripe\Assets\Image;
use SilverStripe\CMS\Model\SiteTree;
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
 * Class WunderLogoSlider
 *
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\LogoSlider\WunderLogoSliderItem[] WunderLogoSliderItems()
 */
class WunderLogoSlider extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderLogoSlider';

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderLogoSliderItems' => WunderLogoSliderItem::class,
	];

	/**
	 * @var array
	 */
	private static array $cascade_deletes = [
		'WunderLogoSliderItems',
	];
	/**
	 * @var array
	 */
	private static array $cascade_duplicates = [
		'WunderLogoSliderItems',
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
	private static string $singular_name = 'Logo-Slider';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Logo-Slider';

	private static string $wunder_type = 'LogoSlider';

	private static string $wunder_category = Wunder::CAT_IMAGES;

	private static string $wunder_description = 'Zur Darstellung von Referenzen / Kundenlogos / Partnerlogos.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderLogoSlider.png';

	/**
	 * @return bool|DBHTMLText|null
	 */
	public function getWunderPreview(): ?DBHTMLText
	{
		$html = '';
		$items = $this->WunderLogoSliderItems();

		if (!$items) {
			return null;
		}

		foreach ($items as $item) {
			if ($item->Img() === null || !$item->Img()->exists()) {
				continue;
			}
			/** @var Image $img */
			$img = $item->Img()->FitMax(80, 60);
			$imgURL = $img->getAbsoluteURL();
			$html .= '<div class="transparent-png" style="margin-right: 8px;padding: 1rem"><div style="
                                  background-repeat: no-repeat;
                                  background-position: center;
                                  background-image: url(' . $imgURL . ');
                                  width: ' . $img->getWidth() . 'px;
                                  height: ' . $img->getHeight() . 'px;"></div></div>';
		}

		return DBHTMLText::create()->setValue($html);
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

				$fields->addFieldToTab(
					'Root.Main',
					GridField::create(
						'WunderLogoSliderItems',
						'Logos',
						$this->WunderLogoSliderItems(),
						$config
					)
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
	 * @return \NoirAtelier\EdificePrime\WunderLogoSlider instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var \NoirAtelier\EdificePrime\WunderLogoSlider $item */
		$item = parent::createExample($holder);

		for ($i = 1; $i <= 10; $i++) {
			$temp = WunderLogoSliderItem::create();
			$temp->SortOrder = $i;
			$temp->HolderID = $item->ID;
			$temp->ImgID = self::url2image("https://picsum.photos/1600/900.jpg?random=$i#.jpg")->ID;
			$temp->write();
		}

		return $item;
	}
}
