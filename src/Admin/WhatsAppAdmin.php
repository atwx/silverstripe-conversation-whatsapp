<?php

namespace Atwx\WhatsApp\Admin;

use Atwx\WhatsApp\Models\WhatsAppNumber;
use Atwx\WhatsApp\Models\WhatsAppTemplate;
use Atwx\WhatsApp\Models\WhatsAppWebhookNotification;
use SilverStripe\Admin\ModelAdmin;

class WhatsAppAdmin extends ModelAdmin
{
    private static $managed_models = [
        WhatsAppNumber::class,
        WhatsAppTemplate::class,
        WhatsAppWebhookNotification::class,
    ];

    private static $url_segment = 'whatsapp';
    private static $menu_icon_class = 'font-icon-chat';

    private static $menu_title = 'WhatsApp';
}
