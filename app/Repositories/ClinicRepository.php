<?php

namespace App\Repositories;

use App\Models\Clinic;
use Illuminate\Support\Facades\DB;

class ClinicRepository
{
    public function getAllPaged($search = '', $status = '', $perPage = 10)
    {
        return Clinic::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('subdomain', 'like', '%' . $search . '%');
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with(['activeSubscription.plan'])
            ->withCount(['doctors', 'patients'])
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data)
    {
        return Clinic::create($data);
    }

    public function update($id, array $data)
    {
        $clinic = Clinic::findOrFail($id);
        $clinic->update($data);
        return $clinic;
    }

    public function delete($id)
    {
        return Clinic::findOrFail($id)->delete();
    }

    public function getStats()
    {
        return [
            'total' => Clinic::count(),
            'active' => Clinic::where('status', 'active')->count(),
            'trialing' => Clinic::whereNotNull('trial_ends_at')->where('trial_ends_at', '>', now())->count(),
        ];
    }
}
