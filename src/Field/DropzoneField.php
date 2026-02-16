<?php

namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Assets\File;
use SilverStripe\Assets\Image;
use SilverStripe\Control\Director;
use SilverStripe\Core\Manifest\ModuleResourceLoader;
use SilverStripe\Forms\FormField;
use SilverStripe\ORM\DataList;

/**
 * Class DropzoneField.php
 */
class DropzoneField extends FormField
{
	private string $maxFileSize = '256';

	private string $maxFiles = '1';

	private string $acceptedFiles = '';

	private ?string $controllerClass = null;

	private bool $required = false;

	private string $action;

	private static array $allowed_file_extensions = [
		'.aif',
		'.cda',
		'.mid',
		'.mp3',
		'.mpa',
		'.ogg',
		'.wav',
		'.wma',
		'.wpl',
		'.7z',
		'.arj',
		'.deb',
		'.pkg',
		'.rar',
		'.rpm',
		'.tar.gz',
		'.zip',
		'.csv',
		'.dat',
		'.log',
		'.mdb',
		'.sav',
		'.sql',
		'.tar',
		'.xml',
		'.fnt',
		'.fon',
		'.otf',
		'.ttf',
		'.ai',
		'.bmp',
		'.gif',
		'.ico',
		'.jpeg',
		'.jpg',
		'.png',
		'.psd',
		'.svg',
		'.tif',
		'.tiff',
		'.rss',
		'.key',
		'.odp',
		'.pps',
		'.ppt',
		'.pptx',
		'.ods',
		'.xlr',
		'.xls',
		'.xlsx',
		'.3g2',
		'.3gp',
		'.avi',
		'.flv',
		'.h264 ',
		'.m4v',
		'.mkv',
		'.mov',
		'.mp4',
		'.mpg',
		'.mpeg',
		'.rm',
		'.swf',
		'.vob',
		'.wmv',
		'.doc',
		'.docx',
		'.odt',
		'.pdf',
		'.rtf',
		'.tex',
		'.txt',
		'.zip',
	];

	private static array $allowed_image_extensions = [
		'.gif',
		'.jpeg',
		'.webp',
		'.jpg',
		'.png',
	];

	/**
	 * Creates a new field.
	 *
	 * @param string $name                                       The internal field name, passed to forms.
	 * @param null|string|\SilverStripe\View\ViewableData $title The human-readable field label.
	 * @param mixed $value                                       The value of the field.
	 * @param string $action
	 * @param string|null $controllerClass
	 */
	public function __construct($name, $title = null, $value = null, $action = 'upload', $controllerClass = null)
	{
		parent::__construct($name, $title, $value);

		if ($controllerClass) {
			$this->controllerClass = $controllerClass;
		}

		$this->action = $action;
		$this->setImagesOnly(false);
	}

	/**
	 * @return int
	 */
	public function getFileCount(): int
	{
		return File::get()->filter('ID', explode(';', $this->value))->count();
	}

	/**
	 * @return \SilverStripe\ORM\DataList
	 */
	public function getFiles(): DataList
	{
		return File::get()->filter(
			[
				'ID'        => explode(';', $this->value),
				'ClassName' => File::class,
			]
		);
	}

	/**
	 * @return \SilverStripe\ORM\DataList
	 */
	public function getImages(): DataList
	{
		return Image::get()->filter(
			[
				'ID'        => explode(';', $this->value),
				'ClassName' => Image::class,
			]
		);
	}

	/**
	 * @param bool $imagesOnly
	 *
	 * @return \NoirAtelier\EdificePrime\Field\DropzoneField
	 */
	public function setImagesOnly(bool $imagesOnly): self
	{
		if ($imagesOnly) {
			$extensions = self::config()->get('allowed_image_extensions');
		} else {
			$extensions = self::config()->get('allowed_file_extensions');
		}

		$this->acceptedFiles = implode(',', $extensions);

		return $this;
	}

	/**
	 * @param bool $multiple
	 *
	 * @return \NoirAtelier\EdificePrime\Field\DropzoneField
	 */
	public function setMultiple(bool $multiple): self
	{
		$this->maxFiles = $multiple ? 'null' : '1';

		return $this;
	}

	/**
	 * @return bool
	 */
	public function getMultiple(): bool
	{
		return $this->maxFiles !== '1';
	}

	/**
	 * @return string
	 * @throws \RuntimeException
	 */
	public function getControllerClass(): string
	{
		if ($this->controllerClass) {
			return $this->controllerClass;
		}

		if (($form = $this->getForm()) && ($controller = $form->getController()) && $class = get_class($controller)) {
			return $class;
		}

		throw new \RuntimeException('Field needs a controller!');
	}

	/**
	 * @return string
	 */
	public function getUploadURL(): string
	{
		$controller = $this->getControllerClass();
		if (class_exists($controller)) {
			$relUrl = $controller::singleton()->Link($this->action);

			return Director::absoluteURL($relUrl);
		}

		return '';
	}

	public function getTimeout(): int
	{
		$iniVal = ini_get('max_input_time');
		if (!is_numeric($iniVal) || (int)$iniVal <= 0) {
			$iniVal = ini_get('max_execution_time');
		}

		return (int)$iniVal > 0 ? $iniVal * 1000 : 30000;
	}

	/**
	 * @param string $maxFileSize
	 *
	 * @return \NoirAtelier\EdificePrime\Field\DropzoneField
	 */
	public function setMaxFileSize(string $maxFileSize): self
	{
		$this->maxFileSize = $maxFileSize;

		return $this;
	}

	/**
	 * @return string
	 */
	public function getMaxFileSize(): string
	{
		return $this->maxFileSize;
	}

	/**
	 * @param string $maxFiles
	 *
	 * @return \NoirAtelier\EdificePrime\Field\DropzoneField
	 */
	public function setMaxFiles(string $maxFiles): self
	{
		$this->maxFiles = $maxFiles;

		return $this;
	}

	/**
	 * @return string
	 */
	public function getMaxFiles(): string
	{
		return $this->maxFiles;
	}

	/**
	 * Can be set to a comma separated list of file extensions (e.g. ".webm,.mp4,.ogg")
	 *
	 * @param string $acceptedFiles
	 *
	 * @return \NoirAtelier\EdificePrime\Field\DropzoneField
	 * @example ".webm,.mp4,.ogg"
	 */
	public function setAcceptedFiles(string $acceptedFiles): self
	{
		$this->acceptedFiles = $acceptedFiles;

		return $this;
	}

	/**
	 * @return string
	 */
	public function getAcceptedFiles(): string
	{
		return $this->acceptedFiles;
	}

	/**
	 * @return bool
	 */
	public function Required(): bool
	{
		return $this->required;
	}

	/**
	 * @param bool $required
	 *
	 * @return \NoirAtelier\EdificePrime\Field\DropzoneField
	 */
	public function setRequired(bool $required): self
	{
		$this->required = $required;

		return $this;
	}

	/**
	 * @param string $icon
	 *
	 * @return string|null
	 */
	public function MimeIconPath(string $icon = 'file'): ?string
	{
		return ModuleResourceLoader::singleton()->resolveURL("noiratelier/edificeprime: icons/mime-icons/{$icon}.png");
	}
}
