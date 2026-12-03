<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\WelcomeMail;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registration with role selection. Employer accounts require an
     * organisation name — one is created and linked immediately so every
     * job posting is scoped to an organisation (data isolation).
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'] ?? null,
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'phone' => $data['phone'] ?? null,
            ]);

            if ($user->isEmployer()) {
                $org = Organization::create([
                    'owner_id' => $user->id,
                    'name' => $data['organization_name'],
                    'slug' => $this->uniqueOrgSlug($data['organization_name']),
                    'email' => $user->email,
                    'is_active' => true,
                ]);

                $user->update(['organization_id' => $org->id]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        Mail::to($user->email)->queue(new WelcomeMail($user));

        return redirect()
            ->route($user->homeRoute())
            ->with('success', 'Welcome to Wazifiq! Your account is ready.');
    }

    private function uniqueOrgSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'organization';
        $slug = $base;
        $n = 2;

        while (Organization::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}