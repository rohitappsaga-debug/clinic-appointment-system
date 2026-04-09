<?php

namespace App\Services;

use App\Models\AppSetting;

class SettingService
{
    public function getAllByGroup($group)
    {
        return AppSetting::where('group', $group)->pluck('value', 'key')->toArray();
    }

    public function saveSettings(array $settings, $group)
    {
        foreach ($settings as $key => $value) {
            AppSetting::set($key, $value, $group);
        }
    }

    public function getSmtpConfig()
    {
        return $this->getAllByGroup('smtp');
    }

    public function getTwilioConfig()
    {
        return $this->getAllByGroup('twilio');
    }

    public function getPaymentGatewayConfig()
    {
        return $this->getAllByGroup('payment_gateway');
    }
}
