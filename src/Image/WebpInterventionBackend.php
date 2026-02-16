<?php

/**
 * Class WebpInterventionBackend.php
 */

namespace NoirAtelier\EdificePrime\Image;

use SilverStripe\Assets\InterventionBackend;
use SilverStripe\Assets\Storage\AssetStore;

/**
 * Class WebpInterventionBackend
 *
 * @package NoirAtelier\EdificePrime\Image
 */
class WebpInterventionBackend extends InterventionBackend
{
	/**
	 * @var int
	 */
	private static $webp_default_quality = 80;

	/**
	 * @param \SilverStripe\Assets\Storage\AssetStore $assetStore
	 * @param string $filename
	 * @param string $hash
	 * @param string $variant
	 * @param array $config
	 *
	 * @return array|null
	 */
	public function writeToStore(AssetStore $assetStore, $filename, $hash = null, $variant = null, $config = []): array
    {
		$result = parent::writeToStore($assetStore, $filename, $hash, $variant, $config);
		if ($result === null) {
			return [];
		}

		$path = $assetStore->getAsURL($filename, $hash, $variant);
		$absolutePath = PUBLIC_PATH . $path;

		if (function_exists('imagewebp')) {
			[$width, $height, $type, $attr] = getimagesize($absolutePath);
			switch ($type) {
				case 2:
					if (function_exists('imagecreatefromjpeg')) {
						$img = imagecreatefromjpeg($absolutePath);
						imagewebp(
							$img,
							$this->createWebPName($absolutePath),
							self::config()->get('webp_default_quality')
						);
					}
					break;
				case 3:
					if (function_exists('imagecreatefrompng')) {
						$img = imagecreatefrompng($absolutePath);
						imagesavealpha($img, true); // save alphablending setting (important)
						imagewebp(
							$img,
							$this->createWebPName($absolutePath),
							self::config()->get('webp_default_quality')
						);
					}
			}
		}

		return $result;
	}

	/**
	 * @param $filename
	 *
	 * @return string
	 */
	public function createWebPName($filename)
	{
		$picname = pathinfo($filename, PATHINFO_FILENAME);
		$directory = pathinfo($filename, PATHINFO_DIRNAME);
		$extension = pathinfo($filename, PATHINFO_EXTENSION);

		return $directory . '/' . $picname . '+++' . $extension . '.webp';
	}
}
