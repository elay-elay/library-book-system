<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => preg_replace('/\s+/', ' ', trim((string) $request->name)),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\p{L}\\s\\-.']+$/u", "not_regex:/^[\\s\\-.']+$/u"],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Please enter your full name.',
            'name.regex' => 'Name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'name.not_regex' => 'Please enter a valid name.',
            'name.min' => 'Name must be at least 2 characters.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'librarian',
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
