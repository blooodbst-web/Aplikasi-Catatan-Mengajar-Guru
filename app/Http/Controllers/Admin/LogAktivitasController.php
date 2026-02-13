<?php
// app/Http\Controllers\Admin\LogAktivitasController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log; // TAMBAHKAN INI

class LogAktivitasController extends Controller
{
    public function index()
    {
        // HANYA tampilkan yang belum dihapus (soft delete)
        $logs = LogAktivitas::with('user')
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.log-aktivitas.index', compact('logs'));
    }

    public function destroy($id)
    {
        if (!Gate::allows('delete_logs')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menghapus log aktivitas.'
            ], 403);
        }

        try {
            $log = LogAktivitas::findOrFail($id);
            
            // Soft delete
            $log->delete();
            
            // Untuk debugging, cek apakah deleted_at diisi
            Log::info('Log deleted:', [ // GUNAKAN Log::info bukan \Log::info
                'id' => $log->id,
                'deleted_at' => $log->deleted_at
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Log aktivitas berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting log:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus log aktivitas: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyAll()
    {
        if (!Gate::allows('delete_all_logs')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menghapus semua log.'
            ], 403);
        }

        try {
            // Soft delete semua log
            LogAktivitas::whereNull('deleted_at')->delete();
            
            Log::info('All logs soft deleted');

            return response()->json([
                'success' => true,
                'message' => 'Semua log aktivitas berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting all logs:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus semua log aktivitas: ' . $e->getMessage()
            ], 500);
        }
    }
}