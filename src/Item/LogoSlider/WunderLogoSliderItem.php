<?php

namespace NoirAtelier\EdificePrime\Item\LogoSlider;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;

/**
 * Class WunderLogoSliderItem
 *
 * @property int $SortOrder
 * @property string $ExternalLink
 * @property int $HolderID
 * @property int $ImgID
 * @method \NoirAtelier\EdificePrime\Item\LogoSlider\WunderLogoSlider Holder()
 * @method \SilverStripe\Assets\Image Img()
 */
class WunderLogoSliderItem extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderLogoSliderItem';

	/**
	 * @var array
	 */
	private static array $db = [
		'SortOrder'    => DBInt::class,
		'ExternalLink' => DBVarchar::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Holder' => WunderLogoSlider::class,
		'Img'    => Image::class,
	];

	/**
	 * @var array
	 */
	private static array $owns = [
		'Img',
	];

	private static array $cascade_duplicates = [
		'Img',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Thumbnail'    => 'Logo',
		'ExternalLink' => 'Externer Link (inkl. http(s)://)',
	];

	private static array $casting = [
		'Thumbnail' => 'HTMLText',
	];

	private static string $default_sort = 'SortOrder ASC';

	/**
	 * @return string|\SilverStripe\Assets\Storage\AssetContainer
	 */
	public function getThumbnail()
	{
		if ($this->ImgID) {
			return $this->Img()->FitMax(400, 100);
		}

		return 'Kein Bild';
	}

	/**
	 * @var string
	 */
	private static string $singular_name = 'Logo';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Logos';

	/**
	 * @return \SilverStripe\Forms\FieldList
	 */
	public function getCMSFields()
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->removeFieldsFromTab('Root.Main', ['SortOrder', 'HolderID']);

				$fields->addFieldsToTab(
					'Root.Main',
					[
						TextField::create('ExternalLink', 'Link (inkl. http(s)://)', $this->ExternalLink),
						UploadField::create('Img', 'Bild hochladen'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}
}
