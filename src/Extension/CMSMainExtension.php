<?php

namespace NoirAtelier\EdificePrime\Extension;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\Form;

/**
 * Class \NoirAtelier\EdificePrime\Extension\CMSMainExtension
 *
 * $owner
 *
 * @property \SilverStripe\CMS\Controllers\CMSMain|\NoirAtelier\EdificePrime\Extension\CMSMainExtension $owner
 */
class CMSMainExtension extends Extension
{
	/**
	 * @param Form $form
	 */
	public function updateEditForm($form): void
	{
		$classNameField = $form->Fields()->dataFieldByName('ClassName');
		if ($classNameField) {
            $className = $classNameField->getValue();
            if ($className && class_exists($className)) {
				$form->Fields()->removeByName(['SilverStripeNavigator']);
				$form->removeExtraClass('cms-previewable');
			}
		}
	}
}
