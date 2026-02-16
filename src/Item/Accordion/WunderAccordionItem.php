<?php

namespace NoirAtelier\EdificePrime\Item\Accordion;

use NoirAtelier\EdificePrime\Field\SwitchField;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;

/**
 * Class WunderAccordionItem
 *
 * @property int $SortOrder
 * @property string $Title
 * @property string $Description
 * @property bool $Open
 * @property int $HolderID
 * @property int $ImgID
 * @method \NoirAtelier\EdificePrime\Item\Accordion\WunderAccordion Holder()
 * @method \SilverStripe\Assets\Image Img()
 */
class WunderAccordionItem extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderAccordionItem';

	/**
	 * @var array
	 */
	private static array $db = [
		'SortOrder'   => DBInt::class,
		'Title'       => DBVarchar::class,
		'Description' => 'HTMLText',
		'Open'        => DBBoolean::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Holder' => WunderAccordion::class,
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
		'Title'                => 'Titel',
		'WunderPreviewContent' => 'Inhalt',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Element';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Elemente';

	/**
	 * @var string
	 */
	private static string $default_sort = 'SortOrder ASC';

	/**
	 * @return string
	 */
	public function getWunderPreviewContent(): string
	{
		return substr(strip_tags($this->Description), 0, 200);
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
						HTMLEditorField::create('Description', 'Beschreibung', $this->Description),
						UploadField::create('Img', 'Bild hochladen'),
						SwitchField::create('Open', 'Geöffnet anzeigen?', $this->Open)
							->setRightTitle('Geöffnet anzeigen?'),
					]
				);
			}
		);

		return parent::getCMSFields();
	}
}
