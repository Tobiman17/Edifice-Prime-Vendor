<?php

namespace NoirAtelier\EdificePrime\Item;

use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\SiteConfig\SiteConfig;

/**
 * Class FooterLink
 *
 * @property int $SortOrder
 * @property int $HolderID
 * @property int $LinkedPageID
 * @method \SilverStripe\SiteConfig\SiteConfig Holder()
 * @method \SilverStripe\CMS\Model\SiteTree LinkedPage()
 */
class FooterLink extends DataObject
{

	/**
	 * @var string
	 */
	private static $table_name = 'FooterLink';

	/**
	 * @var array
	 */
	private static $db = [
		'SortOrder' => DBInt::class,
	];

	/**
	 * @var array
	 */
	private static $has_one = [
		'Holder'     => SiteConfig::class,
		'LinkedPage' => SiteTree::class,
	];

	/**
	 * @var array
	 */
	private static $summary_fields = [
		'LinkedPage.Title' => 'Seitenname',
	];

	/**
	 * @return \SilverStripe\Forms\FieldList
	 */
	public function getCMSFields()
	{
		$pages = DataObject::get('Page');
		$dropdown = DropdownField::create('LinkedPageID', 'Interner Link', $pages->map(), $this->LinkedPage()->ID)
			->setEmptyString('(Bitte auswählen)');

		return FieldList::create($dropdown);
	}
}
