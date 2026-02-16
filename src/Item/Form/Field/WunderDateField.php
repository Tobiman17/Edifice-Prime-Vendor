<?php


namespace NoirAtelier\EdificePrime\Item\Form\Field;

use NoirAtelier\EdificePrime\Field\SwitchField;
use SilverStripe\Forms\DateField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBDate;
use SilverStripe\ORM\FieldType\DBDatetime;
use UncleCheese\DisplayLogic\Forms\Wrapper;

/**
 * Class WunderDateField.php
 *
 * @property string $MinDate
 * @property bool $MinDateToday
 * @property string $MaxDate
 */
class WunderDateField extends WunderFormField
{
	private static string $table_name = 'WunderDateField';
	private static string $singular_name = 'Datumsfeld';
	private static string $plural_name = 'Datumsfelder';

	private static array $db = [
		'MinDate' => DBDate::class,
		'MinDateToday' => DBBoolean::class,
		'MaxDate' => DBDate::class,
	];

	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$fields->removeByName(['MinDate', 'MinDateToday', 'MaxDate', 'Placeholder']);
				$fields->addFieldsToTab(
					'Root.Main',
					[
						DateField::create('MaxDate', 'Spätestes Datum'),
						SwitchField::create('MinDateToday', 'Frühestes Datum ist der aktuelle Tag'),
						Wrapper::create(DateField::create('MinDate', 'Frühestes Datum'))
							->hideIf('MinDateToday')
							->isChecked()
							->end(),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	public function beforeUpdateFormField(): FormField
	{
		$field = DateField::create($this->getName(), $this->Title)
			->addExtraClass('form-control');

		if ($this->MinDate && !$this->MinDateToday) {
			$field->setMinDate($this->MinDate);
		} elseif ($this->MinDateToday) {
			$field->setMinDate(DBDatetime::now()->Date());
		}

		if ($this->MaxDate) {
			$field->setMaxDate($this->MaxDate);
		}

		if ($this->Required) {
			$field->setAttribute('required', 'required');
		}

		return $field;
	}
}
