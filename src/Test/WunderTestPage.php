<?php


namespace NoirAtelier\EdificePrime\Test;

use SilverStripe\Control\Director;

/**
 * Class WunderTestPage.php
 *
 */
class WunderTestPage extends \Page
{
	private static string $table_name = 'WunderTestPage';

	private static array $defaults = [
		'Robots' => 'noindex,nofollow',
	];

	/**
	 * @param null $member
	 * @param array $context
	 *
	 * @return bool
	 */
	public function canCreate($member = null, $context = []): bool
	{
		return false;
	}

	/**
	 * @param \SilverStripe\Security\Member|null $member
	 *
	 * @return bool
	 */
	public function canEdit($member = null): bool
	{
		return Director::isDev() || ($member && $member->isDefaultAdmin());
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 */
	public function canAddChildren($member = null): bool
	{
		return false;
	}
}
