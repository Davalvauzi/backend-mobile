<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Achievement;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // 1. Ambil semua list game
    public function index()
    {
        // Mengambil game beserta hitungan achievementnya
        $games = Game::select('id', 'name')->get();

        return response()->json([
            'status' => true,
            'data' => $games
        ]);
    }

    // 2. Ambil Detail Game beserta Achievement-nya
    public function show($id)
    {
        // Cari game berdasarkan ID, lalu load achievements-nya
        $game = Game::with('achievements')->find($id);

        if (!$game) {
            return response()->json(['status' => false, 'message' => 'Game not found'], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $game
        ]);
    }

    // 3. Update Status Ceklis (Dipanggil saat user klik checkbox)
    public function updateProgress(Request $request)
    {
        // Validasi input
        $request->validate([
            'achievement_id' => 'required|exists:achievements,id',
            'is_completed'   => 'required|boolean'
        ]);

        // Simpan ke tabel progress (Gunakan updateOrCreate agar tidak duplikat)
        // Note: Ini butuh Model 'AchievementProgress' (lihat poin 4 di bawah)
        $progress = \App\Models\AchievementProgress::updateOrCreate(
            ['achievement_id' => $request->achievement_id], // Cari berdasarkan ID ini
            ['is_completed' => $request->is_completed]      // Update statusnya
        );

        return response()->json([
            'status' => true,
            'message' => 'Progress updated',
            'data' => $progress
        ]);
    }
}
