<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Dish;

class DashboardController extends Controller
{
    public function index()
    {
        $dishCount = Dish::count();
        $messageCount = ContactMessage::count();
        $latestMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('dishCount', 'messageCount', 'latestMessages'));
    }
}
