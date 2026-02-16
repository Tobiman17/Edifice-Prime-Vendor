<?php

//needed for BulkUpload to work

namespace Silverstripe\BulkUploadExtension;

use SilverStripe\Core\Extension;

/**
 * Class \Silverstripe\BulkUploadExtension\VersionedGridFieldItemRequestExtension
 *
 * $owner
 *
 * @property \SilverStripe\Versioned\VersionedGridFieldItemRequest|\Silverstripe\BulkUploadExtension\VersionedGridFieldItemRequestExtension $owner
 */
class VersionedGridFieldItemRequestExtension extends Extension
{
	/**
	 * @return null
	 */
	public function pushCurrent()
	{
		return null;
	}
}
