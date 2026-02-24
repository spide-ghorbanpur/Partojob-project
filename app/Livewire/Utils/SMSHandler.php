<?php

namespace App\Livewire\Utils;

use Livewire\Component;
use Kavenegar;

class SMSHandler extends Component
{
    public static function render($type = 'message', $receptor, $message, $template = '', $token = '')
    {
        if ($type === 'message') {
            $sender = "2000660110";
            $result = Kavenegar::VerifyLookup($sender, $receptor, $template ?: $message, $token);
            if ($result) {
                return true;
            }
        } elseif ($type == 'verify') {
            $result = Kavenegar::VerifyLookup($receptor, $token, '', '', $template);
            if ($result) {
                return true;
            }
        }
    }
}
