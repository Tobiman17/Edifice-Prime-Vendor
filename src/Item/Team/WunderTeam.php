<?php

namespace NoirAtelier\EdificePrime\Item\Team;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use Colymba\BulkUpload\BulkUploader;
use ReflectionException;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use SilverStripe\ORM\FieldType\DBHTMLText;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

/**
 * Class WunderTeam
 *
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Team\WunderTeamItem[] WunderTeamItems()
 */
class WunderTeam extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderTeam';

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderTeamItems' => WunderTeamItem::class,
	];

	private static array $cascade_deletes = [
		'WunderTeamItems',
	];

	private static array $cascade_duplicates = [
		'WunderTeamItems',
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Thumbnail',
		'Title',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Team';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Teams';

	private static string $wunder_type = 'Team';

	private static string $wunder_category = Wunder::CAT_EXTRA;

	private static string $wunder_description = 'Mitarbeiter / Ansprechpartner mit Bild.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderTeam.png';

	/**
	 * @return mixed|\SilverStripe\ORM\FieldType\DBHTMLText|null
	 */
	public function getWunderPreview(): DBHTMLText
	{
		$preview = '<ul>';
		foreach ($this->WunderTeamItems() as $item) {
			$preview .= '<li>';
			$preview .= $item->Title ?? '<i>Kein Name</i>';
			if ($item->Position) {
				$preview .= ' (' . $item->Position . ')';
			}
			$preview .= '</li>';
		}
		$preview .= '</ul>';

		return DBHTMLText::create()->setValue($preview);
	}

	/**
	 * @return FieldList
	 * @throws ReflectionException
	 * @throws \NoirAtelier\EdificePrime\Exception\InvalidThemeException
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$config = GridFieldConfig_RelationEditor::create(50);
				$config->addComponent(new GridFieldOrderableRows('SortOrder'));
				$config->addComponent(new BulkUploader());
				$config->removeComponentsByType(
					[
						GridFieldAddExistingAutocompleter::class,
						GridFieldFilterHeader::class,
						GridFieldSortableHeader::class,
					]
				);

				$fields->addFieldToTab(
					'Root.Main',
					GridField::create('WunderTeamItems', 'Teammitglieder', $this->WunderTeamItems(), $config)
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param \SilverStripe\CMS\Model\SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\Team\WunderTeam
	 *          instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		for ($i = 1; $i <= 10; $i++) {
			$temp = WunderTeamItem::create();
			$temp->SortOrder = $i;
			$temp->HolderID = $item->ID;
			$temp->ImgID = self::url2image("https://picsum.photos/1600/900.jpg?random=$i#.jpg")->ID;
			$temp->Title = "Team Member #$i";
			$temp->Position = "Position #$i";
			$temp->Email = 'tobi.angermair@gmail.com';
			$temp->Tel = '0123 4567890';
			$temp->write();
		}

		return $item;
	}
}
