<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'librarian'])
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'name' => preg_replace('/\s+/', ' ', trim((string) $request->name)),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\p{L}\\s\\-.']+$/u", "not_regex:/^[\\s\\-.']+$/u"],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'librarian'])],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Please enter the user name.',
            'name.regex' => 'Name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'name.not_regex' => 'Please enter a valid name.',
            'name.min' => 'Name must be at least 2 characters.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }

    public function edit(User $user)
    {
        if (! in_array($user->role, ['admin', 'librarian'], true)) {
            abort(404);
        }

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (! in_array($user->role, ['admin', 'librarian'], true)) {
            abort(404);
        }

        $request->merge([
            'name' => preg_replace('/\s+/', ' ', trim((string) $request->name)),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\p{L}\\s\\-.']+$/u", "not_regex:/^[\\s\\-.']+$/u"],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'librarian'])],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Please enter the user name.',
            'name.regex' => 'Name may only contain letters, spaces, hyphens, periods, and apostrophes.',
            'name.not_regex' => 'Please enter a valid name.',
            'name.min' => 'Name must be at least 2 characters.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => strtolower($request->email),
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'You cannot delete the last admin account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account deleted successfully.');
    }
}
