<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        if (Auth::guard('shelter')->check()) {
            $user = Auth::guard('shelter')->user();
            return view('profile', compact('user'));
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            return view('admin.profile', compact('user'));
        }

        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        // ─── Shelter branch ─────────────────────────────────────
        if (Auth::guard('shelter')->check()) {
            $shelter = \App\Models\Shelter::find(Auth::guard('shelter')->id());

          $request->validate([
    'first_name'   => 'required|string|max:255',
    'phone'        => 'nullable|string|max:20',
    'new_password' => 'nullable|string|min:8',
]);

$updateData = [
    'name'  => trim($request->first_name . ' ' . $request->last_name),
    'phone' => $request->phone,
];

            if ($request->filled('new_password')) {
                if (!Hash::check($request->current_password, $shelter->password)) {
                    return back()->withErrors(['current_password' => 'Current password is incorrect.']);
                }
                $updateData['password'] = Hash::make($request->new_password);
            }

            if ($request->hasFile('profile_image')) {
                if ($shelter->logo) {
                    $oldPath = public_path('storage/' . $shelter->logo);
                    if (file_exists($oldPath)) unlink($oldPath);
                }
                $file = $request->file('profile_image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/profile_pics'), $filename);
                $updateData['logo'] = 'profile_pics/' . $filename;
            }

            $shelter->update($updateData);
            return redirect()->route('profile')->with('success', 'Profile updated successfully!');
        }

        // ─── User / Admin branch ───────────────────────────────
        $user = User::find(Auth::id());

      $request->validate([
    'first_name'   => 'required|string|max:255',
    'last_name'    => 'nullable|string|max:255',
    'email'        => $user->google_id || $user->facebook_id ? 'nullable' : 'required|email|unique:users,email,' . $user->id,
    'phone'        => 'nullable|string|max:20',
    'new_password' => 'nullable|string|min:8',
]);

$updateData = [
    'name'  => trim($request->first_name . ' ' . $request->last_name),
    'phone' => $request->phone,
];

        if (!$user->google_id && !$user->facebook_id) {
            $updateData['email'] = $request->email;
        }

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $updateData['password'] = Hash::make($request->new_password);
        }

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                $oldPath = public_path('storage/' . $user->profile_image);
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/profile_pics'), $filename);
            $updateData['profile_image'] = 'profile_pics/' . $filename;
        }

        $user->update($updateData);
        Auth::setUser($user->fresh());

        // Redirect admins to admin profile, regular users to /profile
        $redirectRoute = $user->isAdmin() ? 'admin.profile' : 'profile';
        return redirect()->route($redirectRoute)->with('success', 'Profile updated successfully!');
    }
}