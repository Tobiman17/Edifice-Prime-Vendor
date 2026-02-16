<?php


namespace NoirAtelier\EdificePrime\Item;

use SilverStripe\ORM\DataObject;

/**
 * Class WunderItemHolder.php
 *
 * @method \SilverStripe\ORM\DataObject Holder()
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\WunderItem[] WunderItems()
 */
class WunderItemHolder extends DataObject
{
	private static $table_name = 'WunderItemHolder';

	private static $has_many = [
		'WunderItems' => WunderItem::class,
	];

	private static $belongs_to = [
		'Holder' => DataObject::class,
	];
}
