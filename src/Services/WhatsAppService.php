<?php

namespace Atwx\WhatsApp\Services;

use Atwx\Conversation\Models\Message;
use Atwx\Conversation\Models\Participation;
use Atwx\WhatsApp\Models\WhatsAppNumber;
use Atwx\WhatsApp\Models\WhatsAppTemplate;
use GuzzleHttp\Client;
use SilverStripe\Core\Environment;

class WhatsAppService
{
    public static function callApi($number, $data) {
        $business_phone_number_id = $number->WhatsAppID;
        $graphApiToken = $number->GraphApiToken;
        if ($graphApiToken) {
            $GRAPH_API_TOKEN = $graphApiToken;
        } else {
            $GRAPH_API_TOKEN = Environment::getEnv('GRAPH_API_TOKEN');
        }

        $client = new Client();
        $response = $client->post("https://graph.facebook.com/v12.0/{$business_phone_number_id}/messages", [
            'headers' => [
                'Authorization' => "Bearer {$GRAPH_API_TOKEN}",
                'Content-Type' => 'application/json',
            ],
            'json' => $data,
        ]);

        return $response;

    }

    public static function sendMessage(Message $message, WhatsAppNumber $number)
    {
        $recipient = $message->Parent()->Identifier;

        return self::callApi($number, [
            'messaging_product' => 'whatsapp',
            'to' => $recipient,
            'type' => 'text',
            'text' => [
                'body' => $message->Content,
            ],
        ]);
        return $response;
    }

    public static function setWhatsAppMessageStatus(WhatsAppNumber $number, String $messageId, String $recipient, String $status)
    {
        $response = self::callApi($number, [
            'messaging_product' => 'whatsapp',
            'to' => $recipient,
            'status' => $status,
            'message_id' => $messageId,
        ]);
        return $response;
    }

    public static function sendTemplate(WhatsAppNumber $number, WhatsAppTemplate $template, Participation $participation)
    {
        $number = WhatsAppNumber::get()->first(); // Assuming you have a method to get the WhatsApp number

        return self::callApi($number, [
            'messaging_product' => 'whatsapp',
            'to' => $participation->Identifier,
            'type' => 'template',
            'template' => [
                'name' => $template->Identifier,
                'language' => [
                    'code' => $template->Language,
                ],
            ],
        ]);
    }
}
