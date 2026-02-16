<?php


namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridField_ActionMenuItem;
use SilverStripe\Forms\GridField\GridField_FormAction;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;

/**
 * Class GridFieldUnlinkAsDeleteAction
 *
 * This class is a {@link GridField} component that adds a delete action for
 * objects.
 *
 * This component also supports unlinking a relation instead of deleting the
 * object.
 *
 * Use the {@link $removeRelation} property set in the constructor.
 *
 * <code>
 * $action = new GridFieldUnlinkAsDeleteAction(false); // delete objects permanently
 *
 * // removes the relation to object instead of deleting
 * $action = new GridFieldUnlinkAsDeleteAction();
 * </code>
 *
 * @package NoirAtelier\EdificePrime\Field
 */
class GridFieldUnlinkAsDeleteAction extends GridFieldDeleteAction
{
	/**
	 * GridFieldUnlinkAsDeleteAction constructor.
	 *
	 * @param bool $removeRelation true if removing the item from the list, but not deleting it
	 */
	public function __construct(bool $removeRelation = true)
	{
		parent::__construct($removeRelation);
	}

	/**
	 * @param \SilverStripe\Forms\GridField\GridField $gridField
	 * @param \SilverStripe\ORM\DataObject $record
	 * @param $columnName
	 *
	 * @return string
	 */
	public function getTitle($gridField, $record, $columnName): string
	{
		$field = $this->getRemoveAction($gridField, $record, $columnName);

		if ($field) {
			return $field->getAttribute('title');
		}

		return _t(__CLASS__ . '.Delete', 'Delete');
	}

	/**
	 * @param \SilverStripe\Forms\GridField\GridField $gridField
	 * @param \SilverStripe\ORM\DataObject $record
	 * @param $columnName
	 *
	 * @return string|null
	 */
	public function getGroup($gridField, $record, $columnName): ?string
	{
		$field = $this->getRemoveAction($gridField, $record, $columnName);

		return $field ? GridField_ActionMenuItem::DEFAULT_GROUP : null;
	}

	/**
	 * @param \SilverStripe\Forms\GridField\GridField $gridField
	 * @param \SilverStripe\ORM\DataObject $record
	 * @param string $columnName
	 *
	 * @return array|string|null
	 */
	public function getExtraData($gridField, $record, $columnName)
	{
		$field = $this->getRemoveAction($gridField, $record, $columnName);

		if ($field) {
			return $field->getAttributes();
		}

		return null;
	}

	/**
	 * @param \SilverStripe\Forms\GridField\GridField $gridField
	 * @param \SilverStripe\ORM\DataObject $record
	 * @param string $columnName
	 *
	 * @return \SilverStripe\ORM\FieldType\DBHTMLText|string|null
	 */
	public function getColumnContent($gridField, $record, $columnName)
	{
		$field = $this->getRemoveAction($gridField, $record, $columnName);

		if ($field) {
			return $field->Field();
		}

		return null;
	}

	/**
	 * @param \SilverStripe\Forms\GridField\GridField $gridField
	 * @param \SilverStripe\ORM\DataObject $record
	 * @param string $columnName
	 *
	 * @return \SilverStripe\Forms\GridField\GridField_FormAction|null
	 */
    protected function getRemoveAction($gridField, $record, $columnName): ?GridField_FormAction
	{
		if ($this->getRemoveRelation()) {
			if (!$record->canEdit()) {
				return null;
			}

			$title = _t(__CLASS__ . '.Delete', 'Löschen');

			$field = GridField_FormAction::create(
				$gridField,
				'UnlinkRelation' . $record->ID,
				false,
				'unlinkrelation',
				['RecordID' => $record->ID]
			);
		} else {
			if (!$record->canDelete()) {
				return null;
			}

			$title = _t(__CLASS__ . '.RealDelete', 'Aus DB Löschen');

			$field = GridField_FormAction::create(
				$gridField,
				'DeleteRecord' . $record->ID,
				false,
				'deleterecord',
				['RecordID' => $record->ID]
			);
		}

		$extraClasses = [
			'gridfield-button-delete',
			'btn--icon-md',
			'font-icon-trash-bin',
			'btn--no-text',
			'grid-field__icon-action',
			'action-menu--handled',
		];

		$field->addExtraClass(implode(' ', $extraClasses));
		$field->setAttribute('classNames', 'gridfield-button-delete font-icon-trash');
		$field->setDescription($title);
		$field->setAttribute('aria-label', $title);

		return $field;
	}
}
