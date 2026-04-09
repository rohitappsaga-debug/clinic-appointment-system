<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\AppSetting;
use App\Services\SettingService;

class AdminSettings extends Component
{
    public $activeTab = 'smtp'; // smtp, twilio, gateways

    // SMTP
    public $smtp_host = '';
    public $smtp_port = '';
    public $smtp_user = '';
    public $smtp_pass = '';
    public $smtp_encryption = 'tls';

    // Twilio
    public $twilio_sid = '';
    public $twilio_token = '';
    public $twilio_from = '';

    // Gateways
    public $stripe_key = '';
    public $stripe_secret = '';
    public $paypal_client_id = '';
    public $paypal_secret = '';

    public function mount(SettingService $service)
    {
        $smtp = $service->getAllByGroup('smtp');
        $this->smtp_host = $smtp['smtp_host'] ?? '';
        $this->smtp_port = $smtp['smtp_port'] ?? '';
        $this->smtp_user = $smtp['smtp_user'] ?? '';
        $this->smtp_pass = $smtp['smtp_pass'] ?? '';
        $this->smtp_encryption = $smtp['smtp_encryption'] ?? 'tls';

        $twilio = $service->getAllByGroup('twilio');
        $this->twilio_sid = $twilio['twilio_sid'] ?? '';
        $this->twilio_token = $twilio['twilio_token'] ?? '';
        $this->twilio_from = $twilio['twilio_from'] ?? '';

        $gateways = $service->getAllByGroup('payment_gateway');
        $this->stripe_key = $gateways['stripe_key'] ?? '';
        $this->stripe_secret = $gateways['stripe_secret'] ?? '';
        $this->paypal_client_id = $gateways['paypal_client_id'] ?? '';
        $this->paypal_secret = $gateways['paypal_secret'] ?? '';
    }

    public function saveSmtp(SettingService $service)
    {
        $service->saveSettings([
            'smtp_host' => $this->smtp_host,
            'smtp_port' => $this->smtp_port,
            'smtp_user' => $this->smtp_user,
            'smtp_pass' => $this->smtp_pass,
            'smtp_encryption' => $this->smtp_encryption,
        ], 'smtp');

        session()->flash('success', 'SMTP settings saved successfully.');
    }

    public function saveTwilio(SettingService $service)
    {
        $service->saveSettings([
            'twilio_sid' => $this->twilio_sid,
            'twilio_token' => $this->twilio_token,
            'twilio_from' => $this->twilio_from,
        ], 'twilio');

        session()->flash('success', 'Twilio settings saved successfully.');
    }

    public function saveGateways(SettingService $service)
    {
        $service->saveSettings([
            'stripe_key' => $this->stripe_key,
            'stripe_secret' => $this->stripe_secret,
            'paypal_client_id' => $this->paypal_client_id,
            'paypal_secret' => $this->paypal_secret,
        ], 'payment_gateway');

        session()->flash('success', 'Payment gateway settings saved successfully.');
    }

    public function render()
    {
        return view('super-admin.settings', [
            'twilioBalance' => 0.00,
            'lastUpdated' => now()->format('M d, Y H:i A'),
        ])->layout('layouts.super-admin');
    }
}
