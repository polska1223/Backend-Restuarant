<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        $dishes = Dish::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('menu', compact('dishes', 'search'));
    }

    public function show(Dish $dish)
    {
        return view('menu-show', compact('dish'));
    }
}
