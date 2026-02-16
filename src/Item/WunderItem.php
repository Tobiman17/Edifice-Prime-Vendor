<?php

namespace NoirAtelier\EdificePrime\Item;

use NoirAtelier\EdificePrime\Exception\WunderItemNotFoundException;
use NoirAtelier\EdificePrime\Extension\PageExtension;
use NoirAtelier\EdificePrime\Extension\RowExtraClassesGridField;
use NoirAtelier\EdificePrime\Field\ColorOptionField;
use NoirAtelier\EdificePrime\Field\GridFieldUnlinkAsDeleteAction;
use NoirAtelier\EdificePrime\Field\HeadingOptionsetField;
use NoirAtelier\EdificePrime\Field\PixelOptionsetField;
use NoirAtelier\EdificePrime\Field\RangeField;
use NoirAtelier\EdificePrime\Field\SwitchField;
use NoirAtelier\EdificePrime\Field\WidthOptionField;
use NoirAtelier\EdificePrime\Wunder;
use Exception;
use Page;
use ReflectionException;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Core\ClassInfo;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Manifest\ModuleResourceLoader;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldDataColumns;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\TabSet;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\ToggleCompositeField;
use SilverStripe\Forms\TreeDropdownField;
use SilverStripe\ORM\ArrayList;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;
use SilverStripe\ORM\SS_List;
use SilverStripe\ORM\ValidationResult;
use SilverStripe\Security\Member;
use SilverStripe\Security\Permission;
use SilverStripe\Security\PermissionProvider;
use SilverStripe\Security\Security;
use SilverStripe\View\Requirements;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;
use TractorCow\Colorpicker\Color;

/**
 * Class WunderItem
 *
 * Base class for wunder items
 *
 * @property string $DividerTop
 * @property string $DividerBottom
 * @property bool $ShowDividerTop
 * @property bool $ShowDividerBottom
 * @property string $DividerBottomColor
 * @property string $DividerTopColor
 * @property int $PaddingBottomDivider
 * @property int $PaddingTopDivider
 * @property string $scrollTo
 * @property int $SortOrder
 * @property string $BackgroundColor
 * @property string $Color
 * @property bool $HideElement
 * @property int $PaddingTop
 * @property int $PaddingBottom
 * @property bool $ElementWidth
 * @property string $Title
 * @property string $TitlePosition
 * @property string $TitleColor
 * @property int $HolderID
 * @property string $HolderClass
 * @property int $BackgroundImageID
 * @property int $HeadingOptionID
 * @method \SilverStripe\ORM\DataObject Holder()
 * @method \SilverStripe\Assets\Image BackgroundImage()
 * @method \NoirAtelier\EdificePrime\Item\HeadingOption HeadingOption()
 * @mixin \NoirAtelier\App\Extension\WunderItemExtension
 */
class WunderItem extends DataObject implements PermissionProvider
{
	public const TYPE_CONTENT = 'Content';
	public const TYPE_TEASER = 'Teaser';
	public const TYPE_IMAGES = 'Images';
	public const TYPE_EXTRA = 'Extra';

	public const POS_LEFT = 1;
	public const POS_CENTER = 2;
	public const POS_RIGHT = 3;

	/**
	 * @config
	 * @var string
	 */
	private static string $table_name = 'WunderItem';

	/**
	 * @config
	 * @var array
	 */
	private static array $db = [
		'SortOrder'       => DBInt::class,
		'BackgroundColor' => Color::class,
		'Color'           => Color::class,
		'HideElement'     => DBBoolean::class,
		'PaddingTop'      => DBInt::class,
		'PaddingBottom'   => DBInt::class,
		'ElementWidth'    => DBBoolean::class,
		'Title'           => DBVarchar::class,
		'TitlePosition'   => 'Enum("' . self::POS_LEFT . ',' . self::POS_CENTER . ',' . self::POS_RIGHT . '", "' . self::POS_LEFT . '")',
		'TitleColor'      => Color::class,
	];

