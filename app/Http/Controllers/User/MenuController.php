<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Food;

class MenuController extends Controller
{
    /**
     * Display the food menu for users
     */
    public function index()
    {
        $search = request('search');

        $foods = Food::active()
            ->inStock()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->get();

        return view('user.menu', compact('foods', 'search'));
    }
}
