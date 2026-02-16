<?php

namespace NoirAtelier\EdificePrime\Extension;

use SilverStripe\Forms\FieldList;
use SilverStripe\Core\Extension;

/**
 * Class RedirectorPageExtension
 *
 * @property \SilverStripe\CMS\Model\RedirectorPage|\NoirAtelier\EdificePrime\Extension\RedirectorPageExtension $owner
 */
class RedirectorPageExtension extends Extension
{

	/**
	 * @param \SilverStripe\Forms\FieldList $fields
	 *
	 * @return \SilverStripe\Forms\FieldList|void
	 */
	public function updateCMSFields(FieldList $fields)
	{
		$fields->removeFieldFromTab('Root.Main', 'WunderItems');
	}

	/**
	 * @param \SilverStripe\Forms\FieldList $fields
	 */
	public function afterUpdateCMSFields(FieldList $fields): void
	{
	}
}
