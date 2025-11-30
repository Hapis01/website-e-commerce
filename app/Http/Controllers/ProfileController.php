<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);
        $user->update($data);
        return back()->with('success', 'Profile updated');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();
        auth()->logout();
        $user->delete();
        return redirect('/');
    }
}
