<?php

namespace NoirAtelier\EdificePrime\Extension;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Item\WunderItemHolder;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Director;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\ToggleCompositeField;
use SilverStripe\Core\Extension;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\View\Requirements;

/**
 * Class PageExtension
 * Class PageExtension
 *
 * @property \Page|\NoirAtelier\EdificePrime\Extension\PageExtension $owner
 * @property string $DefaultText
 * @property int $DefaultImageID
 * @method \SilverStripe\Assets\Image DefaultImage()
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\WunderItem[] WunderItems()
 */
class PageExtension extends Extension
{
	/**
	 * @var array
	 */
	private static array $db = [
		'DefaultText' => DBText::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'DefaultImage' => Image::class,
	];

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderItems' => WunderItem::class,
	];

	/**
	 * @var array
	 */
	private static array $cascade_deletes = [];

	/**
	 * @var array
	 */
	private static array $cascade_duplicates = [
		'WunderItems',
		'DefaultImage',
	];

	/**
	 * ContentController init() Hook
	 */
	public function contentcontrollerInit(): void
	{
		$wunderItemCSS = $this->collateWunderItemCSS($this->getOwner()->WunderItems());

		foreach (WunderItemHolder::get() as $wunderItemHolder) {
			/** @var WunderItemHolder $wunderItemHolder */
			$wunderItemCSS .= $this->collateWunderItemCSS($wunderItemHolder->WunderItems());
		}

		Requirements::customCSS($wunderItemCSS);
	}

	/**
	 * @param WunderItem[]|\SilverStripe\ORM\DataList $wunderItems Something loopable containing WunderItems
	 *
	 * @return string
	 */
	private function collateWunderItemCSS($wunderItems): string
	{
		$collated = '';
		foreach ($wunderItems as $wunderItem) {
			$collated .= $wunderItem->getWunderItemCollatedCSS() . "\n";
		}

		if (!Director::isDev()) {
			$collated = preg_replace("/[\r\n\t]/", '', $collated);
		}

		return $collated;
	}

	/**
	 * @param \SilverStripe\Forms\FieldList $fields
	 *
	 * @return \SilverStripe\Forms\FieldList|void
	 */
	public function updateCMSFields(FieldList $fields)
	{
		$fields->removeFieldFromTab('Root.Main', 'MenuTitle');
		$fields->removeFieldFromTab('Root.Main', 'Metadata');
		$fields->removeFieldFromTab('Root.Main', 'Content');

        $fields->addFieldsToTab(
            'Root.Seitenbeschreibung',
            [
                TextareaField::create('DefaultText', 'Seitenbeschreibung')
                    ->setDescription('Seitenbeschreibung wird (wenn im Tab "SEO" nicht anders definiert)' .
                        ' als Vorschautext bei Google und Facebook verwendet.'),
                UploadField::create('DefaultImage', 'Vorschaubild')
                    ->setDescription('Vorschaubild wird (wenn im Tab "SEO" nicht anders definiert)' .
                        ' als Vorschaubild bei Facebook verwendet.'),
            ]
        );

		$fields->addFieldToTab(
			'Root.Main',
			WunderItem::getWunderItemGridField(
				'WunderItems',
				'Elemente',
				$this->getOwner()->WunderItems(),
				true
			)
		);

		if ($this->getOwner()->URLSegment === 'home') {
			$fields->dataFieldByName('URLSegment')
				->setName('DisplayURLSegment')
				->setReadonly(true);
		}

		return $fields;
	}

	/**
	 * @param \SilverStripe\Forms\FieldList $fields
	 */
	public function afterUpdateCMSFields(FieldList $fields): void
	{
		$tabsToMoveToSEO = [
			'MetaTags' => 'Root',
			'Sitemap'  => 'Root',
			'Schema'   => 'Root',
		];

		foreach ($tabsToMoveToSEO as $fieldName => $tabName) {
			/** @var \SilverStripe\Forms\Tab $temp */
			if ($temp = $fields->fieldByName($tabName . '.' . $fieldName)) {
				$fields->removeFieldFromTab($tabName, $fieldName);
				$fields->addFieldToTab(
					'Root.SEO',
					ToggleCompositeField::create($fieldName, $fieldName, $temp->Fields())
				);
			}
		}
	}

	/**
	 * @param FieldList $fields
	 */
	public function updateSettingsFields(&$fields): void
	{
		$fields->removeByName('ParentTypeParentID');
		$fields->removebyName('CanViewType');
		$fields->removeByName('ViewerGroups');
		$fields->removebyName('CanEditType');
		$fields->removebyName('CanEditType');
		$fields->removeByName('EditorGroups');
	}

	/**
	 * @return bool
	 */
	public function isHome(): bool
	{
		return $this->getOwner()->URLSegment === 'home';
	}

	/**
	 * @return \SilverStripe\CMS\Model\SiteTree
	 */
	public function getHomePage(): SiteTree
	{
		return SiteTree::get_by_link('/');
	}

	public function onBeforeWrite(): void
	{
		parent::onBeforeWrite();

		if (
			(empty($this->owner->SocialImageID) && !empty($this->owner->DefaultImageID)) ||
			(
				$this->owner->isChanged('DefaultImageID') &&
				isset($this->owner->getChangedFields()['DefaultImageID']['before']) &&
				$this->owner->getChangedFields()['DefaultImageID']['before'] === $this->owner->SocialImageID
			)
		) {
			$this->owner->SocialImageID = $this->owner->DefaultImageID;
		}

		if (
			(empty($this->owner->MetaDescription) && !empty($this->owner->DefaultText)) ||
			(
				$this->owner->isChanged('DefaultText') &&
				isset($this->owner->getChangedFields()['DefaultText']['before']) &&
				$this->owner->getChangedFields()['DefaultText']['before'] === $this->owner->MetaDescription
			)
		) {
			$this->owner->MetaDescription = $this->owner->DefaultText;
		}
	}
}
