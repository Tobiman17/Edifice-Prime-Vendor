<?php

namespace NoirAtelier\EdificePrime\Extension;

use SilverStripe\Forms\GridField\GridField;

/**
 * Class RowExtraClassesGridField
 *
 * @package NoirAtelier\EdificePrime\Extension
 */
class RowExtraClassesGridField extends GridField
{
	/**
	 * @param int $total
	 * @param int $index
	 * @param \SilverStripe\ORM\DataObject $record
	 *
	 * @return array
	 */
	protected function newRowClasses($total, $index, $record)
	{
		$classes = parent::newRowClasses($total, $index, $record);
		if ($record->hasMethod('GridFieldRowClasses')) {
			$classes = array_merge($classes, $record->GridFieldRowClasses());
		}

		return $classes;
	}
}
