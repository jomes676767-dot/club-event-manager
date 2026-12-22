<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount('events')->orderBy('name')->get();

        return view('companies.index', compact('companies'));
    }

    public function store(Request $request)
    {
        Company::create($this->validated($request));

        return redirect()->route('companies.index')->with('success', 'Sponsor added.');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $company->update($this->validated($request, $company));

        return redirect()->route('companies.index')->with('success', 'Sponsor updated.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Sponsor deleted.');
    }

    private function validated(Request $request, ?Company $company = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('companies', 'email')->ignore($company?->id),
            ],
        ]);
    }
}