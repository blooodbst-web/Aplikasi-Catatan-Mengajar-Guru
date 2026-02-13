<?php
// app/Http/Controllers/NotifikasiController.php

namespace App\Http\Controllers;

use App\Services\NotifikasiService;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    private $notifikasiService;

    public function __construct(NotifikasiService $notifikasiService)
    {
        $this->notifikasiService = $notifikasiService;
    }

    public function index()
    {
        $notifications = $this->notifikasiService->getRecentNotifications(auth()->id(), 50);
        
        return view('notifikasi.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $this->notifikasiService->markAsRead($id);
        
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        $this->notifikasiService->markAllAsRead(auth()->id());
        
        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca');
    }

    public function getUnreadCount()
    {
        $count = $this->notifikasiService->getUnreadCount(auth()->id());
        
        return response()->json(['count' => $count]);
    }
}