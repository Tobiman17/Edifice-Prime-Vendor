<?php

namespace NoirAtelier\EdificePrime\Item\NewsletterForm;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\Tab;
use SilverStripe\Forms\TabSet;
use SilverStripe\Forms\TextareaField;
use SilverStripe\Forms\TextField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\FieldType\DBText;
use SilverStripe\ORM\FieldType\DBVarchar;

/**
 * Class WunderNewsletterFormSubmission
 *
 * @property string $Created
 * @property string $Name
 * @property string $Tel
 * @property string $Email
 * @property string $RefCode
 * @property string $Message
 * @property int $WunderNewsletterFormID
 * @method \NoirAtelier\EdificePrime\Item\NewsletterForm\WunderNewsletterForm WunderNewsletterForm()
 */
class WunderNewsletterFormSubmission extends DataObject
{
	/**
	 * @var string
	 */
	private static string $table_name = 'WunderNewsletterFormSubmission';

	/**
	 * @var array
	 */
	private static array $db = [
		'Created' => DBVarchar::class,
		'Name'    => DBVarchar::class,
		'Tel'     => DBVarchar::class,
		'Email'   => DBVarchar::class,
		'RefCode' => DBVarchar::class,
		'Message' => DBText::class,
	];

	/**
	 * @var array
	 */
	private static array $has_one = [
		'WunderNewsletterForm' => WunderNewsletterForm::class,
	];

	/**
	 * @var array
	 */
	private static array $has_many = [];

	/**
	 * @var array
	 */
	private static array $summary_fields = [
		'Created' => 'Absendedatum',
		'Name'    => 'Name',
		'Email'   => 'E-Mail',
		'Message' => 'Nachricht',
		'RefCode' => 'RefCode',
	];

	/**
	 * @var string
	 */
	private static string $singular_name = 'Kontaktanfrage';
	/**
	 * @var string
	 */
	private static string $plural_name = 'Kontaktanfragen';

	/**
	 * CMS Fields
	 *
	 * @return FieldList
	 */
	public function getCMSFields(): FieldList
	{
		$refCodeDesc = '<br>Wenn Sie hinter ihrem Link <em>&ref=<strong>code123</strong></em>';
		$refCodeDesc .= ' hinzufügen und ein Kunde eine Anfrage stellt,';
		$refCodeDesc .= 'so erscheint der entsprechende Code hier<br><br>';

		return FieldList::create(
			TabSet::create(
				'Root',
				Tab::create(
					'Main',
					TextField::create('Created', 'Absendedatum', $this->Created)
						->setReadonly(true),
					TextField::create('Name', 'Name', $this->Name)
						->setReadonly(true),
					TextField::create('Email', 'E-Mail', $this->Name)
						->setReadonly(true),
					TextareaField::create('Message', 'Nachricht', $this->Message)
						->setReadonly(true),
					LiteralField::create('RefCodeDesc', $refCodeDesc),
					TextField::create('RefCode', 'RefCode', $this->Name)
						->setReadonly(true)
				)
			)
		);
	}
}
