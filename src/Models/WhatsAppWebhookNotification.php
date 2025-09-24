<?php

namespace Atwx\WhatsApp\Models;

use Atwx\Conversation\Models\Message;
use Atwx\Conversation\Models\Project;
use Atwx\SilverstripeDataManager\DataManagerExtension;
use Atwx\WhatsApp\Services\WhatsAppService;
use SilverStripe\ORM\DataObject;
use SilverStripe\Security\Permission;
use GuzzleHttp\Client;
use SilverStripe\Forms\TextField;

/**
 * Class \App\Models\Entry
 *
 * @property string $Name
 * @property string $PhoneNumber
 * @property string $Text
 * @property string $MessageID
 * @property string $Payload
 * @property int $ParentID
 * @method \App\Models\Participant Parent()
 * @mixin \Atwx\SilverstripeDataManager\DataManagerExtension
 */
class WhatsAppWebhookNotification extends DataObject
{
    private static $db = [
        'Name' => 'Varchar(255)',
        'PhoneNumber' => 'Varchar(255)',
        'Text' => 'Text',
        'WhatsAppMessageID' => 'Varchar(255)',
        'Payload' => 'Text',
    ];

    private static $has_one = [
        'Message' => Message::class,
        'Recipient' => WhatsAppNumber::class,
    ];

    private static $summary_fields = [
        'FormattedDate' => 'Datum',
        "Name" => 'Name',
        'PhoneNumber' => 'Phone',
        'Text' => 'Text',
    ];

    private static $default_sort = 'Created DESC';
    private static $table_name = 'WhatsApp_WebhookNotification';

    public function FormattedDate()
    {
        return $this->dbObject('Created')->Format('dd.MM.yyyy HH:mm:ss');
    }

    public function getSender()
    {
        return $this->PhoneNumber === "admin" ? "adminSender" : "userSender";
    }

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        return $fields;
    }

    public function onBeforeWrite()
    {
        parent::onBeforeWrite();
        $body = json_decode($this->Payload, true);
        $message = $body['entry'][0]['changes'][0]['value']['messages'][0] ?? null;
        $contact = $body['entry'][0]['changes'][0]['value']['contacts'][0] ?? null;
        $recipient = $body['entry'][0]['changes'][0]['value']['metadata']['phone_number_id'] ?? null;

        if (!$message || !$contact) {
            return;
        }

        $from = $message['from'] ?? null;
        $this->Name = $contact['profile']['name'] ?? null;
        if ($message ["type"] === 'reaction') {
            $this->Text = $message['reaction']['emoji'] ?? null;
        // } elseif ($message ["type"] === 'interactive') {
        //     $this->Text = $message['interactive']['button_reply']['title'] ?? null;
        } else {
            $this->Text = $message['text']['body'] ?? null;
        }
        $this->PhoneNumber = $from;
        $this->WhatsAppMessageID = $message['id'] ?? null;

        $number = null;
        if ($recipient) {
            $number = WhatsAppNumber::get()->filter('WhatsAppID', $recipient)->first();
            $this->RecipientID = $number->ID ?? null;
        }

        if($message != null && $number != null && $number->exists()) {
            if(!$this->Message()->exists()) {
                $project = Project::get()->filter('WhatsAppNumberID', $this->RecipientID)->first();
                if ($project) {
                    $participation = $project->findOrCreateParticipation($this->PhoneNumber, $this->Name);

                    $message = Message::create();
                    $message->Content = $this->Text;
                    $message->Incoming = true;
                    $message->ParentID = $participation->ID;
                    $message->write();
                    $this->MessageID = $message->ID;


                }
            }
            // Set status read
            WhatsAppService::setWhatsAppMessageStatus($number, $this->WhatsAppMessageID, $from, 'read');
        }
    }
}
