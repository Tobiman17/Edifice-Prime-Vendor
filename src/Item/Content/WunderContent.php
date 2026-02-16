<?php

namespace NoirAtelier\EdificePrime\Item\Content;

use NoirAtelier\EdificePrime\Field\SwitchField;
use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use ReflectionException;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\TreeDropdownField;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;
use UncleCheese\DisplayLogic\Forms\Wrapper;

/**
 * Class WunderContent
 *
 * @property bool $ImgPositionCorner
 * @property string $Mask
 * @property bool $ShowMask
 * @property string $SubHeadline
 * @property bool $NormalLayout
 * @property string $ButtonColor
 * @property string $AlignmentSubHeadline
 * @property string $Icons
 * @property string $IconsPosition
 * @property string $textWidth
 * @property bool $smallerContent
 * @property string $iFrame
 * @property string $elementLink
 * @property string $Content
 * @property int $ContentWidth
 * @property bool $VerticallyCentered
 * @property string $MediaPos
 * @property bool $EnableZoom
 * @property string $ButtonPos
 * @property bool $ButtonEnabled
 * @property string $ButtonLinkType
 * @property string $ButtonLink
 * @property string $ButtonText
 * @property string $MediaType
 * @property bool $VideoAutoplay
 * @property bool $VideoControls
 * @property bool $VideoLoop
 * @property string $YouTubeCode
 * @property bool $YouTubeAutoplay
 * @property bool $YouTubeControls
 * @property bool $YouTubeFullscreen
 * @property bool $YouTubeLoop
 * @property bool $YouTubeShowInfo
 * @property int $ImgID
 * @property int $VideoID
 * @property int $ButtonPageID
 * @property int $ButtonFileID
 * @method \SilverStripe\Assets\Image Img()
 * @method \SilverStripe\Assets\File Video()
 * @method \SilverStripe\CMS\Model\SiteTree ButtonPage()
 * @method \SilverStripe\Assets\File ButtonFile()
 * @mixin \NoirAtelier\App\Extension\WunderContentExtension
 */
class WunderContent extends WunderItem
{
	public const LINK_EXTERNAL = 'external';
	public const LINK_INTERNAL = 'internal';
	public const LINK_FILE = 'file';

	public const MEDIAPOS_LEFT = 'Left';
	public const MEDIAPOS_RIGHT = 'Right';
	public const MEDIAPOS_TOP = 'Top';
	public const MEDIAPOS_BOTTOM = 'Bottom';

	public const BUTTONPOS_LEFT = 'Left';
	public const BUTTONPOS_RIGHT = 'Right';
	public const BUTTONPOS_CENTER = 'Center';

	public const MEDIATYPE_NONE = 'None';
	public const MEDIATYPE_YOUTUBE = 'YouTube';
	public const MEDIATYPE_VIDEO = 'Video';
	public const MEDIATYPE_IMAGE = 'Image';

	/**
	 * @var string
	 */
	private static string $table_name = 'WunderContent';

	/**
	 * @var array
	 */
	private static array $db = [
		'Content'            => 'HTMLText',
		'ContentWidth'       => DBInt::class,
		'VerticallyCentered' => DBBoolean::class,
		'MediaPos'           => 'Enum("' .
			self::MEDIAPOS_LEFT . ',' .
			self::MEDIAPOS_RIGHT . ',' .
			self::MEDIAPOS_TOP . ',' .
			self::MEDIAPOS_BOTTOM . '", "' .
			self::MEDIAPOS_LEFT . '")',
		'EnableZoom'         => DBBoolean::class,
		'ButtonPos'          => 'Enum("' .
			self::BUTTONPOS_LEFT . ',' .
			self::BUTTONPOS_RIGHT . ',' .
			self::BUTTONPOS_CENTER . '", "' .
			self::BUTTONPOS_LEFT . '")',
		'ButtonEnabled'      => DBBoolean::class,
		'ButtonLinkType'     => 'Enum("' .
			self::LINK_EXTERNAL . ',' .
			self::LINK_INTERNAL . ',' .
			self::LINK_FILE . '", "' .
			self::LINK_INTERNAL . '")',
		'ButtonLink'         => DBText::class,
		'ButtonText'         => DBText::class,
		'MediaType'          => 'Enum("' .
			self::MEDIATYPE_NONE . ',' .
			self::MEDIATYPE_YOUTUBE . ',' .
			self::MEDIATYPE_VIDEO . ',' .
			self::MEDIATYPE_IMAGE . '", "' .
			self::MEDIATYPE_NONE . '")',
		'VideoAutoplay'      => DBBoolean::class,
		'VideoControls'      => DBBoolean::class,
		'VideoLoop'          => DBBoolean::class,
		'YouTubeCode'        => DBVarchar::class,
		'YouTubeAutoplay'    => DBBoolean::class,
		'YouTubeControls'    => DBBoolean::class,
		'YouTubeFullscreen'  => DBBoolean::class,
		'YouTubeLoop'        => DBBoolean::class,
		'YouTubeShowInfo'    => DBBoolean::class,
	];

