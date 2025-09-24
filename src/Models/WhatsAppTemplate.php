<?php
namespace Atwx\WhatsApp\Models;

use SilverStripe\ORM\DataObject;

class WhatsAppTemplate extends DataObject
{
    private static $db = [
        'Name' => 'Varchar(255)',
        'Identifier' => 'Varchar(255)',
        'Language' => 'Varchar(10)',
    ];

    private static $summary_fields = [
        'Name' => 'Template Name',
        'Identifier' => 'Identifier',
    ];

    private static $table_name = 'WhatsApp_Template';
}