	/**
	 * @config
	 * @var array
	 */
	private static array $has_one = [
		'Holder'          => DataObject::class,
		'BackgroundImage' => Image::class,
		'HeadingOption'   => HeadingOption::class,

	];

	/**
	 * @config
	 * @var array
	 */
	private static array $owns = [
		'BackgroundImage',
	];

	/**
	 * @config
	 * @var array
	 */
	private static array $cascade_duplicates = [
		'BackgroundImage',
	];

	/**
	 * @config
	 * @var array
	 */
	private static array $summary_fields = [
		'WunderIcon'    => 'Icon',
		'WunderPreview' => 'Vorschau',
		'WunderTitle'   => 'Titel',
	];

	/**
	 * @config
	 * @var array
	 */
	private static array $defaults = [
		'PaddingTop'    => 50,
		'PaddingBottom' => 50,
	];

	/**
	 * @config
	 * @var array
	 */
	private static array $casting = [
		'TitleHTML' => DBHTMLText::class,
	];

	/**
	 * @config
	 * @var string
	 */
	private static string $default_sort = 'SortOrder ASC';
	/**
	 * @config
	 * @var string
	 */
	private static string $singular_name = 'Element';
	/**
	 * @config
	 * @var string
	 */
	private static string $plural_name = 'Elemente';

	/**
	 * @config
	 * @var array
	 */
	private static array $include_css_child_properties = [
		'color',
	];

