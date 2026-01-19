<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    // Retorna totes les reviews d'una pizza
    public function index($pizzaId)
    {
        return Review::where('pizza_id', $pizzaId)
            ->whereHas('user') // només reviews amb usuari existent
            ->with('user')
            ->get();
    }

    // Desa una nova review
    public function store(Request $request)
    {
        $request->validate([
            'pizza_id' => 'required|exists:pizzas,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        return Review::create([
            'user_id' => $request->user()->id,
            'pizza_id' => $request->pizza_id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);
    }
}
