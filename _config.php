<?php

use NoirAtelier\EdificePrime\Item\ThemeColor;
use SilverStripe\Admin\LeftAndMain;
use SilverStripe\Assets\File;
use SilverStripe\i18n\i18n;
use SilverStripe\ORM\DB;
use SilverStripe\TinyMCE\TinyMCEConfig;
use SilverStripe\Versioned\Versioned;
use SilverStripe\VersionedAdmin\ArchiveAdmin;
use SilverStripe\Admin\CMSMenu;

$editorButtons = [
	1 => [
		'removeformat',
		'|',
		'bold',
		'italic',
		'underline',
		'strikethrough',
		'|',
		'blockquote',
		'superscript',
		'subscript',
		'|',
		'alignleft',
		'aligncenter',
		'alignright',
		'alignjustify',
		'|',
		'bullist',
		'numlist',
		'outdent',
		'indent',
	],
	2 => [
		'forecolor',
		'|',
		'paste',
		'pastetext',
		'|',
		'table',
		'sslink',
		'unlink',
		'|',
		'code',
	],
	3 => [],
];

CMSMenu::remove_menu_class(ArchiveAdmin::class);
LeftAndMain::config()->set('help_link', false);
i18n::set_locale('de_DE');
File::remove_extension(Versioned::class);

$editorColors = [];
if (in_array(ThemeColor::config()->get('table_name'), DB::table_list(), true)) {
	foreach (ThemeColor::get()->map('Title', 'Color') as $title => $color) {
		$editorColors[] = $color;
		$editorColors[] = $title;
	}
}
// TinyMCE Config
$editorConfig = TinyMCEConfig::get('cms');
$editorConfig->disablePlugins('image', 'ssmedia');
$editorConfig->enablePlugins('textcolor', 'colorpicker');
$editorConfig->setOption('textcolor_map', $editorColors);

foreach ($editorButtons as $line => $buttons) {
	$editorConfig->setButtonsForLine($line, $buttons);
}
