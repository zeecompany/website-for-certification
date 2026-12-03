<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function __construct(
        private readonly PermissionService $permissions,
        private readonly AuditService $audit,
    ) {
    }

    public function edit(Request $request): View
    {
        abort_unless($this->permissions->canUser($request->user(), 'company.manage.own'), 403);

        return view('employer.company.edit', ['organization' => $request->user()->organization]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($this->permissions->canUser($request->user(), 'company.manage.own'), 403);

        $organization = $request->user()->organization;
        abort_if($organization === null, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'website' => ['nullable', 'url', 'max:2048'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:32'],
            'location' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:4000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($organization->logo) {
                Storage::disk('public')->delete($organization->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $old = $organization->only(array_keys($data));
        $organization->update($data);

        $this->audit->log('company.updated', "Company profile “{$organization->name}” updated.", $organization, $old, $organization->only(array_keys($old)));

        return back()->with('success', 'Company profile saved.');
    }
}