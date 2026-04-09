<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Clinic;
use App\Models\User;
use App\Models\Patient;
use App\Repositories\ClinicRepository;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminClinicsIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';

    // Registration Form Properties
    public $showRegistrationModal = false;
    public $name = '';
    public $owner_name = '';
    public $owner_email = '';
    public $owner_password = '';
    public $subdomain = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $city = '';

    protected $queryString = ['search', 'status'];

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'owner_name' => 'required|min:3|max:255',
        'owner_email' => 'required|email|unique:users,email',
        'owner_password' => 'required|min:8',
        'subdomain' => 'nullable|alpha_dash|unique:clinics,subdomain|lowercase',
        'email' => 'nullable|email|unique:clinics,email',
        'phone' => 'nullable|digits:10',
        'address' => 'nullable|string',
        'city' => 'nullable|string',
    ];

    public function openRegistrationModal()
    {
        $this->reset(['name', 'owner_name', 'owner_email', 'owner_password', 'subdomain', 'email', 'phone', 'address', 'city']);
        $this->resetValidation();
        $this->showRegistrationModal = true;
    }

    public function closeRegistrationModal()
    {
        $this->showRegistrationModal = false;
    }

    public function registerClinic(ClinicRepository $repository)
    {
        $validatedData = $this->validate();
        
        try {
            $validatedData['status'] = 'active';
            $validatedData['trial_ends_at'] = now()->addDays(14);

            $clinic = $repository->create($validatedData);

            // Create Owner Account
            User::create([
                'name' => $this->owner_name,
                'email' => $this->owner_email,
                'username' => strstr($this->owner_email, '@', true) . '_' . $clinic->id,
                'password' => Hash::make($this->owner_password),
                'role' => 'clinic_admin',
                'status' => 'active',
                'clinic_id' => $clinic->id,
            ]);

            $this->closeRegistrationModal();
            session()->flash('success', "Clinic registered! Owner Login: {$this->owner_email}");
        } catch (\Exception $e) {
            Log::error('Clinic registration failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function deleteClinic($id, ClinicRepository $repository)
    {
        $repository->delete($id);
        session()->flash('success', 'Clinic deleted successfully.');
    }

    public function loginAsClinic($clinicId)
    {
        $user = User::where('clinic_id', $clinicId)->where('role', 'clinic_admin')->first();
        
        if ($user) {
            Auth::login($user);
            return redirect()->route('clinic.dashboard');
        }

        session()->flash('error', 'No admin account found for this clinic.');
    }

    public function render(ClinicRepository $repository)
    {
        $clinics = $repository->getAllPaged($this->search, $this->status, 10);

        $stats = [
            'totalClinics' => Clinic::count(),
            'activePatients' => Patient::count(),
            'premiumConversion' => Clinic::whereHas('activeSubscription', function($q) {
                $q->whereHas('plan', fn($p) => $p->where('price', '>', 0));
            })->count(),
        ];

        return view('super-admin.clinics', [
            'clinics' => $clinics,
            'stats' => $stats,
        ])->layout('layouts.super-admin');
    }
}
