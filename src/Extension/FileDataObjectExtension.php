<?php

namespace NoirAtelier\EdificePrime\Extension;

use SilverStripe\Core\Extension;
use SilverStripe\ORM\FieldType\DBInt;

/**
 * Class \NoirAtelier\EdificePrime\Extension\FileDataObjectExtension
 *
 * @property \SilverStripe\Assets\File|\NoirAtelier\EdificePrime\Extension\FileDataObjectExtension $owner
 * @property int $Version
 */
class FileDataObjectExtension extends Extension
{

	private static $db = [
		'Version' => DBInt::class,
	];

	private static $defaults = [
		'Version' => 1,
	];

	/**
	 * @var array
	 */
	private static $indexes = [
		'Title' => true //just make in an index for quick lookups
	];

	/**
	 * @return bool
	 */
	public function publishSingle(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function publishRecursive(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function isOnDraftOnly(): bool
	{
		return false;
	}

	/**
	 * @return bool
	 */
	public function isPublished(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function isModifiedOnDraft(): bool
	{
		return false;
	}

	/**
	 * @return bool
	 */
	public function canPublish(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function canUnpublish(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function canArchive(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function doArchive(): bool
	{
		$this->owner->delete();

		return true;
	}

	/**
	 * @param string $fromStage
	 * @param string $toStage
	 * @param bool $createNewVersion
	 *
	 * @return void
	 */
	public function copyVersionToStage($fromStage, $toStage, $createNewVersion = true): void
	{
		$this->owner->publishRecursive();
	}

	/**
	 * Write the given record to the given stage.
	 * Note: If writing to live, this will write to stage as well.
	 *
	 * @param string $stage
	 * @param bool $forceInsert
	 *
	 * @return int The ID of the record
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public function writeToStage($stage, $forceInsert = false): int
	{
		return $this->owner->write(false, $forceInsert);
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 */
	public function canRevertToLive($member = null): bool
	{
		return false;
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 */
	public function canRestoreToDraft($member = null): bool
	{
		return false;
	}

	/**
	 * @param null $member
	 *
	 * @return bool
	 */
	public function canViewVersioned($member = null): bool
	{
		return false;
	}

	/**
	 * @param $class
	 *
	 * @return bool
	 */
	public function canBeVersioned($class): bool
	{
		return false;
	}

	/**
	 * @return bool
	 */
	public function isLatestVersion(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function isLiveVersion(): bool
	{
		return true;
	}

	/**
	 * @return bool
	 */
	public function isLatestDraftVersion(): bool
	{
		return false;
	}

	/**
	 * @return bool
	 */
	public function isArchived(): bool
	{
		return false;
	}

	/**
	 * @return bool
	 */
	public function isOnDraft(): bool
	{
		return false;
	}

	/**
	 * @return bool
	 */
	public function isOnLiveOnly(): bool
	{
		return true;
	}
}
