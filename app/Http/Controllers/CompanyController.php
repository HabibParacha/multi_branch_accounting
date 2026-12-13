<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:company.view')->only('show');
        $this->middleware('permission:company.update')->only(['edit', 'update']);
        // One company record for all branches - only super admin edits it
        $this->middleware('role:super-admin')->only(['edit', 'update']);
    }

    private function company(): Company
    {
        return Company::firstOrCreate(
            [],
            [
                'name' => 'My Company',
                'email' => 'company@example.com',
                'is_active' => true,
            ]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $company = $this->company();

        return view('company.show', [
            'title' => 'Company Details',
            'company' => $company,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $company = $this->company();

        return view('company.edit', [
            'title' => 'Company',
            'company' => $company,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $company = $this->company();

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'tax_number' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $data['logo'] = $request->file('logo')->store('company/logos', 'public');
        } else {
            unset($data['logo']);
        }

        $company->update($data);

        return redirect()->route('company.edit')
            ->with('success', 'Company updated successfully.');
    }

}
