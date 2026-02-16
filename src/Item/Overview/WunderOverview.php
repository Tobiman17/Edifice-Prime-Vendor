<?php

namespace NoirAtelier\EdificePrime\Item\Overview;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use SilverStripe\Assets\Image;
use SilverStripe\Assets\Storage\AssetContainer;
use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Controller;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TreeDropdownField;
use SilverStripe\ORM\ArrayList;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\View\ArrayData;

/**
 * Class WunderOverview
 *
 * @property string $Alignment
 * @property string $LinkHandling
 * @property string $ImageRatio
 * @property int $OverviewPageID
 * @method \SilverStripe\CMS\Model\SiteTree OverviewPage()
 */
class WunderOverview extends WunderItem
{
	public const ALIGNMENT_LEFT = 'left';
	public const ALIGNMENT_RIGHT = 'right';
	public const ALIGNMENT_CENTER = 'center';

	public const LINK_SELF = '_self';
	public const LINK_BLANK = '_blank';

	public const RATIO_SQUARE = 'square';
	public const RATIO_WIDE = 'wide';

	private static string $table_name = 'WunderOverview';

	private static array $db = [
		'Alignment'    => 'Enum("' .
			self::ALIGNMENT_LEFT . ',' .
			self::ALIGNMENT_RIGHT . ',' .
			self::ALIGNMENT_CENTER . '", "' .
			self::ALIGNMENT_CENTER . '")',
		'LinkHandling' => 'Enum("' . self::LINK_SELF . ',' . self::LINK_BLANK . '", "' . self::LINK_SELF . '")',
		'ImageRatio'   => 'Enum("' . self::RATIO_SQUARE . ',' . self::RATIO_WIDE . '", "' . self::RATIO_SQUARE . '")',
	];

	private static array $example_data = [
		'Alignment'    => self::ALIGNMENT_CENTER,
		'LinkHandling' => self::LINK_SELF,
		'ImageRatio'   => self::RATIO_SQUARE,
	];

	private static array $has_one = [
		'OverviewPage' => SiteTree::class,
	];

	private static array $summary_fields = [
		'Thumbnail'     => 'Vorschau',
		'WunderPreview' => 'Inhalt',
	];

	private static string $singular_name = 'Overview';

	private static string $plural_name = 'Overviews';

	private static string $wunder_type = 'Overview';

	private static string $wunder_category = Wunder::CAT_TEASER;

	private static string $wunder_description = 'Zum Verlinken von Unterseiten einer bestimmten Seite.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderOverview.png';

	/**
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText|null
	 */
	public function getWunderPreview(): ?DBHTMLText
	{
		$obj = DBHTMLText::create();
		$html = '';
		$i = 0;

		$items = $this->getTeaserItems();

		if (!$items) {
			return null;
		}

		/** @var ArrayData $item */
		foreach ($items as $item) {
			if (($image = $item->Image) && $image instanceof Image) {
				$content = $image->FitMax(100, 100);
			} else {
				$content = $item->Title;
			}
			$html .= '<div style="float: left;margin-right: 8px">' .
				$content .
				'</div>';

			if ($i > 2) {
				break;
			}
			$i++;
		}
		$obj->setValue($html);

		return $obj;
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 * @throws \ReflectionException
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->addFieldsToTab(
					'Root.Main',
					[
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
						DropdownField::create(
							'ImageRatio',
							'Bildformat',
							[
								self::RATIO_SQUARE => 'Quadratisch',
								self::RATIO_WIDE   => 'Breitformat',
							]
						),
						TreeDropdownField::create('OverviewPageID', 'Overview Seite', SiteTree::class)
							->setDescription(
								_t(
									'WunderOverview.OverviewPageIdInfo',
									'Die Unterseiten dieser Seite werden als Teaser angezeigt.'
								)
							),
					]
				);
				$this->getTeaserItems();
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return \SilverStripe\ORM\ArrayList
	 */
	public function getTeaserItems(): ArrayList
	{
		if (!$this->OverviewPageID || !$this->OverviewPage() instanceof SiteTree) {
			return ArrayList::create();
		}

		$currentController = Controller::curr();
		$children = $this->OverviewPage()->AllChildren();

		if ($currentController instanceof ContentController) {
			$children = $children->filter('ID:not', $currentController->ID);
		}

		$children = $children->filter('ShowInSearch', true);

		$items = [];
		/** @var \Page $child */
		foreach ($children as $child) {
			$items[] = ArrayData::create(
				[
					'Image'              => $this->getResizedImage($child->DefaultImage()),
					'Title'              => $child->Title,
					'Description'        => $child->DefaultText,
					'LinkAttributesHTML' => DBHTMLText::create()->setValue(
						'target="' . $this->LinkHandling . '" href="' . $child->Link() . '"'
					),
					'Object'             => $child,
				]
			);
		}

		return ArrayList::create($items);
	}

	/**
	 * @param \SilverStripe\Assets\Image|null $image
	 *
	 * @return \SilverStripe\Assets\Storage\AssetContainer|null
	 */
	public function getResizedImage(?Image $image): ?AssetContainer
	{
		if (
			$image !== null &&
			$image->exists()
		) {
			if ($this->ImageRatio === self::RATIO_SQUARE) {
				return $image->FillMax(800, 800);
			}

			if ($this->ImageRatio === self::RATIO_WIDE) {
				return $image->FillMax(800, 480);
			}
		}

		return null;
	}

	/**
	 * @return int
	 */
	public function getTotalItems(): int
	{
		return $this->getTeaserItems()->count();
	}

	/**
	 * @return void
	 */
	public function onBeforeWrite(): void
	{
		parent::onBeforeWrite();
	}

	/**
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return static|null
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): ?self
	{
		/** @var self $example */
		$example = parent::createExample($holder);
		$example->OverviewPageID = $holder->ID;
		$example->write();

		return $example;
	}
}
