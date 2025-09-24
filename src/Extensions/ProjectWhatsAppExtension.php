<?php

namespace Atwx\WhatsApp\Extensions;

use Atwx\WhatsApp\Models\WhatsAppNumber;
use SilverStripe\Core\Extension;

class ProjectWhatsAppExtension extends Extension
{
    private static $db = [
        'OutsidePeriodExceptionNumbers' => 'Text', // Numbers that can participate outside of the project period
    ];

    private static $has_one = [
        'WhatsAppNumber' => WhatsAppNumber::class,
    ];

    // Move exceptions to bottom of cms fields
    public function updateCMSFields($fields)
    {
        $fields->removeByName('OutsidePeriodExceptionNumbers');
        $fields->addFieldToTab('Root.Main', \SilverStripe\Forms\TextAreaField::create(
            'OutsidePeriodExceptionNumbers',
            'Numbers that can participate outside of the project period (one number per line)'
        ));
    }

    public function isOutsidePeriodException($message, &$isException)
    {
        $exceptionNumbers = preg_split('/\r\n|\r|\n/', $this->owner->OutsidePeriodExceptionNumbers ?? '');
        $exceptionNumbers = array_map('trim', $exceptionNumbers);
        $exceptionNumbers = array_filter($exceptionNumbers); // Entfernt leere Zeilen

        $isException = in_array(trim($message->Parent()->Identifier), $exceptionNumbers);
    }
}
