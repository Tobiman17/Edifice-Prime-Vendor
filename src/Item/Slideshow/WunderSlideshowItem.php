<?php

namespace NoirAtelier\EdificePrime\Item\Slideshow;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;

/**
 * Class WunderSlideshowItem
 *
 * @property int $SortOrder
 * @property string $Title
 * @property string $Description
 * @property int $HolderID
 * @property int $ImgID
 * @method \NoirAtelier\EdificePrime\Item\Slideshow\WunderSlideshow Holder()
 * @method \SilverStripe\Assets\Image Img()
 */
class WunderSlideshowItem extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderSlideshowItem';

	/**
	 * @var array
	 */
	private static array $db = [
		'SortOrder'   => DBInt::class,
		'Title'       => DBVarchar::class,
		'Description' => DBText::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Holder' => WunderSlideshow::class,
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
		'Thumbnail',
		'Title'       => 'Titel',
		'Description' => 'Beschreibung',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Bild';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Bilder';

	/**
	 * @var string
	 */
	private static string $default_sort = 'SortOrder ASC';

	/**
	 * @return string|\SilverStripe\Assets\Storage\AssetContainer
	 */
	public function getThumbnail()
	{
		if ($this->ImgID) {
			return $this->Img()->ScaleWidth(200);
		}

		return 'Kein Bild';
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->removeFieldsFromTab('Root.Main', ['SortOrder', 'HolderID']);

				$fields->addFieldsToTab(
					'Root.Main',
					[
						TextareaField::create('Title', 'Titel', $this->Title),
						TextareaField::create('Description', 'Beschreibung', $this->Description),
						UploadField::create('Img', 'Bild'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}
}
