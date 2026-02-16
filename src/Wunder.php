<?php

namespace NoirAtelier\EdificePrime;

use NoirAtelier\EdificePrime\Exception\InvalidThemeException;
use NoirAtelier\EdificePrime\Exception\WunderItemNotFoundException;
use NoirAtelier\EdificePrime\Item\WunderItem;
use SilverStripe\Core\ClassInfo;
use SilverStripe\View\SSViewer;
use SilverStripe\View\ThemeResourceLoader;
use Symfony\Component\Yaml\Yaml;

/**
 * Class Wunder.php
 * <br><br>
 * <b>✨ This class is full of miracles ✨</b>
 *
 * @package NoirAtelier\EdificePrime
 */
final class Wunder
{
	public const CAT_CONTENT = 'Content';
	public const CAT_TEASER = 'Teaser';
	public const CAT_IMAGES = 'Images';
	public const CAT_EXTRA = 'Extra';

	private static $instance;

	protected $themeConfig;

	protected array $baseCategories;

	/**
	 * @return \NoirAtelier\EdificePrime\Wunder
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public static function inst(): Wunder
	{
		return self::$instance ?: self::$instance = new self();
	}

	/**
	 * Set instance
	 *
	 * @param \NoirAtelier\EdificePrime\Wunder $instance
	 */
	public static function set_instance(self $instance): void
	{
		self::$instance = $instance;
	}

	/**
	 * Wunder constructor.
	 *
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function __construct()
	{
		$this->themeConfig = $this->parseThemeConfig($this->getCurrentTheme());

		$this->baseCategories = [
			self::CAT_CONTENT => _t('Wunder.TypeCategoryContent', 'Inhaltselemente'),
			self::CAT_TEASER  => _t('Wunder.TypeCategoryTeaser', 'Verlinkungselemente'),
			self::CAT_IMAGES  => _t('Wunder.TypeCategoryImages', 'Bildelemente'),
			self::CAT_EXTRA   => _t('Wunder.TypeCategoryExtra', 'Spezialelemente'),
		];
	}

	/**
	 * Theme setting getter (gets values defined in wunder_config.yml -> OptionalSettings)
	 *
	 * @param string $name name of setting
	 *
	 * @return string|null
	 */
	public function getSetting($name): ?string
	{
		return $this->themeConfig['OptionalSettings'][$name] ?? null;
	}

	/**
	 * Get all theme settings
	 *
	 * @return array
	 */
	public function getThemeSettings(): array
	{
		return $this->themeConfig['OptionalSettings'] ?? [];
	}

	/**
	 * @param string $key
	 *
	 * @return mixed|null
	 */
	public function getThemeSetting(string $key)
	{
		$settings = $this->getThemeSettings();

		return $settings[$key] ?? null;
	}

	/**
	 * Get possible wunderitem types for theme
	 * e.g. WunderContent, WunderQuote, ...
	 *
	 * @return array
	 */
	public function getPossibleTypes(): array
	{
		return $this->themeConfig['AllowedWunderItems'] ?? [];
	}

	/**
	 * @return string
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCurrentTheme(): string
	{
		foreach (SSViewer::config()->uninherited('themes') as $theme) {
			if (strpos($theme, '$') === false) {
				return $theme;
			}
		}

		throw new InvalidThemeException('There is no theme set! Maybe you forgot to set one?');
	}

	/**
	 * Includes config file of current theme
	 *
	 * @param string $theme
	 *
	 * @return mixed
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	private function parseThemeConfig(string $theme)
	{
		$wunderCfgPath = BASE_PATH . DIRECTORY_SEPARATOR .
			ThemeResourceLoader::inst()->getPath($theme) .
			DIRECTORY_SEPARATOR . 'wunder_config.yml';

		if (!file_exists($wunderCfgPath)) {
			throw new InvalidThemeException(
				'The given theme "' . $theme . '" has no wunder_config.yml! Please create one.'
			);
		}

		return Yaml::parseFile($wunderCfgPath);
	}

	/**
	 * Get wunder item categories (used in WunderItem)
	 *
	 * @return array|string
	 */
	public function getTypeCategories()
	{
		return $this->baseCategories;
	}

	/**
	 * @param string $category
	 *
	 * @return string
	 */
	public function getTypeCategoryName(string $category): string
	{
		if ($category !== null && !isset($this->baseCategories[$category])) {
			user_error(
				'TypeCategory ' . $category . ' is invalid!' .
				' (must be one of: ["' . implode('","', array_keys($this->baseCategories)) . '"])',
				E_USER_ERROR
			);
		}

		return $this->baseCategories[$category];
	}

	/**
	 * @param string $shortClass
	 *
	 * @return string
	 *
	 * @throws \NoirAtelier\EdificePrime\Exception\WunderItemNotFoundException
	 * @throws \ReflectionException
	 */
	public function getFullWunderItemClassName(string $shortClass): string
	{
		foreach (ClassInfo::subclassesFor(WunderItem::class) as $class) {
			$parts = explode('\\', $class);
			if ($class !== self::class && $parts[count($parts) - 1] === $shortClass) {
				return $class;
			}
		}

		throw new WunderItemNotFoundException("WunderItem \"$shortClass\" could not be found!");
	}
}
