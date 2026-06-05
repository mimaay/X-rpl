<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Method untuk menampilkan halaman profil
    public function showProfile()
    {
        // Ambil data profile pertama dari database
        $profile = Profile::first();

        // Kirim data ke view (halaman React)
        return view('profile', compact('profile'));
    }

    // Method untuk API (opsional)
    public function getProfile()
    {
        $profile = Profile::first();
        return response()->json([
            'success' => true,
            'data' => $profile
        ]);
    }
}