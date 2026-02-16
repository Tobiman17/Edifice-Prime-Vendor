<?php

namespace NoirAtelier\EdificePrime\Item\Form;

use SilverStripe\Admin\ModelAdmin;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;

/**
 * Class WunderFormSubmissionAdmin
 *
 */
class WunderFormSubmissionAdmin extends ModelAdmin
{

	/**
	 * @var array
	 */
	private static array $managed_models = [
		WunderFormSubmission::class,
	];

	/**
	 * @var string
	 */
	private static string $menu_title = 'Kontaktanfragen';

	/**
	 * @var string
	 */
	private static string $url_segment = 'emails';

	/**
	 * @var string
	 */
	private static string $menu_icon_class = 'font-icon-chat';

	/**
	 * @var int
	 */
	private static int $menu_priority = -10;

	/**
	 * @param int|null $id
	 * @param \SilverStripe\Forms\FieldList|null $fields
	 *
	 * @return \SilverStripe\Forms\Form
	 */
	public function getEditForm($id = null, $fields = null): Form
	{
		$form = parent::getEditForm($id, $fields);

		$gridField = $form->Fields()->fieldByName($this->sanitiseClassName($this->modelClass));
		if ($gridField instanceof GridField) {
			$gridField->getConfig()
				->removeComponentsByType(GridFieldDeleteAction::class)
				->removeComponentsByType(GridFieldAddNewButton::class);
		}

		return $form;
	}
}
