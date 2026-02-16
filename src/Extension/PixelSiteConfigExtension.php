<?php

namespace NoirAtelier\EdificePrime\Extension;

use NoirAtelier\EdificePrime\Field\GridFieldConfig_InlineRelationEditor;
use NoirAtelier\EdificePrime\Item\FooterLink;
use NoirAtelier\EdificePrime\Item\HeadingOption;
use NoirAtelier\EdificePrime\Item\ThemeColor;
use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Item\WunderItemHolder;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Director;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\Model\ArrayData;
use SilverStripe\ORM\ArrayList;
use SilverStripe\Core\Extension;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;
use SilverStripe\ORM\ValidationException;
use SilverStripe\Security\Security;
use SilverStripe\SiteConfig\SiteConfig;
use TractorCow\Colorpicker\Color;
use TractorCow\Colorpicker\Forms\ColorField;
use Symbiote\GridFieldExtensions\GridFieldEditableColumns;


/**
 * Class PixelSiteConfigExtension
 *
 * @property \SilverStripe\SiteConfig\SiteConfig|\NoirAtelier\EdificePrime\Extension\PixelSiteConfigExtension $owner
 * @property string $Street
 * @property string $City
 * @property string $ZIP
 * @property string $Country
 * @property string $Tel
 * @property string $Fax
 * @property string $Email
 * @property string $SetFrom
 * @property string $Analytics
 * @property string $TrackingCode
 * @property string $RecaptchaKey
 * @property string $RecaptchaSecret
 * @property float $RecaptchaMinScore
 * @property string $PrimaryColor
 * @property string $ErrorPageNotFoundContent
 * @property string $ErrorPageSeverErrorContent
 * @property string $GoogleBackendApiKey
 * @property string $GoogleFrontendApiKey
 * @property string $FacebookLink
 * @property string $YouTubeLink
 * @property string $InstagramLink
 * @property string $PinterestLink
 * @property string $LinkedInLink
 * @property string $XingLink
 * @property string $TwitterLink
 * @property int $LogoID
 * @property int $PrintableLogoID
 * @property int $FaviconID
 * @property int $BottomWunderItemHolderID
 * @method \SilverStripe\Assets\Image Logo()
 * @method \SilverStripe\Assets\Image PrintableLogo()
 * @method \SilverStripe\Assets\Image Favicon()
 * @method \NoirAtelier\EdificePrime\Item\WunderItemHolder BottomWunderItemHolder()
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\FooterLink[] FooterLinks()
 */
class PixelSiteConfigExtension extends Extension
{
	public const PAGESTYLE_ITEMSASSECTIONS = 'ItemsAsSections';
	public const PAGESTYLE_PAGESASSECTIONS = 'PagesAsSections';
	public const PAGESTYLE_CLASSICONEPAGE = 'ClassicOnePage';

	/**
	 * @config
	 * @var array
	 */
	private static array $social_icons = [
		'FacebookLink'  => 'fab fa-facebook',
		'YouTubeLink'   => 'fab fa-youtube',
		'InstagramLink' => 'fab fa-instagram',
		'PinterestLink' => 'fab fa-pinterest',
		'LinkedInLink'  => 'fab fa-linkedin',
		'XingLink'      => 'fab fa-xing',
		'TwitterLink'   => 'fab fa-twitter'
	];

	/**
	 * @var array
	 */
	private static array $db = [
		'Street'                     => DBVarchar::class,
		'City'                       => DBVarchar::class,
		'ZIP'                        => DBVarchar::class,
		'Country'                    => DBVarchar::class,
		'Tel'                        => DBVarchar::class,
		'Fax'                        => DBVarchar::class,
		'Email'                      => DBVarchar::class,
		'SetFrom'                    => DBVarchar::class,
		'Analytics'                  => DBVarchar::class,
		'TrackingCode'               => 'HTMLText',
		'RecaptchaKey'               => DBText::class,
		'RecaptchaSecret'            => DBText::class,
		'RecaptchaMinScore'          => 'Decimal(2,1,0.5)',
		'PrimaryColor'               => Color::class,
		'ErrorPageNotFoundContent'   => 'HTMLText',
		'ErrorPageSeverErrorContent' => 'HTMLText',
		'GoogleBackendApiKey'        => DBVarchar::class,
		'GoogleFrontendApiKey'       => DBVarchar::class,
		'FacebookLink'               => DBVarchar::class,
		'YouTubeLink'                => DBVarchar::class,
		'InstagramLink'              => DBVarchar::class,
		'PinterestLink'              => DBVarchar::class,
		'LinkedInLink'               => DBVarchar::class,
		'XingLink'                   => DBVarchar::class,
		'TwitterLink'                => DBVarchar::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'Logo'                   => Image::class,
		'PrintableLogo'          => Image::class,
		'Favicon'                => Image::class,
		'BottomWunderItemHolder' => WunderItemHolder::class,
	];

