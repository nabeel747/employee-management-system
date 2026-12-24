<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
    'required',
    Password::min(8)->mixedCase()->numbers()->symbols(),
],
            'role' => 'required|in:admin,hr',
        ]);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit($id){
        $user = User::findOrFail($id);

    return view('users.edit', compact('user'));
    }

    

// Update an existing user
public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    // Validate user information
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:admin,hr',
        'password' => [
    'nullable',
    Password::min(8)->mixedCase()->numbers()->symbols(),
],
    ]);

    // Prevent an admin from changing their own role to HR
    if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
        return redirect()
            ->route('users.index')
            ->with('error', 'You cannot change your own Admin role.');
    }

    // Prevent changing the last admin to HR
    if ($user->role === 'admin' && $validated['role'] !== 'admin') {

        $adminCount = User::where('role', 'admin')->count();

        if ($adminCount <= 1) {
            return redirect()
                ->route('users.index')
                ->with('error', 'You cannot remove the last Admin role.');
        }
    }

    // Update name, email and role
    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->role = $validated['role'];

    // Update password only if a new one was entered
    if (!empty($validated['password'])) {
        $user->password = $validated['password'];
    }

    $user->save();

    return redirect()
        ->route('users.index')
        ->with('success', 'User updated successfully.');
}



// Delete an existing user
public function destroy($id)
{
    $user = User::findOrFail($id);

    // Prevent an admin from deleting their own account
    if ($user->id === auth()->id()) {
        return redirect()
            ->route('users.index')
            ->with('error', 'You cannot delete your own account.');
    }

    // Prevent deletion of the last admin account
    if ($user->role === 'admin') {
        $adminCount = User::where('role', 'admin')->count();

        if ($adminCount <= 1) {
            return redirect()
                ->route('users.index')
                ->with('error', 'You cannot delete the last admin account.');
        }
    }

    $user->delete();

    return redirect()
        ->route('users.index')
        ->with('success', 'User deleted successfully.');
}


}
