<?php

namespace App\Http\Controllers;

use App\Models\Dish;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDishes = Dish::query()
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        if ($featuredDishes->count() < 3) {
            $featuredDishes = Dish::query()->latest()->take(3)->get();
        }

        return view('home', compact('featuredDishes'));
    }
}
