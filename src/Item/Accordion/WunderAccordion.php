<?php

namespace NoirAtelier\EdificePrime\Item\Accordion;

use NoirAtelier\EdificePrime\Item\WunderItem;
use NoirAtelier\EdificePrime\Wunder;
use ReflectionException;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldAddExistingAutocompleter;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\GridField\GridFieldFilterHeader;
use SilverStripe\Forms\GridField\GridFieldSortableHeader;
use Symbiote\GridFieldExtensions\GridFieldOrderableRows;

/**
 * Class WunderAccordion
 *
 * @method \SilverStripe\ORM\DataList|\NoirAtelier\EdificePrime\Item\Accordion\WunderAccordionItem[] WunderAccordionItems()
 */
class WunderAccordion extends WunderItem
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderAccordion';

	/**
	 * @var array
	 */
	private static array $has_many = [
		'WunderAccordionItems' => WunderAccordionItem::class,
	];

	private static array $cascade_deletes = [
		'WunderAccordionItems',
	];

	private static array $cascade_duplicates = [
		'WunderAccordionItems',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Aufklappbarer Inhalt';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Aufklappbarer Inhalte';

	private static string $wunder_type = 'Accordion';

	private static string $wunder_category = Wunder::CAT_CONTENT;

	private static string $wunder_description = 'Zum kompakten, verschachtelten Anzeigen von Inhalten.';

	private static string $wunder_icon = 'noiratelier/edificeprime:icons/wunder/WunderAccordion.png';

	/**
	 * @return string|null
	 */
	public function getWunderPreview(): ?string
	{
		$preview = '';
		foreach ($this->WunderAccordionItems()->sort('SortOrder ASC') as $item) {
			$preview .= $item->Title . ', ';
		}

		return $preview;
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
				$config->removeComponentsByType(
					[
						GridFieldAddExistingAutocompleter::class,
						GridFieldFilterHeader::class,
						GridFieldSortableHeader::class,
					]
				);
				$fields->addFieldToTab(
					'Root.Main',
					GridField::create(
						'WunderAccordionItems',
						'Inhalte',
						$this->WunderAccordionItems(),
						$config
					)
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * Create Example WunderItem
	 * <br>(returns null if called on WunderItem base class)
	 *
	 * @param SiteTree $holder
	 *
	 * @return \NoirAtelier\EdificePrime\Item\Accordion\WunderAccordion
	 *         instance of <b>WunderItem</b>, or <b>null</b> if called on base class
	 *
	 * @throws \SilverStripe\ORM\ValidationException
	 */
	public static function createExample(SiteTree $holder): self
	{
		/** @var self $item */
		$item = parent::createExample($holder);

		for ($i = 1; $i <= 4; $i++) {
			$temp = WunderAccordionItem::create();
			$temp->SortOrder = $i;
			$temp->HolderID = $item->ID;
			$temp->ImgID = self::url2image("https://picsum.photos/1600/900.jpg?random=$i#.jpg")->ID;
			$temp->Title = "Accordion #$i";
			$temp->Description = self::getLoremIpsum();
			$temp->Open = $i === 1;
			$temp->write();
		}

		return $item;
	}
}