	/**
	 * @var array
	 */
	private static array $owns = [
		'Logo',
		'PrintableLogo',
		'Favicon',
	];

	/**
	 * @var array
	 */
	private static array $has_many = [
		'FooterLinks' => FooterLink::class,
	];

	/**
	 * @var array
	 */
	private static array $defaults = [
		'PrimaryColor'               => '265A93',
		'RecaptchaMinScore'          => '0.5',
		'ErrorPageNotFoundContent'   => '<h1>404</h1><p>Leider konnte diese Seite nicht gefunden werden</p>',
		'ErrorPageSeverErrorContent' => '<h1>500</h1><p>Leider ist hier ein Fehler aufgetreten!</p>' .
			'<p>Bitte probieren Sie es sp&auml;ter noch einmal oder kontaktieren Sie den Seitenbetreiber.</p>',
		'Tagline'                    => null,
	];

	/**
	 * @return array
	 */
	public function PageOptions(): array
	{
		return [
			'PagesAsSections' => 'Seiten werden als Sections angezeigt',
			'ItemsAsSections' => 'Elemente werden als Sections angezeigt',
			'ClassicOnePage'  => 'Klassische One Page Seite',
		];
	}

	/**
	 * @return ArrayList
	 */
	public function getSocialLinks(): ArrayList
	{
		$list = ArrayList::create();

		foreach (SiteConfig::config()->get('social_icons') as $key => $icon) {
			if (!empty($this->getOwner()->$key)) {
				$list->add(
					ArrayData::create(
						[
							'Icon' => $icon,
							'Link' => $this->getOwner()->$key,
						]
					)
				);
			}
		}

		return $list;
	}

