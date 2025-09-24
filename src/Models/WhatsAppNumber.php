<?php

namespace Atwx\WhatsApp\Models;

use SilverStripe\ORM\DataObject;

class WhatsAppNumber extends DataObject
{
    private static $db = [
        'Name' => 'Varchar(255)',
        'PhoneNumber' => 'Varchar(255)',
        'WhatsAppID' => 'Varchar(255)',
        'IsActive' => 'Boolean',
        'GraphApiToken' => 'Varchar(255)'
    ];

    private static $summary_fields = [
        'Name' => 'Name',
        'PhoneNumber' => 'Phone Number',
        'WhatsAppID' => 'WhatsApp ID',
        'IsActive.Nice' => 'Active Status',
    ];

    private static $table_name = 'WhatsApp_Number';
}
