<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * المنيو العام: كل الوجبات مع الكاتيجوري بتاعها.
     * eager loading بـ with() عشان نمنع مشكلة N+1.
     */
    public function index(): View
    {
        $meals = Meal::with('category')->orderBy('name')->get();

        return view('home', compact('meals'));
    }
}
