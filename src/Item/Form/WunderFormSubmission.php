<?php

namespace NoirAtelier\EdificePrime\Item\Form;

use SilverStripe\Assets\File;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBBoolean;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;

/**
 * Class WunderFormSubmission
 *
 * @property string $Name
 * @property string $Phone
 * @property string $Email
 * @property string $RefCode
 * @property string $Message
 * @property bool $PrivacyPolicyAccepted
 * @property string $SerializedData
 * @property int $WunderFormID
 * @method \NoirAtelier\EdificePrime\Item\Form\WunderForm WunderForm()
 * @method \SilverStripe\ORM\ManyManyList|\SilverStripe\Assets\File[] Files()
 */
class WunderFormSubmission extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderFormSubmission';

	/**
	 * @var array
	 */
	private static array $db = [
		'Name'                  => DBVarchar::class,
		'Phone'                 => DBVarchar::class,
		'Email'                 => DBVarchar::class,
		'RefCode'               => DBVarchar::class,
		'Message'               => DBText::class,
		'PrivacyPolicyAccepted' => DBBoolean::class,
		'SerializedData'        => DBText::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'WunderForm' => WunderForm::class,
	];

	/**
	 * @var array
	 */
	private static array $many_many = [
		'Files' => File::class,
	];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Created' => 'Datum',
		'Name'    => 'Name',
		'Email'   => 'E-Mail',
		'Message' => 'Nachricht',
		'RefCode' => 'Ref Code',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Kontaktanfrage';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Kontaktanfragen';

	private static string $default_sort = 'Created DESC';

	/**
	 * CMS Fields
	 *
	 * @return FieldList
	 */
	public function getCMSFields(): FieldList
	{
		$this->beforeUpdateCMSFields(
			function (FieldList $fields) {
				$refCodeDesc = '<br>Wenn Sie hinter ihrem Link <em>&ref=<strong>code123</strong></em>';
				$refCodeDesc .= ' hinzufügen und ein Kunde eine Anfrage stellt,';
				$refCodeDesc .= 'so erscheint der entsprechende Code hier<br><br>';

				$fields->removeByName(
					[
						'Name',
						'Phone',
						'Email',
						'RefCode',
						'Message',
						'PrivacyPolicyAccepted',
						'SerializedData',
						'WunderFormID',
					]
				);

				$fields->addFieldsToTab(
					'Root.Main',
					[
						TextField::create('Created', 'Absendedatum'),
						LiteralField::create('RefCodeDesc', $refCodeDesc),
						TextField::create('RefCode', 'Ref Code'),
						TextField::create('Name', 'Name'),
						TextField::create('Phone', 'Telefon'),
						TextField::create('Email', 'E-Mail'),
						TextareaField::create('Message', 'Nachricht'),
					]
				);
				$fields->addFieldsToTab(
					'Root.Overview',
					[

						LiteralField::create('Overview', $this->data2html()),
					]
				);
			}
		);

		return parent::getCMSFields();
	}

	/**
	 * @return string
	 */
	public function data2html(): string
	{
		if (empty($this->SerializedData)) {
			return '';
		}

		try {
			$data = json_decode($this->SerializedData, true, 512, JSON_THROW_ON_ERROR);
		} catch (\JsonException $e) {
			return '';
		}

		$html = '';
		foreach ($data as $title => $value) {
			$html .= "<b>$title</b><br>$value<br><br>";
		}

		return $html;
	}

	/**
	 * @param null|\SilverStripe\Security\Member $member
	 *
	 * @return boolean
	 */
	public function canEdit($member = null): bool
	{
		return false;
	}
}