	private static array $example_data = [
		'ContentWidth'       => 6,
		'VerticallyCentered' => true,
		'MediaPos'           => self::MEDIAPOS_RIGHT,
		'EnableZoom'         => true,
		'ButtonPos'          => self::BUTTONPOS_CENTER,
		'ButtonEnabled'      => true,
		'ButtonExternal'     => true,
		'ButtonLink'         => '#',
		'ButtonText'         => 'Hier klicken',
		'MediaType'          => self::MEDIATYPE_IMAGE,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Img'        => Image::class,
		'Video'      => File::class,
		'ButtonPage' => SiteTree::class,
		'ButtonFile' => File::class,
	];

	/**
	 * @var array
	 */
	private static array $owns = [
		'Img',
		'Video',
		'ButtonFile',
	];

	private static array $cascade_duplicates = [
		'Img',
		'Video',
		'ButtonFile',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'WunderPreview'        => 'Thumbnail',
		'WunderPreviewContent' => 'Inhalt',
	];

	/**
	 * @var array
	 */
	private static array $defaults = [
		'ContentWidth' => 12,
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Inhalt';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Inhalte';

	private static string $wunder_type = 'Content';

	private static string $wunder_category = Wunder::CAT_CONTENT;

	private static string $wunder_description = 'Frei definierbares Inhaltselement mit Bild/Video und Button.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderContent.png';

	/**
	 * @return DBHTMLText
	 */
	public function WunderPreviewContent(): DBHTMLText
	{
		/** @var DBHTMLText $content */
		$content = $this->dbObject('Content');

		return DBHTMLText::create()->setValue($content->LimitCharactersToClosestWord(500, '...'));
	}

	/**
	 * @return null|DBHTMLText
	 */
	public function getWunderPreview(): DBHTMLText
	{
		$image = null;
		if ($this->Img() !== null && $this->Img()->exists()) {
			/** @var Image $image */
			$image = $this->Img()->ScaleWidth(80)->getURL();
			$image = "<img alt=\"Bildfehler\" src=\"$image\" style=\"float:left;padding: 0 5px 5px 0\">";
		}

		return DBHTMLText::create()->setValue($image . $this->WunderPreviewContent() . '<div class="clearfix"></div>');
	}

	/**
	 * @return array
	 */
	private function getContentWidthOptions(): array
	{
		$opt = [];
		for ($i = 1; $i <= 12; $i++) {
			$opt[$i] = (100 - round(100 / 12 * $i)) . '%';
		}

		return $opt;
	}

	/**
	 * @return int|DBInt
	 */
	public function getMediaWidth()
	{
		if (!in_array($this->MediaPos, [self::MEDIAPOS_LEFT, self::MEDIAPOS_RIGHT], true)) {
			return 12;
		}

		return 12 - $this->ContentWidth;
	}

	/**
	 * Get css classes for frontend (Bootstrap 4)
	 *
	 * @return string
	 */
	public function getContentCSSClasses(): string
	{
		if (in_array($this->MediaType, [self::MEDIATYPE_NONE, self::MEDIAPOS_BOTTOM], true)) {
			return 'col-12';
		}

		$classes = $this->ContentWidth > 0 ? 'col-12' : 'd-none';
		$classes .= ' ';
		$classes .= $this->ContentWidth > 0 ? 'col-lg-' . $this->ContentWidth : 'd-none';

		if ($this->MediaPos === self::MEDIAPOS_TOP || $this->MediaPos === self::MEDIAPOS_LEFT) {
			$classes .= ' order-lg-last';
		}

		if ($this->VerticallyCentered) {
			$classes .= ' d-flex flex-column justify-content-center';
		}

		return $classes;
	}

	/**
	 * Get css classes for frontend (Bootstrap 4)
	 *
	 * @return string
	 */
	public function getMediaCSSClasses(): string
	{
		$classes = $this->getMediaWidth() ? 'col-12' : 'd-none';
		$classes .= ' ';
		$classes .= $this->getMediaWidth() ? 'col-lg-' . $this->getMediaWidth() : 'd-none';

		return $classes;
	}

	/**
	 * @return false|string
	 */
	public function getYouTubeEmbedLink(): ?string
	{
		if (empty($this->YouTubeCode)) {
			return null;
		}

		$link = "https://www.youtube-nocookie.com/embed/{$this->YouTubeCode}?";
		$params = [
			'rel'            => '0',
			'modestbranding' => '1',
			'playsinline'    => '1',
			'autoplay'       => $this->YouTubeAutoplay,
			'controls'       => $this->YouTubeControls,
			'fs'             => $this->YouTubeFullscreen,
			'loop'           => $this->YouTubeLoop,
			'showinfo'       => $this->YouTubeShowInfo,
		];

		foreach ($params as $k => $v) {
			$link .= "$k=$v&";
		}

		return substr($link, 0, -1);
	}

	/**
	 * @return string|null
	 */
	public function getButtonHref(): ?string
	{
		switch ($this->ButtonLinkType) {
			case self::LINK_FILE:
				return $this->ButtonFileID ? $this->ButtonFile()->AbsoluteLink() : null;
			case self::LINK_INTERNAL:
				return $this->ButtonPageID ? $this->ButtonPage()->Link() : null;
			case self::LINK_EXTERNAL:
				return $this->ButtonLink;
		}

		return null;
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
				$fields->insertAfter('Main', new Tab('Button'));
				$fields->insertAfter('Button', new Tab('Media'));

				$fields->addFieldsToTab(
					'Root.Button',
					[
						SwitchField::create('ButtonEnabled', 'Button anzeigen'),
						TextField::create('ButtonText', 'Button Text'),
						DropdownField::create(
							'ButtonLinkType',
							'Art der Verlinkung',
							[
								self::LINK_INTERNAL => 'Link auf dieser Webseite',
								self::LINK_FILE     => 'Link zu Datei',
								self::LINK_EXTERNAL => 'Link zu externer Webseite',
							]
						),
						Wrapper::create(
							TreeDropdownField::create('ButtonPageID', 'Verlinkte Seite', SiteTree::class)
						)->displayIf('ButtonLinkType')->isEqualTo(self::LINK_INTERNAL)->end(),
						Wrapper::create(
							TextField::create('ButtonLink', 'Link (inkl. https://)')
						)->displayIf('ButtonLinkType')->isEqualTo(self::LINK_EXTERNAL)->end(),
						Wrapper::create(
							UploadField::create('ButtonFile', 'Datei')
						)->displayIf('ButtonLinkType')->isEqualTo(self::LINK_FILE)->end(),
						DropdownField::create(
							'ButtonPos',
							'Buttonplatzierung',
							[
								self::BUTTONPOS_LEFT   => 'Linksbündig',
								self::BUTTONPOS_CENTER => 'Zentriert',
								self::BUTTONPOS_RIGHT  => 'Rechtsbündig',
							]
						),
					]
				);

				$imageField = Wrapper::create(
					SwitchField::create('EnableZoom', 'Bild bei Klick vergrößern'),
					UploadField::create('Img', 'Bild hochladen')
				)->displayIf('MediaType')->isEqualTo(self::MEDIATYPE_IMAGE)->end();

				$videoField = Wrapper::create(
					UploadField::create('Video', 'Video hochladen')
						->setDescription('Dateityp: MP4 - Maximale Größe: ' . ini_get('upload_max_filesize'))
						->setAllowedExtensions(['mp4']),
					SwitchField::create('VideoLoop', 'In Dauerschleife wiedergeben'),
					SwitchField::create('VideoAutoplay', 'Autoplay')
						->setDescription('Bei aktivem Autoplay wird der Ton automatisch deaktiviert'),
					Wrapper::create(SwitchField::create('VideoControls', 'Steuerung anzeigen'))
						->displayIf('VideoAutoplay')->isChecked()->end()
				)->displayIf('MediaType')->isEqualTo(self::MEDIATYPE_VIDEO)->end();

				$youtubeField = Wrapper::create(
					TextField::create('YouTubeCode', 'YouTube')
						->setDescription('Sie können hier einen YouTube Link oder eine YouTube Video ID eingeben'),
					SwitchField::create('YouTubeAutoplay', 'Autoplay'),
					SwitchField::create('YouTubeControls', 'Steuerung anzeigen'),
					SwitchField::create('YouTubeFullscreen', 'Vollbild erlauben'),
					SwitchField::create('YouTubeLoop', 'In Dauerschleife wiedergeben'),
					SwitchField::create('YouTubeShowInfo', 'Videoinformationen anzeigen')
				)->displayIf('MediaType')->isEqualTo(self::MEDIATYPE_YOUTUBE)->end();

				$mediaField = Wrapper::create(
					DropdownField::create(
						'MediaPos',
						'Medienplatzierung',
						[
							self::MEDIAPOS_LEFT   => 'Links vom Inhalt',
							self::MEDIAPOS_RIGHT  => 'Rechts vom Inhalt',
							self::MEDIAPOS_TOP    => 'Über dem Inhalt',
							self::MEDIAPOS_BOTTOM => 'Unter dem Inhalt',
						]
					)->setDescription(
						_t(
							'WunderContent.MediaPosDesc',
							'Die Breite des Textes im Verhältnis zum Medium können Sie unter "Main" einstellen.'
						)
					),
					$imageField,
					$videoField,
					$youtubeField,
				)->displayIf('MediaType')->isNotEqualTo(self::MEDIATYPE_NONE)->end();

				$fields->addFieldsToTab(
					'Root.Media',
					[
						DropdownField::create(
							'MediaType',
							'Medientyp',
							[
								self::MEDIATYPE_NONE    => 'Kein Medium',
								self::MEDIATYPE_IMAGE   => 'Bild',
								self::MEDIATYPE_VIDEO   => 'Video',
								self::MEDIATYPE_YOUTUBE => 'YouTube',
							]
						),
						$mediaField,
						Wrapper::create(
							DropdownField::create(
								'ContentWidth',
								'Medienbreite',
								$this->getContentWidthOptions()
							)
						)->hideIf('MediaType')->isEqualTo(self::MEDIATYPE_NONE)
							->orIf('MediaPos')->isEqualTo(self::MEDIAPOS_TOP)
							->orIf('MediaPos')->isEqualTo(self::MEDIAPOS_BOTTOM)
							->end(),
					]
				);

				$fields->addFieldsToTab(
					'Root.Main',
					[
						HTMLEditorField::create('Content', 'Inhalt', $this->Content),
						SwitchField::create(
							'VerticallyCentered',
							_t('WunderContent.VerticallyCentered', 'Text vertikal zentrieren')
						),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * onbeforewrite hook
	 */
	public function onBeforeWrite()
	{
		if (
			$this->MediaType === self::MEDIATYPE_NONE ||
			!in_array($this->MediaPos, [self::MEDIAPOS_LEFT, self::MEDIAPOS_RIGHT], true)
		) {
			$this->ContentWidth = 12;
		}

		if (
			$this->MediaType !== self::MEDIATYPE_NONE &&
			$this->ContentWidth == 12 &&
			in_array($this->MediaPos, [self::MEDIAPOS_LEFT, self::MEDIAPOS_RIGHT], true)
		) {
			$this->ContentWidth = 7;
		}

		if ($this->ButtonEnabled && !$this->ButtonPageID && empty($this->ButtonLink) && !$this->ButtonFileID) {
			$this->ButtonEnabled = false;
		}

		preg_match(
			'%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
			$this->YouTubeCode,
			$match
		);

		if (isset($match[1])) {
			$this->YouTubeCode = $match[1];
		}

		if (!$this->VideoAutoplay && !$this->VideoControls) {
			$this->VideoControls = true;
		}

		parent::onBeforeWrite();
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\Content\WunderContent
	 *         instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		$item->Content = self::getLoremIpsum();
		$item->ImgID = self::url2image('https://picsum.photos/1500/1700.jpg')->ID;
		$item->write();

		return $item;
	}
}
