<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\City;
use App\Models\DesignerProfile;
use App\Models\User;
use App\Services\SlugService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register', [
            'cities' => City::query()->orderBy('name')->get(),
            'roles' => UserRole::registrable(),
        ]);
    }

    public function store(RegisterRequest $request, SlugService $slugService): RedirectResponse
    {
        $validated = $request->validated();
        $role = UserRole::from($validated['role']);

        $user = DB::transaction(function () use ($validated, $role, $slugService): User {
            $user = new User([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'city_id' => $validated['city_id'] ?? null,
            ]);

            $user->forceFill([
                'role' => $role,
                'referral_code' => $this->generateReferralCode(),
            ])->save();

            if ($role === UserRole::Designer) {
                $user->designerProfile()->create([
                    'slug' => $slugService->unique(DesignerProfile::class, $user->name),
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()
            ->route('verification.notice')
            ->with('status', 'Мы отправили письмо для подтверждения email. Проверьте почту.');
    }

    private function generateReferralCode(): string
    {
        do {
            $code = Str::lower(Str::random(10));
        } while (User::query()->where('referral_code', $code)->exists());

        return $code;
    }
}
