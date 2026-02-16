<?php


namespace NoirAtelier\EdificePrime\Item\Form\Field;

use NoirAtelier\EdificePrime\Field\DropzoneField;
use NoirAtelier\EdificePrime\Field\SwitchField;
use NoirAtelier\EdificePrime\Item\WunderFormController;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;
use SilverStripe\Forms\NumericField;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBInt;

/**
 * Class WunderTextareaField.php
 *
 * @property int $MaxFiles
 * @property bool $ImagesOnly
 */
class WunderDropzoneField extends WunderFormField
{
	private static string $table_name = 'WunderDropzoneField';
	private static string $singular_name = 'Datei-Uploadfeld';
	private static string $plural_name = 'Datei-Uploadfelder';

	private static array $db = [
		'MaxFiles'   => DBInt::class,
		'ImagesOnly' => DBBoolean::class,
	];

	private static array $defaults = [
		'MaxFiles'   => 1,
		'ImagesOnly' => false,
	];

	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->addFieldsToTab(
					'Root.Main',
					[
						SwitchField::create('ImagesOnly', 'Nur Bilddateien'),
						NumericField::create('MaxFiles', 'Maximale Anzahl an Dateien'),
					]
				);
				$fields->removeByName('LinkedSubmitField');
				$fields->removeByName('Placeholder');
			}
		);

		return parent::getCMSFields();
	}

	public function beforeUpdateFormField(): FormField
	{
		return DropzoneField::create($this->getName(), $this->Title, null, 'upload', WunderFormController::class)
			->setMaxFiles($this->MaxFiles)
			->setMultiple($this->MaxFiles > 1)
			->setImagesOnly($this->ImagesOnly)
			->setRequired($this->Required);
	}

	protected function onBeforeWrite(): void
	{
		parent::onBeforeWrite();

		if ($this->MaxFiles < 1) {
			$this->MaxFiles = 1;
		}
	}
}
