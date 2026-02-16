<?php


namespace NoirAtelier\EdificePrime\Test;

use NoirAtelier\EdificePrime\Exception\WunderItemNotFoundException;
use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use Page;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\HTTPResponse;
use SilverStripe\ErrorPage\ErrorPage;
use SilverStripe\ORM\ArrayList;
use SilverStripe\Security\Member;
use SilverStripe\Security\Security;
use SilverStripe\View\Requirements;

/**
 * Class WunderTestController.php
 *
 */
class WunderTestController extends Controller
{
	private static array $allowed_actions = [
		'index' => '->canView',
		'cleanup' => '->canView',
		'all' => '->canView',
	];

	private static string $url_segment = 'wundertest';

	private static string $wunder_test_page_title = 'WunderTest';

	public SiteTree $wunderTest;

	/**
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public function __construct()
	{
		parent::__construct();

		$this->wunderTest = $this->findOrCreateWunderTestPage();
	}

	/**
	 * @param \SilverStripe\Control\HTTPRequest $request
	 *
	 * @return \SilverStripe\Control\HTTPResponse
	 * @throws \ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function index(HTTPRequest $request): HTTPResponse
	{
		$exampleWunderItems = ArrayList::create();
		foreach (Wunder::inst()->getPossibleTypes() as $type) {
			try {
				$className = Wunder::inst()->getFullWunderItemClassName($type);
			} catch (WunderItemNotFoundException $e) {
				continue;
			}
			if (!$this->wunderTest->WunderItems()->find('ClassName', $className)) {
				/** @var WunderItem $wunderItem */
				$wunderItem = $className::createExample($this->wunderTest);
				$exampleWunderItems->add($wunderItem);
			}
		}

		Requirements::customScript('alert(\'Please clean up afterwards with "/wundertest/cleanup"\');');

		return $this->getResponse()->setBody($this->wunderTest->renderWith(['WunderTestPage', 'Page']));
	}

	/**
	 * @param \SilverStripe\Control\HTTPRequest $request
	 *
	 * @return \SilverStripe\Control\HTTPResponse
	 */
	public function all(HTTPRequest $request): HTTPResponse
	{
		return $this->getResponse()->setBody(
			$this->renderWith(
				['WunderTestController_All', 'Page'],
				['Pages' => Page::get()->filter('ClassName:not', ErrorPage::class)]
			)
		);
	}

	/**
	 * @param \SilverStripe\Control\HTTPRequest $request
	 *
	 * @return string
	 */
	public function cleanup(HTTPRequest $request): string
	{
		foreach ($this->wunderTest->WunderItems() as $wunderItem) {
			$wunderItem->delete();
		}

		/** @var SiteTree $child */
		foreach ($this->wunderTest->AllChildren() as $child) {
			$child->doUnpublish();
			$child->doArchive();
			$child->delete();
		}

		$this->wunderTest->doUnpublish();
		$this->wunderTest->doArchive();
		$this->wunderTest->delete();

		return 'Cleanup complete';
	}

	/**
	 * @return \NoirAtelier\EdificePrime\Test\WunderTestPage
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	private function findOrCreateWunderTestPage(): WunderTestPage
	{
		$title = self::config()->get('wunder_test_page_title');
		if (!$wunderTest = WunderTestPage::get()->find('Title', $title)) {
			$wunderTest = WunderTestPage::create();
			$wunderTest->Title = $title;
			$wunderTest->ShowInMenus = false;
			$wunderTest->ShowInSearch = false;
			$wunderTest->write();
		}

		return $wunderTest;
	}

	/**
	 * @param \SilverStripe\Security\Member|null $member
	 *
	 * @return bool
	 */
	public function canView(?Member $member = null): bool
	{
		if (Director::isDev()) {
			return true;
		}

		if (!$member) {
			$member = Security::getCurrentUser();
		}

		return $member && ($member->isDefaultAdmin() || $member->Email === 'noirAtelierAdmin');
	}
}
