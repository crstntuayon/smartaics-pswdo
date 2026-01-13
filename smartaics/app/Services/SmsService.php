<?php

namespace App\Services;

use Twilio\Rest\Client;        // ✅ Twilio client
use Illuminate\Support\Facades\Log; // ✅ Laravel log facade

class SmsService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));
        $this->from = env('TWILIO_FROM');
    }

    public function send($to, $message)
    {
        try {
            $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('SMS Failed: '.$e->getMessage()); // ✅ Use the imported Log
            return false;
        }
    }
}
