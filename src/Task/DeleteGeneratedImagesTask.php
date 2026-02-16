<?php


namespace NoirAtelier\EdificePrime\Task;

use League\Flysystem\FileNotFoundException;
use League\Flysystem\Filesystem;
use ReflectionMethod;
use SilverStripe\Assets\Flysystem\FlysystemAssetStore;
use SilverStripe\Assets\Image;
use SilverStripe\Assets\Storage\AssetStore;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Dev\BuildTask;
use SilverStripe\ORM\DB;
use SilverStripe\Security\Permission;
use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\PolyExecution\PolyOutput;

/**
 * Class DeleteGeneratedImagesTask
 *
 * Hack to allow removing manipulated images
 * This is needed occasionally when manipulation functions change
 * It isn't directly possible with core so this is a workaround
 *
 * @author  Bernie Hamlin <bernie@silverstripe.com>
 * @see     https://github.com/silverstripe/silverstripe-assets/issues/109
 *
 * @package NoirAtelier\EdificePrime\Task
 */
class DeleteGeneratedImagesTask extends BuildTask
{

	/**
	 * @var string
	 */
	private static $segment = 'DeleteGeneratedImagesTask';

	/**
	 * @return string
	 */
	public function getTitle(): string
	{
		return 'Delete Generated Images';
	}

	/**
	 * @return string
	 */
	public static function getDescription(): string
	{
		return 'Regenerate images for an asset - You can supply an ID to the URL (eg. ?ID=2)' .
			' - <b>Warning: super hacky - avoid if possible</b>';
	}

	/**
	 * Implementation of the BuildTask run method
	 *
	 * @param InputInterface $input
	 * @param PolyOutput $output
	 * @return int
	 */
	public function run(InputInterface $input, PolyOutput $output): int
	{
		return $this->execute($input, $output);
	}

	/**
	 * Create test jobs for the purposes of testing.
	 *
	 * @param InputInterface $input
	 * @param PolyOutput $output
	 * @throws \ReflectionException
	 * @return int
	 */
	public function execute(InputInterface $input, PolyOutput $output): int
	{
		// only allow for admins
		if (!Permission::check('ADMIN')) {
			DB::alteration_message('You do not have permission for this task', 'error');
			$output->writeln('You do not have permission for this task');

			return 1; // Return error code
		}

		// Try to get ID from input options/arguments
		$ID = null;
		if ($input->hasOption('ID')) {
			$ID = $input->getOption('ID');
		} elseif ($input->hasArgument('ID')) {
			$ID = $input->getArgument('ID');
		}

		// Fallback to request if available
		if (!$ID && isset($_REQUEST['ID'])) {
			$ID = $_REQUEST['ID'];
		}

		if (!$ID) {
			$this->deleteAll();
			$output->writeln('Deleted all generated images');

			return 0; // Success
		}

		/** @var Image $image */
		$image = Image::get()->byID($ID);

		if (!$image) {
			$message = 'No Image found with that ID';
			DB::alteration_message($message, 'error');
			$output->writeln($message);

			return 1; // Return error code
		}

		$this->deleteFor($image);
		$output->writeln("Deleted generated images for {$image->Name}");
		return 0; // Success
	}

	/**
	 * @throws \ReflectionException
	 */
	private function deleteAll(): void
	{
		/** @var Image $image */
		foreach (Image::get() as $image) {
			$this->deleteFor($image);
		}
	}

	/**
	 * @param \SilverStripe\Assets\Image $image
	 *
	 * @throws \ReflectionException
	 */
	public function deleteFor(Image $image): void
	{
		$assetValues = $image->File->getValue();

		$store = Injector::inst()->get(AssetStore::class);

		// warning - super hacky as accessing private methods
		$getID = new ReflectionMethod(FlysystemAssetStore::class, 'getFileID');
		$getID->setAccessible(true);

		$flyID = $getID->invoke($store, $assetValues['Filename'], $assetValues['Hash']);

		$getFileSystem = new ReflectionMethod(FlysystemAssetStore::class, 'getFilesystemFor');
		$getFileSystem->setAccessible(true);

		/** @var Filesystem $system */
		$system = $getFileSystem->invoke($store, $flyID);
		$findVariants = new ReflectionMethod(FlysystemAssetStore::class, 'findVariants');
		$findVariants->setAccessible(true);

		if (!$system instanceof Filesystem) {
			DB::alteration_message("Filesystem error for '{$image->Name}'", 'error');

			return;
		}

		foreach ($findVariants->invoke($store, $flyID, $system) as $variant) {
			$isGenerated = strpos($variant, '__');
			if (!$isGenerated) {
				continue;
			}

			try {
				$system->delete($variant);
			} catch (FileNotFoundException $e) {
				DB::alteration_message('File not found: ' . $e->getMessage(), 'error');
			}
		}

		DB::alteration_message("Deleted generated images for {$image->Name}", 'deleted');
	}
}
