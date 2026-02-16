<?php

namespace NoirAtelier\EdificePrime\Item\Gallery;

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Assets\Storage\AssetContainer;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;
use SilverStripe\View\ViewableData;

/**
 * Class WunderGalleryItem
 *
 * @property bool $bigIMG
 * @property int $SortOrder
 * @property string $Title
 * @property string $Description
 * @property int $HolderID
 * @property int $ImgID
 * @method \NoirAtelier\EdificePrime\Item\Gallery\WunderGallery Holder()
 * @method \SilverStripe\Assets\Image Img()
 * @mixin \NoirAtelier\App\Extension\WunderGalleryItemExtension
 */
class WunderGalleryItem extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderGalleryItem';

	/**
	 * @var array
	 */
	private static array $db = [
		'SortOrder'   => DBInt::class,
		'Title'       => DBVarchar::class,
		'Description' => DBVarchar::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Holder' => WunderGallery::class,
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
	 * @var string
	 */
	private static string $singular_name = 'Bild';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Bilder';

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
	private static string $default_sort = 'SortOrder ASC';

	/**
	 * @return \SilverStripe\View\ViewableData
	 */
	public function getThumbnail(): ViewableData
	{
		if ($this->Img() && $this->Img()->exists()) {
			return $this->Img()->ResizedImage(80, 60);
		}

		return DBHTMLText::create()->setValue('Kein Bild');
	}

	/**
	 * @return \SilverStripe\Assets\Storage\AssetContainer|null
	 */
	public function getResizedImage(): ?AssetContainer
	{
		if (
			$this->Img() !== null &&
			$this->Img()->exists()
		) {
			if ($this->Holder()->ImageRatio === WunderGallery::RATIO_SQUARE) {
				return $this->Img()->FillMax(800, 800);
			}

			if ($this->Holder()->ImageRatio === WunderGallery::RATIO_WIDE) {
				return $this->Img()->FillMax(800, 450);
			}
		}

		return null;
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
						TextField::create('Title', 'Titel', $this->Title),
						TextareaField::create('Description', 'Beschreibung', $this->Description),
						UploadField::create('Img', 'Bild hochladen'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	protected function onBeforeWrite()
	{
		parent::onBeforeWrite();

		if (empty($this->Title) && $this->Img() && $this->Img()->exists()) {
			$this->Title = $this->Img()->getTitle();
		}
	}
}
