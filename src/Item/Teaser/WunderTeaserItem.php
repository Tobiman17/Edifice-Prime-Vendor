<?php

namespace NoirAtelier\EdificePrime\Item\Teaser;

use NoirAtelier\EdificePrime\Field\IconDropdownField;
use Psr\SimpleCache\CacheInterface;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\Assets\Storage\AssetContainer;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TreeDropdownField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;
use SilverStripe\View\Requirements;
use UncleCheese\DisplayLogic\Forms\Wrapper;

/**
 * Class WunderTeaserItem
 *
 * @property int $SortOrder
 * @property string $Title
 * @property string $TitleThin
 * @property string $ExternalLink
 * @property string $Description
 * @property string $LinkType
 * @property string $IconClass
 * @property int $HolderID
 * @property int $ImgID
 * @property int $LinkedPageID
 * @property int $FileID
 * @method \NoirAtelier\EdificePrime\Item\Teaser\WunderTeaser Holder()
 * @method \SilverStripe\Assets\Image Img()
 * @method \SilverStripe\CMS\Model\SiteTree LinkedPage()
 * @method \SilverStripe\Assets\File File()
 */
class WunderTeaserItem extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderTeaserItem';

	/**
	 * @var array
	 */
	private static array $db = [
		'SortOrder'    => DBInt::class,
		'Title'        => DBVarchar::class,
		'TitleThin'    => DBVarchar::class,
		'ExternalLink' => DBVarchar::class,
		'Description'  => 'HTMLText',
		'LinkType'     => 'Enum("null,internal,external,file", "null")',
		'IconClass'    => DBVarchar::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Holder'     => WunderTeaser::class,
		'Img'        => Image::class,
		'LinkedPage' => SiteTree::class,
		'File'       => File::class,
	];

	/**
	 * @var array
	 */
	private static array $owns = [
		'Img',
	];

	private static array $cascade_duplicates = [
		'Img',
		'File',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Teaser-Element';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Teaser-Elemente';

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Thumbnail',
		'Title'                => 'Titel',
		'TitleThin'            => 'Dünner Titel',
		'WunderPreviewContent' => 'Beschreibung',
	];

	private static string $default_sort = 'SortOrder ASC';

	/**
	 * @return int
	 */
	public function getTotalItems(): int
	{
		return $this->Holder()->WunderTeaserItems()->count();
	}

	/**
	 * @return bool|string
	 */
	public function WunderPreviewContent(): string
	{
		return substr(strip_tags($this->Description), 0, 200);
	}

	/**
	 * @return \SilverStripe\Assets\Storage\AssetContainer|null
	 */
	public function getResizedImage(): ?AssetContainer
	{
		if (
			$this->Holder()->MediaType === WunderTeaser::MEDIATYPE_IMAGE &&
			$this->Img() !== null &&
			$this->Img()->exists()
		) {
			if ($this->Holder()->ImageRatio === WunderTeaser::RATIO_SQUARE) {
				return $this->Img()->FillMax(800, 800);
			}

			if ($this->Holder()->ImageRatio === WunderTeaser::RATIO_WIDE) {
				return $this->Img()->FillMax(800, 450);
			}
		}

		return null;
	}

	/**
	 * @return AssetContainer|string
	 */
	public function getThumbnail()
	{
		if (
			$this->Holder()->MediaType === WunderTeaser::MEDIATYPE_IMAGE &&
			$this->Img() !== null &&
			$this->Img()->exists()
		) {
			return $this->Img()->ScaleWidth(100);
		}

		if ($this->IconClass && $this->Holder()->MediaType === WunderTeaser::MEDIATYPE_ICON) {
			Requirements::css('noiratelier/edificeprime:css/fontawesome/css/all.min.css');

			return DBHTMLText::create()
				->setValue('<i style="font-size:100px" class="' . $this->IconClass . '"></i>');
		}

		return 'Kein Bild/Icon';
	}

	/**
	 * @return DBHTMLText|null
	 */
	public function getLinkAttributesHTML(): ?DBHTMLText
	{
		$html = 'target="' . $this->Holder()->LinkHandling . '" ';

		switch ($this->LinkType) {
			case 'internal':
				$html .= 'href="' . $this->LinkedPage()->Link() . '"';
				break;
			case 'external':
				$html .= 'href="' . $this->ExternalLink . '"';
				break;
			case 'file':
				$html .= 'href="' . $this->File()->Link() . '"';
				break;
			default:
				return null;
		}

		return DBHTMLText::create()->setValue($html);
	}

	/**
	 * @return FieldList
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->removeByName(
					[
						'IconClass',
						'Img',
						'HolderID',
						'SortOrder',
						'LinkedPageID',
						'File',
						'ExternalLink',
						'Description',
						'Title',
						'TitleThin',
						'LinkType',
					]
				);

				$linkedPageDropdown = TreeDropdownField::create('LinkedPageID', 'Verlinkte Seite', 'Page')
					->setEmptyString('(Bitte auswählen)')
					->setValue($this->LinkedPageID);
				$linkedPageDropdown = Wrapper::create($linkedPageDropdown)->displayIf('LinkType')->isEqualTo(
					'internal'
				)->end();

				$externalLinkField = Wrapper::create(
					TextField::create('ExternalLink', 'Externer Link', $this->ExternalLink)
				)->displayIf('LinkType')->isEqualTo('external')->end();

				$uploadFile = Wrapper::create(
					UploadField::create('File', 'Datei hochladen')
				)->displayIf('LinkType')->isEqualTo('file')->end();

				if ($this->Holder()->MediaType === WunderTeaser::MEDIATYPE_IMAGE) {
					$mediaField = UploadField::create('Img', 'Bild hochladen');
				} else {
					$mediaField = IconDropdownField::create('IconClass', 'Icon', $this->getIconSource());
				}

				$fields->addFieldsToTab(
					'Root.Main',
					[
						TextField::create('Title', 'Titel'),
						TextField::create('TitleThin', 'Untertitel'),
						DropdownField::create(
							'LinkType',
							'Verlinkung',
							[
								'null'     => 'Keine Verlinkung',
								'internal' => 'Auf interne Seite verlinken',
								'external' => 'Auf externe Seite verlinken',
								'file'     => 'Datei herunterlanden',
							]
						),
						$linkedPageDropdown,
						$externalLinkField,
						$uploadFile,
						$mediaField,
						HTMLEditorField::create('Description', 'Beschreibung')
							->setRows(10),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return array
	 */
	private function getIconSource(): array
	{
		$metadataFile = BASE_PATH . '/vendor/noiratelier/edificeprime/css/fontawesome/metadata/icons.json';
		$fileHash = hash_file('sha256', $metadataFile);
		$cache = Injector::inst()->get(CacheInterface::class . '.teaserIcons');

		if ($cache->has($fileHash)) {
			return $cache->get($fileHash);
		}

		$cache->get($fileHash);

		try {
			$icons = json_decode(
				file_get_contents($metadataFile),
				true,
				512,
				JSON_THROW_ON_ERROR
			);
		} catch (\JsonException $exception) {
			$icons = [];
		}

		$source = [];
		$styles = [
			'light'   => 'fal',
			'duotone' => 'fad',
			'brands'  => 'fab',
			'solid'   => 'fas',
			'regular' => 'far',
		];

		foreach ($icons as $name => $props) {
			foreach ($props['styles'] as $style) {
				$class = $styles[$style] . ' fa-' . $name;
				$source[$class] = "$name ($style)";
			}
		}

		$cache->set($fileHash, $source);

		return $source;
	}
}
