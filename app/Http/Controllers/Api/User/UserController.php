<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();

        // Hapus avatar lama jika ada
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            unlink(public_path($user->avatar));
        }

        // Simpan avatar baru ke folder public/avatar
        $file = $request->file('avatar');
        $filename = 'avatar_' . $user->id . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('avatar'), $filename);

        // Simpan path ke DB (langsung dari public)
        $user->avatar = 'avatar/' . $filename;
        $user->save();

        return response()->json([
            'avatar' => $user->avatar,
            'message' => 'Avatar berhasil diupload.',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $user = \App\Models\User::where('username', $request->username)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Username tidak ditemukan.',
            ], 404);
        }

        $user->password = bcrypt($request->password);
        $user->save();

        return response()->json([
            'message' => 'Password berhasil diperbarui.',
        ]);
    }
}
