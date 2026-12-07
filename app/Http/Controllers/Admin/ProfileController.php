<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            ['name' => 'Monkey Head Coffee & Roasters']
        );
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:150'],
            'tagline'       => ['nullable', 'string', 'max:200'],
            'about'         => ['nullable', 'string'],
            'vision'        => ['nullable', 'string'],
            'mission'       => ['nullable', 'string'],
            'address'       => ['required', 'string', 'max:255'],
            'phone'         => ['required', 'string', 'max:30'],
            'email'         => ['required', 'email', 'max:100'],
            'opening_hours' => ['required', 'string', 'max:100'],
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'max'      => ':attribute terlalu panjang.',
        ]);

        CompanyProfile::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}