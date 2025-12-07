<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyStoreRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Company::query();
        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('email', 'LIKE', '%' . $request->search . '%')
                ->orWhere('website', 'LIKE', '%' . $request->search . '%');
        }
        $companies = $query->orderBy('created_at', 'DESC')->paginate(10)->withQueryString();
        return Inertia::render('companies/Index', [
            'companies' => $companies,
            'filters' => $request->only('search')
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyStoreRequest $request)
    {
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            if ($file->isValid()) {
                $logoName = 'LOGO_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public'), $logoName);
            }
        }

        Company::create([
            'name' => $request->name,
            'email' => $request->email,
            'logo' => $logoName ?? null,
            'website' => $request->website
        ]);
        return redirect()->route('company.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyUpdateRequest $request, string $id)
    {
        $company = Company::find($id);
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            if ($file->isValid()) {
                if ($company->logo && file_exists(storage_path('app/public/' . $company->logo))) {
                    unlink(storage_path('app/public/' . $company->logo));
                }
                $logoName = 'LOGO_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(storage_path('app/public'), $logoName);
            }
        }

        $company->update([
            'name' => $request->name,
            'email' => $request->email,
            'logo' => $logoName ?? $company->logo,
            'website' => $request->website
        ]);
        return redirect()->route('company.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::find($id);
        if ($company && $company->logo) {
            unlink(storage_path('app/public/' . $company->logo));
        }
        $company->delete();
        return redirect()->route('company.index');
    }
}
