<?php

namespace App\Livewire\Demo;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class RoleSwitcher extends Component
{
    public function switchTo(string $role): void
    {
        abort_unless((bool) config('travel.demo_mode'), 403);

        if ($role === 'guest') {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            $this->redirect(route('home'), navigate: false);

            return;
        }

        $email = match ($role) {
            'admin' => 'admin@hajiumrahtravel.id',
            'mitra' => 'mitra@hajiumrahtravel.id',
            'jamaah' => 'jamaah@hajiumrahtravel.id',
            default => null,
        };

        if ($email === null) {
            return;
        }

        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $userRole = UserRole::from($role);
            $user = User::query()->where('role', $userRole)->first();
        }

        if ($user === null) {
            return;
        }

        Auth::login($user);
        session()->regenerate();

        $this->redirect($user->portalRoute(), navigate: false);
    }

    public function render(): View
    {
        return view('livewire.demo.role-switcher');
    }
}
