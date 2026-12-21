<?php
namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Sms
{
    // $t like +25412345678. A failed SMS never breaks the booking.
    public static function send(string $to, string $message):void
    {
        $cfg = config('mamafua.sms');
        if(!$cfg['key']) return; // SMS not configured yet

        try{
            $host = $cfg['sandbox'] ? 'api.sandbox.africastalking.com' : 'api.africastalking.com';

            Http::timeout(8)
                ->withHeaders(['apikey' => $cfg['key'],'Accept' => 'application/json'])
                ->asForm()
                ->post("https://{$host}/version1/messaging",[
                    'username' => $cfg['username'],
                    'to'       => $to,
                    'message'  => $message,
                ])->throw();
        } catch(\Throwable $e) {
            Log::warning('SMS failed:' . $e->getMessage());
        }
    }
}