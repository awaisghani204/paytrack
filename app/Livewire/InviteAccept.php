<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class InviteAccept extends Component
{
    public User $user;
    public string $password = '';
    public string $passwordConfirmation = '';

    public function mount(User $user)
    {
        $this->user = $user;

        if ($this->user->activated_at) {
            session()->flash('info', 'This account is already active. Please log in normally.');
            return redirect()->route('login');
        }
    }

    protected function rules(): array
    {
        return [
            'password' => 'required|min:8|confirmed',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'password' => 'password',
            'passwordConfirmation' => 'password confirmation',
        ];
    }

    public function activate()
    {
        $this->validate([
            'password' => 'required|min:8',
            'passwordConfirmation' => 'required|same:password',
        ], [
            'passwordConfirmation.same' => 'The password confirmation does not match.',
        ]);

        $this->user->update([
            'password' => Hash::make($this->password),
            'activated_at' => now(),
        ]);

        Auth::login($this->user);

        // Updated to employee.dashboard route
        return redirect()->route('employee.dashboard');
    }

    public function render()
    {
        return view('livewire.invite-accept')
            ->layout('layouts.guest', [
                'title' => 'Set Your Password — PayTrack',
                'isEmployee' => true
            ]);
    }
}
