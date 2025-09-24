<?php

namespace Atwx\WhatsApp\Extensions;

use Atwx\WhatsApp\Services\WhatsAppService;
use SilverStripe\Core\Extension;

class MessageWhatsAppExtension extends Extension
{
    public function onAfterWrite()
    {
        if(!$this->owner->Incoming && !$this->owner->SentAt) {
            $project = $this->owner->Parent()->Project();
            $sender = $project->WhatsAppNumber();

            WhatsAppService::sendMessage($this->owner, $sender); // TODO Log the response
            $this->owner->SentAt = date('Y-m-d H:i:s');
            $this->owner->write();
        }
    }
}
