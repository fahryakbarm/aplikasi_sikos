<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;

class NotifikasiController extends Controller
{
    public function index()
    {
        return view('notifikasi', ['logs' => NotificationLog::latest()->get()]);
    }
}