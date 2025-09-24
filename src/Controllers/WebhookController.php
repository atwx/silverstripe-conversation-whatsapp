<?php

namespace App\Controllers;

use App\Models\Message;
use App\Models\Participant;
use Atwx\WhatsApp\Models\WhatsAppWebhookNotification;
use SilverStripe\Control\Controller;

/**
 * Class \App\Controllers\WebhookController
 *
 */
class WebhookController extends Controller
{
    public function index()
    {
        $request = $this->getRequest();
        if ($request->isGET()) {
            $mode = $request->getVar('hub_mode');
            $token = $request->getVar('hub_verify_token');
            // $data = new WhatsAppWebhookNotification();
            // $data->Payload = json_encode(["mode" => "subscribe", "vars" => $request->getVars()]);
            // $data->write();
            if ($mode && $token) {
                if ($mode == 'subscribe') {
                    return $this->getResponse()->setStatusCode(200)->setBody($request->getVar('hub_challenge'));
                } else {
                    return $this->getResponse()->setStatusCode(403);
                }
            }
            return $this->getResponse()->setStatusCode(403);
        }
        if ($request->isPOST()) {
            $data = new WhatsAppWebhookNotification();
            $data->Payload = $request->getBody();
            $data->write();
        }
    }
}
