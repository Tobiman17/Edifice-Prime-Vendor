<?php

namespace NoirAtelier\EdificePrime\Extension;

use NoirAtelier\SilverStripe\DSGVOCookies\Model\CookieConsent;
use SilverStripe\Core\Extension;
use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\View\Requirements;

/**
 * Class PageControllerExtension
 *
 * @property \PageController|\NoirAtelier\EdificePrime\Extension\PageControllerExtension $owner
 */
class PageControllerExtension extends Extension
{
	public function onAfterInit(): void
	{
		if (CookieConsent::allowPerformance() && !empty(SiteConfig::current_site_config()->TrackingCode)) {
			Requirements::customScript(SiteConfig::current_site_config()->TrackingCode);
		}

		if (!empty(SiteConfig::current_site_config()->Analytics)) {
			$analyticsId = SiteConfig::current_site_config()->Analytics;
			$analyticsUrl = '//www.googletagmanager.com/gtag/js?id=' . $analyticsId;
			Requirements::javascript($analyticsUrl, ['async' => true]);
			Requirements::customScript(
				<<<JS
					window.dataLayer = window.dataLayer || [];

					function gtag() {
						dataLayer.push(arguments);
					}

					gtag('js', new Date());
					gtag('config', '$analyticsId');
					JS
			);
		}

		$request = $this->owner->getRequest();
		if (!$request) {
			return;
		}

		$ref = $request->requestVar('ref');

		if (!empty($ref)) {
			$request->getSession()->set('RefCode', $ref);
		}

		/** @var string $path */
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Skip trailing slash redirection - Apache's DirectorySlash handles this
        // This prevents redirection loops when both Apache and SilverStripe try to add trailing slashes

    }
}