	/**
	 * @param FieldList $fields
	 */
	public function updateCMSFields(FieldList $fields): void
	{
		$footerLinkGFC = GridFieldConfig_InlineRelationEditor::create();
		$footerLinkGFC->addComponent(new GridFieldEditableColumns());
		$footerLinkGFC->getComponentByType(GridFieldEditableColumns::class)
			->setDisplayFields(
				[
					'LinkedPageID' => [
						'title'    => 'Seite',
						'callback' => static function ($record, $column, $grid) {
							return DropdownField::create($column, 'Seite', SiteTree::get()->map(), $record->ID);
						},
					],
				]
			);

		$fields->addFieldsToTab(
			'Root.Footer',
			[
				LiteralField::create(
					'SpacerF1',
					'<h2>Footer Menü</h2>' .
					'<p>Diese Seiten werden im Footer verlinkt.</p><br>'
				),
				GridField::create(
					'FooterLinks',
					'Footer Link',
					$this->owner->FooterLinks(),
					$footerLinkGFC
				),
				LiteralField::create(
					'Spacer2',
					'<br><br><br><h2>Inhalt über Footer</h2>' .
					'<p>Diese Elemente werden auf jeder Seite überhalb des Footers angezeigt.</p><br>'
				),
				WunderItem::getWunderItemGridField(
					'BottomWunderItemHolder.WunderItems',
					'Inhalt über Footer',
					$this->owner->BottomWunderItemHolder()->WunderItems(),
					true
				),
			]
		);

		$config = GridFieldConfig_RecordEditor::create();
		$config2 = GridFieldConfig_RecordEditor::create();
		$currentUser = Security::getCurrentUser();
		if ($currentUser && !$currentUser->isDefaultAdmin()) {
			$config->removeComponentsByType(GridFieldDeleteAction::class);
			$config2->removeComponentsByType(GridFieldDeleteAction::class);
		}

		$fields->addFieldToTab(
			'Root.Farben',
			GridField::create('Colors', 'Farben', ThemeColor::get(), $config)
		);

		$fields->addFieldToTab(
			'Root.Überschriften',
			GridField::create('Styles', 'Überschriften', HeadingOption::get(), $config2),
		);

		$addressData = [
			'Street'  => 'Straße',
			'ZIP'     => 'Postleitzahl',
			'City'    => 'Ort',
			'Country' => 'Land',
			'Tel'     => 'Telefonnummer',
			'Fax'     => 'Faxnummer',
			'Email'   => 'E-Mail-Adresse',
		];

		$fields->addFieldToTab(
			'Root.Adresse',
			LiteralField::create(
				'allgemeine-daten',
				'<h3 style="padding-bottom: 10px; border-bottom: 1px solid #ccc;">Allgemeine Daten</h3>'
			)
		);

		foreach ($addressData as $var => $val) {
			$fields->addFieldToTab(
				'Root.Adresse',
				TextField::create($var, $val)
			);
		}

		$fields->dataFieldByName('Email')->setDescription('An diese E-Mail werden Kontaktformulare gesendet.');

		$fields->addFieldsToTab(
			'Root.Main',
			[
				UploadField::create('Logo', 'Navigations Logo')
					->setDescription(
						_t(
							'PixelSiteConfigExtension.LogoDesc',
							'Dieses Logo auf der Website (z.B. in der Navigation) verwendet.'
						)
					),
				UploadField::create('PrintableLogo', 'Druckbares Logo')
					->setDescription(
						_t(
							'PixelSiteConfigExtension.PrintableLogoDesc',
							'Dieses Logo wird in E-Mails und PDFs verwendet.'
						)
					),
				UploadField::create('Favicon', 'Favicon'),
				ColorField::create('PrimaryColor', 'Designfarbe')
					->setDescription(
						_t(
							'PixelSiteConfigExtension.PrimaryColorDesc',
							'Dieses Farbe wird z.B vom Browser als Hintergrund für die Titelleiste verwendet.'
						)
					),
			]
		);

		$fields->addFieldToTab(
			'Root.Adresse',
			TextField::create('SetFrom', 'Absendeadressen für Kontaktformulare')
		);

		$fields->addFieldsToTab(
			'Root.SocialMedia',
			[
				LiteralField::create(
					'SocialMediaInfo',
					'<p class="alert alert-info" style="display: block;">' .
					_t(
						'PixelSiteConfigExtension.SocialMediaInfo',
						'Diese Links werden in Form von Icons an diversen Stellen auf der Webseite angezeigt.'
					) .
					'</p>'
				),
				TextField::create('FacebookLink', 'Facebook Link'),
				TextField::create('YouTubeLink', 'YouTube Link'),
				TextField::create('InstagramLink', 'Instagram Link'),
				TextField::create('PinterestLink', 'Pinterest Link'),
				TextField::create('LinkedInLink', 'LinkedIn Link'),
				TextField::create('XingLink', 'Xing Link'),
				TextField::create('TwitterLink', 'Twitter Link'),

			]
		);

		$fields->addFieldsToTab(
			'Root.Codes',
			[
				TextField::create('Analytics', 'Google Analytics Tracking ID'),
				TextareaField::create('TrackingCode', 'Eigener Tracking-Code')
					->setDescription('Hier ist nur JavaScript Code erlaubt.'),
				LiteralField::create('RecaptchaExplanation', '<br><b>reCAPTCHA</b><br>'),
				TextField::create('RecaptchaKey', 'Websiteschlüssel'),
				TextField::create('RecaptchaSecret', 'Geheimer Schlüssel'),
				NumericField::create('RecaptchaMinScore', 'Minimaler Score')
					->setScale(1)
					->setAttribute('min', '0.0')
					->setAttribute('max', '1.0')
					->setHTML5(true)
					->setDescription('Zahl zwischen 0.0 und 1.0'),
				LiteralField::create('GoogleAPIKeys', '<br><b>Google API Schlüssel</b><br>'),
				TextField::create('GoogleBackendApiKey', 'Google Backend API Key')
					->setDescription('Google Static Map & Geocode APIs - beschränkt auf Server IP'),
				TextField::create('GoogleFrontendApiKey', 'Google Frontend API Key')
					->setDescription('Javascript Maps API - beschränkt auf URL'),
			]
		);

		$fields->removeByName('Access');

		$fields->addFieldToTab(
			'Root.Fehlerseite',
			HTMLEditorField::create(
				'ErrorPageNotFoundContent',
				'Fehlerseite-Inhalt (z.B. wenn Seite nicht gefunden wird)',
				$this->owner->ErrorPageNotFoundContent
			)
		);
		$fields->addFieldToTab(
			'Root.Fehlerseite',
			HTMLEditorField::create(
				'ErrorPageSeverErrorContent',
				'Fehlerseite-Inhalt (bei Server-Fehler)',
				$this->owner->ErrorPageSeverErrorContent
			)
		);
	}

	/**
	 *
	 */
	public function onBeforeWrite(): void
	{
		try {
			if ($this->owner->BottomWunderItemHolderID === 0) {
				$holder = WunderItemHolder::create();
				$holder->write();
				$this->owner->BottomWunderItemHolderID = $holder->ID;
			}
		} catch (ValidationException $e) {
			user_error($e);
		}

		parent::onBeforeWrite();
	}

	/**
	 * @return false|string
	 */
	public function getAbsoluteURLForEmail()
	{
		return substr(Director::absoluteBaseURL(), 0, -1);
	}
}
