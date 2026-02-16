<?php

namespace NoirAtelier\EdificePrime\Field;

use SilverStripe\Forms\GridField\GridFieldConfig;
use SilverStripe\Forms\GridField\GridFieldToolbarHeader;
use SilverStripe\Forms\GridField\GridFieldAddNewButton;
use SilverStripe\Forms\GridField\GridFieldDeleteAction;
use SilverStripe\Forms\GridField\GridFieldDataColumns;
use SilverStripe\Forms\GridField\GridFieldPaginator;
use SilverStripe\Forms\GridField\GridFieldDetailForm;

class GridFieldConfig_InlineRelationEditor extends GridFieldConfig
{
    public function __construct($itemsPerPage = 15)
    {
        parent::__construct();

        $this->addComponent(new GridFieldToolbarHeader());
        $this->addComponent(new GridFieldAddNewButton());
        $this->addComponent(new GridFieldDeleteAction());
        $this->addComponent(new GridFieldDataColumns());
        $this->addComponent(new GridFieldPaginator($itemsPerPage));
        $this->addComponent(new GridFieldDetailForm());
    }
}