	/**
	 * @config
	 * @var array
	 */
	private static array $include_css_childs = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'li'];

	/**
	 * Preview for Admin GridField
	 *
	 * @inheritdoc
	 * @return null|string|DBHTMLText
	 */
	public function getWunderPreview()
	{
		return 'Keine Vorschau';
	}

	/**
	 * @return null
	 */
	public function getType()
	{
		return Config::inst()->get(static::class, 'wunder_type');
	}

	/**
	 * @return string
	 */
	public function getWunderTitle(): string
	{
		return Config::inst()->get(static::class, 'singular_name');
	}

	/**
	 * @return null|string
	 */
	public function getWunderDesc(): ?string
	{
		return Config::inst()->get(static::class, 'wunder_description');
	}

	/**
	 * @return null|string
	 */
	public function getWunderCategory(): ?string
	{
		return Config::inst()->get(static::class, 'wunder_category');
	}

	/**
	 * @return array
	 */
	public function getRangeArray(): array
	{
		$range = [];
		for ($i = 0; $i <= 150; $i += 5) {
			$range[$i . 'px'] = $i;
		}

		return $range;
	}

	/**
	 * @return FieldList
	 * @throws ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCMSFields(): FieldList
	{
		if ($this->ClassName === self::class || self::class === static::class) {
			return $this->getTypeSelectionFieldList();
		}

		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				foreach ($fields->flattenFields() as $field) {
					$fields->removeByName($field->getName());
				}

				$fields->add(TabSet::create('Root', Tab::create('Main')));

				$headingField = ToggleCompositeField::create(
					'CustomTitle',
					DBHTMLText::create()->setValue('Titel' . ($this->Title ? ": <b>{$this->Title}</b>" : '')),
					[
						TextField::create('Title', 'Titel'),
						DropdownField::create(
							'TitlePosition',
							'Ausrichtung',
							[
								self::POS_LEFT   => 'Linksbündig',
								self::POS_CENTER => 'Zentriert',
								self::POS_RIGHT  => 'Rechtsbündig',
							]
						),
						HeadingOptionsetField::create(
							'HeadingOptionID',
							'Schriftdesign',
							HeadingOption::get()->map()
						),
						ColorOptionField::create(
							'TitleColor',
							'Schriftfarbe',
							ThemeColor::get()->map('Color')
						)->setHasEmptyDefault(true),
					]
				)->setStartClosed(false);

				$fields->addFieldToTab('Root.Main', $headingField);

				$uploadField = UploadField::create('BackgroundImage', 'Hintergrundbild hochladen');

				$colorFontField = ColorOptionField::create(
					'Color',
					'Schriftfarbe',
					ThemeColor::get()->map('Color')
				)->setHasEmptyDefault(true);

				$colorBGField = ColorOptionField::create(
					'BackgroundColor',
					'Hintergrundfarbe',
					ThemeColor::get()->map('Color')
				)->setHasEmptyDefault(true);

				$colorBGField->setValue($this->BackgroundColor);

				$paddingTopField = RangeField::create('PaddingTop', 'Abstand nach Oben', 0, 0, 150);
				$paddingTopField->setFormat('px', 0);
				$paddingTopField->setStep(5);
				$paddingBottomField = RangeField::create('PaddingBottom', 'Abstand nach Unten', 0, 0, 150);
				$paddingBottomField->setFormat('px', 0);
				$paddingBottomField->setStep(5);
				$widthOptionField = WidthOptionField::create('ElementWidth', 'Breite des Elements');

				$fields->addFieldsToTab(
					'Root.Design',
					[
						$paddingTopField,
						$paddingBottomField,
						$widthOptionField,
						$colorBGField,
						$colorFontField,
						$uploadField,
					]
				);

				$fields->addFieldToTab(
					'Root.Einstellungen',
					SwitchField::create('HideElement', 'Element auf Webseite verstecken')
				);

				if ($this->Holder() instanceof SiteTree) {
					$fields->addFieldToTab(
						'Root.Einstellungen',
						TreeDropdownField::create('NewHolderID', 'Verschieben', SiteTree::class, 'ID', 'Title')
							->setDescription('Das Element wird auf die hier ausgewählte Seite verschoben.')
					);

					$fields->addFieldToTab(
						'Root.Einstellungen',
						TreeDropdownField::create('CopyHolderID', 'Kopieren', SiteTree::class, 'ID', 'Title')
							->setDescription('Das Element wird auf die hier ausgewählte Seite kopiert.')
					);
				}
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return FieldList
	 * @throws ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	private function getTypeSelectionFieldList(): FieldList
	{
		Requirements::javascript('noiratelier/edificeprime: javascript/preventClassNameAlert.js');

		$wunderItemIconCSS = '';

		/** @var ArrayList[] $wunderTypes */
		$wunderTypes = [];

		foreach (Wunder::inst()->getPossibleTypes() as $type) {
			try {
				$className = Wunder::inst()->getFullWunderItemClassName($type);
			} catch (WunderItemNotFoundException $e) {
				continue;
			}

			/** @var WunderItem $typeObject */
			$typeObject = $className::singleton();
			$category = $typeObject->getWunderCategory();

			if ($typeObject->canCreate(Security::getCurrentUser())) {
				$wunderTypes[$category][] = [
					'IconURL'        => $typeObject->getWunderIconPath(),
					'WunderTitle'    => $typeObject->getWunderTitle(),
					'WunderDesc'     => $typeObject->getWunderDesc(),
					'WunderType'     => $type,
					'WunderCategory' => $category,
					'Value'          => $className,
				];
			}
		}

		Requirements::customCSS($wunderItemIconCSS);

		$fieldList = FieldList::create(
			TabSet::create('Root')
		);

		$fieldList->push(PixelOptionsetField::create('NewClassName', '', $wunderTypes));

		return $fieldList;
	}

	/**
	 * returns the next highest sort order on this page
	 * used for sorting correct before GridField is reloaded again
	 */
	final public function getNextSortOrder(): int
	{
		try {
			/** @var Page|PageExtension $holder */
			$holder = SiteTree::get()->byID($this->HolderID);
			if (ClassInfo::hasMethod($holder, 'WunderItems')) {
				/** @var float|int $max */
				$max = $holder->WunderItems()->max('SortOrder');

				return (int)($max + 1);
			}
		} catch (Exception $e) {
			user_error('WunderItem #' . $this->ID . ' - Parent does not have a "WunderItems" relation', E_USER_NOTICE);
		}

		return 1;
	}

	/**
	 *
	 */
	public function onBeforeWrite()
	{
		parent::onBeforeWrite();

		if (!$this->SortOrder) {
			$this->SortOrder = $this->getNextSortOrder();
		}

		if ($this->NewHolderID) {
			$newHolder = SiteTree::get()->byID($this->NewHolderID);
			if ($newHolder) {
				$this->HolderID = $newHolder->ID;
				$this->HolderClass = $newHolder->ClassName;
			}
		}
		if ($this->CopyHolderID) {
			$copyHolder = SiteTree::get()->byID($this->CopyHolderID);
			if ($copyHolder) {
				$this->CopyHolderID = 0;
				$copy = $this->duplicate();
				$copy->HolderID = $copyHolder->ID;
				$copy->HolderClass = $copyHolder->ClassName;
				$copy->write();
			}
		}
	}

	/**
	 * @param string $name
	 *
	 * @return mixed|null
	 */
	private function requestVar(string $name)
	{
		if (($controller = Controller::curr()) && ($request = $controller->getRequest())) {
			return $request->requestVar($name);
		}

		return '';
	}

	protected function onAfterWrite()
	{
		parent::onAfterWrite();

		if (
			$this->requestVar('NewClassName') &&
			$this->ClassName !== $this->requestVar('NewClassName') &&
			class_exists($this->requestVar('NewClassName'))
		) {
			$this->ClassName = $this->requestVar('NewClassName');
			$this->write();
		}
	}

	/**
	 * Function for setting a css class on WunderGridField that has status hidden
	 */
	public function GridFieldRowClasses(): array
	{
		$classes = [];
		if ($this->HideElement) {
			$classes[] = 'wunderitem-status-hidden';
		}

		return $classes;
	}

	/**
	 * @return string
     * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function forTemplate(): string
    {
		$shortClassName = ClassInfo::shortName(static::class);

		if (in_array($shortClassName, Wunder::inst()->getPossibleTypes(), true)) {
			return $this->renderWith('WunderIncludes/' . $shortClassName);
		}

        return '';
	}

	/**
	 * @return string
	 */
	public function getWunderIconPath(): string
	{
		if (!empty(static::config()->get('wunder_icon'))) {
			$dynamicResource = static::config()->get('wunder_icon');
		} else {
			$dynamicResource = 'noiratelier/edificeprime:icons/wunder/Wunder' . $this->getType() . '.png';
		}

		$dynamicResourcePath = BASE_PATH . DIRECTORY_SEPARATOR . ModuleResourceLoader::resourcePath($dynamicResource);

		if (file_exists($dynamicResourcePath)) {
			return ModuleResourceLoader::resourceURL($dynamicResource);
		}

		$defaultResource = 'noiratelier/edificeprime:icons/wunder/WunderDefault.png';

		return ModuleResourceLoader::resourceURL($defaultResource);
	}

	/**
	 * @return DBHTMLText
	 */
	public function getWunderIcon(): DBHTMLText
	{
		$obj = DBHTMLText::create();

		$iconPath = $this->getWunderIconPath();

		$obj->setValue('<img src="' . $iconPath . '" style="width: 50px;">');

		return $obj;
	}

	/**
	 * Get CSS class name for WunderItem
	 * e.g. WunderContent -> wunder-content
	 *
	 * @return string
	 */
	public function getWunderClassName(): string
	{
		$className = ClassInfo::shortName(static::class);
		$className = preg_replace('/\B([A-Z])/', '-$1', $className);

		return strtolower($className);
	}

	public function getTitleHTML(?string $extraClasses = null): string
	{
		$tag = 'h1';
		if ($this->HeadingOptionID) {
			$tag = $this->HeadingOption()->getTag();
		}
		$class = 'wunder-title';
		if ($extraClasses) {
			$class = $class . ' ' . $extraClasses;
		}

		return "<$tag class=\"$class\">$this->Title</$tag>";
	}

	/**
	 * @return array
	 */
	public function getTitleCSS(): array
	{
		$css = [];
		if ($this->HeadingOptionID) {
			$css = $this->HeadingOption()->getStyleData();
		}

		if ($this->TitlePosition) {
			switch ($this->TitlePosition) {
				case self::POS_CENTER:
					$css['text-align'] = 'center';
					break;
				case self::POS_LEFT:
					$css['text-align'] = 'left';
					break;
				case self::POS_RIGHT:
					$css['text-align'] = 'right';
					break;
				default:
					break;
			}
		}

		if ($this->TitleColor) {
			$css['color'] = '#' . $this->TitleColor;
		}

		$this->extend('updateTitleCSS', $css);

		return $css;
	}

	/**
	 * Get raw CSS for WunderItem as array (without selector)
	 *
	 * @return array
	 */
	public function getWunderItemCSS(): array
	{
		$css = [];
		if ($this->BackgroundColor) {
			$css['background-color'] = '#' . $this->BackgroundColor;
		}

		if ($this->BackgroundImage()->exists()) {
			$css['background-image'] = 'url(' . $this->BackgroundImage()->ScaleWidth(2000)->getURL() . ')';
			$css['background-size'] = 'cover';
			$css['background-repeat'] = 'no-repeat';
			$css['background-position'] = 'center';
		}

		if ($this->Color) {
			$css['color'] = '#' . $this->Color;
		}

		if ($this->PaddingTop) {
			$css['padding-top'] = $this->PaddingTop . 'px';
		}
		if ($this->PaddingBottom) {
			$css['padding-bottom'] = $this->PaddingBottom . 'px';
		}

		$this->extend('updateWunderItemCSS', $css);

		return $css;
	}

	/**
	 * Get CSS for WunderItem as string with selector
	 *
	 * @return string|null
	 */
	final public function getWunderItemCollatedCSS(): ?string
	{
		$css = $this->getWunderItemCSS();

		$currentUser = Security::getCurrentUser();

		$isDev = Director::isDev() or (
			$currentUser instanceof Member &&
			$currentUser->isDefaultAdmin()
		);

		$devBR = ($isDev ? "\n" : '');
		$devTAB = ($isDev ? "\t" : '');

		$collatedStyles = '';

		if (count($css) > 0) {
			$collatedStyles .= '#' . $this->getWunderItemSelector() . ' {' . $devBR;

			foreach ($css as $key => $val) {
				$collatedStyles .= $devTAB . $key . ': ' . $val . ';' . $devBR;
			}

			$collatedStyles .= '}' . $devBR;

			/* Child stylings */
			if (is_array(self::config()->get('include_css_childs'))) {
				$collatedSubStyles = '';
				foreach (self::config()->get('include_css_childs') as $kiddo) {
					$collatedSubStyles .= $devBR . '#' . $this->getWunderItemSelector() . ' ' . $kiddo . ',';
				}
				$collatedSubStyles = substr($collatedSubStyles, 0, -1);
				$collatedSubStyles .= ' {' . $devBR;

				$hasSubStyles = false;
				foreach ($css as $key => $val) {
					if (in_array($key, self::config()->get('include_css_child_properties'), true)) {
						$collatedSubStyles .= $devTAB . $key . ': ' . $val . ';' . $devBR;
						$hasSubStyles = true;
					}
				}

				$collatedSubStyles .= '}' . $devBR;

				if ($hasSubStyles) {
					$collatedStyles .= $collatedSubStyles;
				}
			}
		}

		if (!empty($this->Title)) {
			$titleStyleCSS = $devBR . '#' . $this->getWunderItemSelector() . ' .wunder-title {' . $devBR;

			foreach ($this->getTitleCSS() as $key => $val) {
				$titleStyleCSS .= $devTAB . $key . ': ' . $val . ';' . $devBR;
			}

			$titleStyleCSS .= '}' . $devBR;

			$collatedStyles .= $titleStyleCSS;
		}

		return empty($collatedStyles) ? null : $collatedStyles;
	}

	/**
	 * Get CSS ID Selector for WunderItem (without "#")
	 *
	 * @return string
	 */
	final public function getWunderItemSelector(): string
	{
		return 'wunderItem_' . $this->ID;
	}

	/**
	 * @return string
	 */
	final public function getContainerClass(): string
	{
		return $this->ElementWidth ? 'container-fluid' : 'container';
	}

	/**
	 * Validate the current object.
	 *
	 * By default, there is no validation - objects are always valid!  However, you can overload this method in your
	 * DataObject sub-classes to specify custom validation, or use the hook through DataExtension.
	 *
	 * Invalid objects won't be able to be written - a warning will be thrown and no write will occur.  onBeforeWrite()
	 * and onAfterWrite() won't get called either.
	 *
	 * It is expected that you call validate() in your own application to test that an object is valid before
	 * attempting a write, and respond appropriately if it isn't.
	 *
	 * @return \SilverStripe\Core\Validation\ValidationResult
     * @see {@link ValidationResult}
	 */
	public function validate(): \SilverStripe\Core\Validation\ValidationResult
    {
		$result = parent::validate();

		if (static::class === self::class && Controller::curr()->getRequest()->requestVar('NewClassName') === null) {
			$result->addError(
				'Bitte wählen Sie einen Elementtyp aus!',
				ValidationResult::TYPE_ERROR,
				'MISSINGWUNDERELEMENTTYPE',
				ValidationResult::CAST_TEXT
			);
		}

		return $result;
	}

	/**
	 * @param string $name
	 * @param string $title
	 * @param mixed $dataList
	 * @param bool $sortable
	 *
	 * @return GridField
	 */
	final public static function getWunderItemGridField(
		string $name = 'WunderItems',
		string $title = 'Elemente',
		$dataList = null,
		bool $sortable = true
	): GridField {
		$config = GridFieldConfig_RelationEditor::create(50);

		if ($sortable) {
			$config->addComponent(new GridFieldOrderableRows('SortOrder'));
		}

		$config->removeComponentsByType(
			[
				GridFieldDeleteAction::class,
				GridFieldAddExistingAutocompleter::class,
				GridFieldSortableHeader::class,
				GridFieldFilterHeader::class,
			]
		);

		if (strpos($name, '.') === false) {
			$config->addComponent(new GridFieldUnlinkAsDeleteAction(true));

			if (($currUser = Security::getCurrentUser()) && $currUser->isDefaultAdmin()) {
				$config->addComponent(new GridFieldUnlinkAsDeleteAction(false));
			}
		}

		/** @var GridFieldDataColumns $dataColumns */
		$dataColumns = $config->getComponentByType(GridFieldDataColumns::class);
		$dataColumns->setDisplayFields(
			[
				'WunderIcon'    => '',
				'WunderPreview' => 'Vorschau',
				'WunderTitle'   => 'Typ',
			]
		);

		return RowExtraClassesGridField::create($name, $title, $dataList, $config);
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param int $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\WunderItem instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): ?self
	{
		if (self::class === static::class) {
			return null;
		}

		$exampleData = Config::inst()->get(static::class, 'example_data');

		$item = static::create();
		if ($exampleData && is_array($exampleData)) {
			foreach ($exampleData as $key => $value) {
				$item->$key = $value;
			}
		}

		$item->HolderID = $holder->ID;
		$item->HolderClass = $holder->ClassName;

		$item->write();

		return $item;
	}

	/**
	 * Generates a {@link \SilverStripe\Assets\Image} from a image url
	 *
	 * @param string $url
	 *
	 * @return \SilverStripe\Assets\Image
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	final public static function url2image(string $url): Image
	{
		$imageData = file_get_contents($url);
		$imageName = 'testimage_' . md5(microtime()) . '.jpg';
		$image = Image::create();
		$image->setFromString($imageData, $imageName);
		$image->write();

		return $image;
	}

	/**
	 * @param bool $stripTags
	 *
	 * @return string
	 */
	final public static function getLoremIpsum(bool $stripTags = false): string
	{
		$text = '<p>Es gibt im Moment in diese Mannschaft, oh, einige Spieler vergessen ihnen Profi was sie sind.</p>' .
			'<p>Ich lese nicht sehr viele Zeitungen, aber ich habe gehört viele Situationen. ' .
			'Erstens: wir haben nicht offensiv gespielt.</p>' .
			'<p>Es gibt keine deutsche Mannschaft spielt offensiv und die Name offensiv wie Bayern.' .
			' Letzte Spiel hatten wir in Platz drei Spitzen: Elber, Jancka und dann Zickler.</p>' .
			'<p>Wir müssen nicht vergessen Zickler. Zickler ist eine Spitzen mehr, Mehmet eh mehr Basler. ' .
			'Ist klar diese Wörter, ist möglich verstehen, was ich hab gesagt? Danke. Offensiv, offensiv ist wie' .
			' machen wir in Platz. Zweitens: ich habe erklärt mit diese</p>';

		return $stripTags ? strip_tags($text) : $text;
	}

	/**
	 * Get list of required permissions
	 *
	 * @return array|string|bool Code, array of codes, or false if no permission required
	 */
	public static function getRequiredPermissions()
	{
		$class = static::class;
		// If the user is accessing WunderItem directly, only generic permissions are required.
		if ($class === self::class) {
			return true;
		}

		$code = Config::inst()->get($class, 'required_permission_codes');
		if ($code === false) {
			return false;
		}

		if ($code) {
			return $code;
		}

		return 'WUNDER_ITEM_' . $class;
	}

	/**
	 * Return a map of permission codes to add to the dropdown shown in the Security section of the CMS.
	 * array(
	 *   'VIEW_SITE' => 'View the site',
	 * );
	 *
	 * @return array
	 * @throws \ReflectionException
	 */
	public function providePermissions(): array
	{
		$perms = [];

		// Add any custom ModelAdmin subclasses. Can't put this on ModelAdmin itself
		// since its marked abstract, and needs to be singleton instanciated.
		foreach (ClassInfo::subclassesFor(self::class) as $i => $class) {
			if ($class === self::class) {
				continue;
			}

			// Check if modeladmin has explicit required_permission_codes option.
			// If a modeladmin is namespaced you can apply this config to override
			// the default permission generation based on fully qualified class name.
			$code = $class::getRequiredPermissions();

			if (!$code) {
				continue;
			}

			// Get first permission if multiple specified
			if (is_array($code)) {
				$code = reset($code);
			}

			$title = Config::inst()->get($class, 'singular_name');
			$perms[$code] = [
				'name'     => _t(
					'WunderItem.ACCESS_ITEM',
					"Zugriff auf '{title}' Items",
					['title' => $title]
				),
				'category' => _t('WunderItem.CATEGORY', 'WunderItems'),
			];
		}

		return $perms;
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 */
	public function canView($member = null)
	{
		return true;
	}

	/**
	 * @param null $member
	 * @param array $context
	 *
	 * @return bool
	 * @throws \ReflectionException
	 */
	public function canCreate($member = null, $context = []): bool
	{
		return $this->canManage($member);
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 * @throws \ReflectionException
	 */
	public function canDelete($member = null): bool
	{
		return $this->canManage($member);
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 * @throws \ReflectionException
	 */
	public function canEdit($member = null): bool
	{
		return $this->canManage($member);
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 * @throws \ReflectionException
	 */
	public function canManage($member = null): bool
	{
		if (!$member && $member !== false) {
			$member = Security::getCurrentUser();
		}

		// cms menus only for logged-in members
		if (!$member) {
			return false;
		}

		if (
			self::class === static::class &&
			Permission::checkMember($member, array_keys($this->providePermissions()), 'any')
		) {
			return true;
		}
		$codes = static::getRequiredPermissions();

		if ($codes === false) {
			return true;
		}

		foreach ((array)$codes as $code) {
			if (!Permission::checkMember($member, $code)) {
				return false;
			}
		}

		return true;
	}
}
