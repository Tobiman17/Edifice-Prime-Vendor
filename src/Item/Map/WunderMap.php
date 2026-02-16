<?php

namespace NoirAtelier\EdificePrime\Item\Map;

use NoirAtelier\EdificePrime\Extension\PixelSiteConfigExtension;
use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use SilverStripe\Assets\Folder;
use SilverStripe\Assets\Image;
use SilverStripe\Control\Controller;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\ToggleCompositeField;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\ValidationException;
use SilverStripe\SiteConfig\SiteConfig;

/**
 * Class WunderMap
 *
 * @property string $Lat
 * @property string $Lng
 * @property string $Description
 * @property int $Zoom
 * @property string $ScrollWheel
 * @property int $PreviewImageID
 * @method \SilverStripe\Assets\Image PreviewImage()
 */
class WunderMap extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderMap';

	/**
	 * @var string
	 */
	private static string $singular_name = 'Google Map';

	/**
	 * @var string
	 */
	private static string $plural_name = 'Google Maps';

	/**
	 * @var array
	 */
	private static array $db = [
		'Lat'         => DBText::class,
		'Lng'         => DBText::class,
		'Description' => 'HTMLText',
		'Zoom'        => DBInt::class,
		'ScrollWheel' => DBText::class,
	];

	/**
	 * @var array
	 */
	private static array $example_data = [
		'Lat'         => '48.247463',
		'Lng'         => '14.303408',
		'Zoom'        => 8,
		'ScrollWheel' => 'false',
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'PreviewImage' => Image::class,
	];

	/**
	 * @var array
	 */
	private static array $owns = [
		'PreviewImage',
	];

	/**
	 * @var array
	 */
	private static array $cascade_deletes = [
		'PreviewImage',
	];

	private static array $cascade_duplicates = [
		'PreviewImage',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Title',
	];

	private static string $wunder_type = 'Map';

	private static string $wunder_category = Wunder::CAT_EXTRA;

	private static string $wunder_description = 'Google Maps-Karte.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderMap.png';

	/**
	 * @return DBHTMLText|null
	 */
	public function getWunderPreview(): DBHTMLText
	{
		if ($this->PreviewImageID > 0 && $this->PreviewImage()->exists()) {
			return DBHTMLText::create()
				->setValue('<img src="' . $this->PreviewImage()->Link() . '" class="img-fluid">');
		}

		return DBHTMLText::create()->setValue('n/a');
	}

	/**
	 * @return array
	 */
	public function getMapZoomList(): array
	{
		return [
			1  => '1 (Weltansicht)',
			2  => '2',
			3  => '3',
			4  => '4',
			5  => '5 (Europa)',
			6  => '6',
			7  => '7',
			8  => '8 (Österreich)',
			9  => '9',
			10 => '10',
			11 => '11 (Bundesland)',
			12 => '12',
			13 => '13',
			14 => '14 (Stadt)',
			15 => '15',
			16 => '16 (nähere Straßenumgebung)',
			17 => '17',
			18 => '18',
			19 => '19',
			20 => '20',
			21 => '21 (einzelnes Haus)',
		];
	}

	/**
	 * @return array
	 */
	public function getMapScrollWheel(): array
	{
		return [
			'false' => 'nein',
			'true'  => 'ja',
		];
	}

	/**
	 * @return \SilverStripe\Forms\FieldList
	 * @throws \ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->addFieldsToTab(
					'Root.Main',
					[
						TextField::create('Lat', 'Breitengrad', $this->Lat),
						TextField::create('Lng', 'Längengrad', $this->Lng),
						ToggleCompositeField::create(
							'Address_geocode',
							'Längen- und Breitengrade von Adresse',
							[
								TextField::create('Address[zip]', 'PLZ'),
								TextField::create('Address[city]', 'Stadt'),
								TextField::create('Address[street]', 'Straße'),
							]
						),
						DropdownField::create('Zoom', 'Zoom-Stufe', $this->getMapZoomList())->setValue($this->Zoom),
						DropdownField::create('ScrollWheel', 'Mouse-Scrolling in Map', $this->getMapScrollWheel())
							->setValue($this->ScrollWheel),
						HTMLEditorField::create('Description', 'Beschreibung des Standortes', $this->Description),
					]
				);

				$fields->removeFieldFromTab('Root.Design', 'Color');
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @param $zip
	 * @param $city
	 * @param $street
	 */
	public function setLatLngByAddress($zip, $city, $street): void
	{
		/** @var SiteConfig|PixelSiteConfigExtension $siteConfig */
		$siteConfig = SiteConfig::current_site_config();
		$xmlBaseURL = 'https://maps.google.com/maps/api/geocode/xml';
		$xmlURLParams = [
			'address' => [
				$zip,
				$city,
				$street,
			],
			'sensor'  => 'true',
			'key'     => $siteConfig->GoogleBackendApiKey,
		];

		$xmlUrl = $this->buildRequestURL($xmlBaseURL, $xmlURLParams);

		$xmlStr = $this->file_get_contents_curl($xmlUrl);

		$xmlObj = simplexml_load_string($xmlStr);
		$arrXml = $this->objectsIntoArray($xmlObj);
		if (isset($arrXml['result']['geometry'])) {
			$this->Lat = $arrXml['result']['geometry']['location']['lat'];
			$this->Lng = $arrXml['result']['geometry']['location']['lng'];
		} elseif (isset($arrXml['result'][0]['geometry'])) {
			$this->Lat = $arrXml['result'][0]['geometry']['location']['lat'];
			$this->Lng = $arrXml['result'][0]['geometry']['location']['lng'];
		}
	}

	/**
	 *
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public function onBeforeWrite(): void
	{
		parent::onBeforeWrite();

		$config = SiteConfig::current_site_config();
		$requestarray = Controller::curr()->getRequest()->requestVar('Address');
		if (
			$requestarray &&
			is_array(array_filter($requestarray)) &&
			!empty($requestarray['zip']) &&
			!empty($requestarray['city']) &&
			!empty($requestarray['street'])
		) {
			$this->setLatLngByAddress(
				$requestarray['zip'],
				$requestarray['city'],
				$requestarray['street']
			);
		} elseif ((!$this->Lat || !$this->Lng) && $config->Street) {
			$this->setLatLngByAddress(
				$config->ZIP,
				$config->City,
				$config->Street
			);
		}

		if ($this->isChanged('Lat') || $this->isChanged('Lng')) {
			$this->PreviewImageID = $this->generatePreviewImage();
		}
	}

	/**
	 * @return int
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	private function generatePreviewImage(): int
	{
		$zoom = $this->Zoom;
		$lat = $this->Lat;
		$lng = $this->Lng;
		/** @var SiteConfig|PixelSiteConfigExtension $siteConfig */
		$siteConfig = SiteConfig::current_site_config();
		$imgBaseURL = 'https://maps.googleapis.com/maps/api/staticmap';
		$params = [
			'center'  => "$lat,$lng",
			'zoom'    => $zoom,
			'size'    => '640x120',
			'maptype' => 'roadmap',
			'markers' => "color:red|$lat,$lng",
			'key'     => $siteConfig->GoogleBackendApiKey,
		];
		$imgURL = $this->buildRequestURL($imgBaseURL, $params);

		$imgFolder = $this->findOrMakeOutputFolder('WunderMap');
		$pi = Image::create();
		$pi->setFromString(
			$this->file_get_contents_curl($imgURL),
			'WunderMapPreview_' . $this->ID . '_' . time() . '.png'
		);
		$pi->ParentID = $imgFolder->ID;

		return $pi->write();
	}

	private function findOrMakeOutputFolder(string $path): Folder
	{
		$path = BASE_PATH . "/public/assets/$path";
		if (
			!is_dir($path) &&
			!mkdir($concurrentDirectory = $path, 0777, true) &&
			!is_dir($concurrentDirectory)
		) {
			throw new \RuntimeException(sprintf('Directory "%s" was not created', $concurrentDirectory));
		}

		return $this->getOutputFolder($path);
	}

	/**
	 * @param string $path
	 *
	 * @return \SilverStripe\Assets\Folder
	 */
	private function getOutputFolder(string $path): Folder
	{
		$folderName = explode('/', $path);
		$folder = Folder::find_or_make($folderName[count($folderName) - 1]);

		if (!$folder) {
			throw new \RuntimeException(sprintf('Directory was not created'));
		}

		$folder->OwnerID = 1;

		if ($folder->isChanged() || !$folder->isInDB()) {
			try {
				$folder->write();
			} catch (ValidationException $e) {
				throw new \RuntimeException(sprintf('Directory was not created'));
			}
			$folder->publishRecursive();
		}

		return $folder;
	}

	/**
	 * @param string $baseURL
	 * @param array $params
	 *
	 * @return bool|string
	 */
	private function buildRequestURL(string $baseURL, array $params)
	{
		$url = $baseURL;
		$url .= '?';

		foreach ($params as $k => $v) {
			if (is_array($v)) {
				foreach ($v as &$val) {
					$val = urlencode($val);
				}
				unset($val);
				$v = implode('+', $v);
			} else {
				$v = urlencode($v);
			}
			$url .= $k . '=' . $v;
			$url .= '&';
		}

		return substr($url, 0, -1);
	}

	/**
	 * @param $url
	 *
	 * @return bool|string
	 */
	private function file_get_contents_curl($url)
	{
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		curl_setopt($ch, CURLOPT_URL, $url);
		$data = curl_exec($ch);
		curl_close($ch);

		return $data;
	}

	/**
	 * @param       $arrObjData
	 * @param array $arrSkipIndices
	 *
	 * @return array
	 */
	public function objectsIntoArray($arrObjData, $arrSkipIndices = []): array
	{
		$arrData = [];

		// if input is object, convert into array
		if (is_object($arrObjData)) {
			$arrObjData = get_object_vars($arrObjData);
		}

		if (is_array($arrObjData)) {
			foreach ($arrObjData as $index => $value) {
				if (is_object($value) || is_array($value)) {
					$value = $this->objectsIntoArray($value, $arrSkipIndices); // recursive call
				}
				if (in_array($index, $arrSkipIndices, false)) {
					continue;
				}
				$arrData[$index] = $value;
			}
		}

		return $arrData;
	}
}
