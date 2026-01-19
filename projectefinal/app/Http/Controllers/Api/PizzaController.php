<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pizza;

class PizzaController extends Controller{
    
    // GET /api/pizzas
    public function index(){
        return response()->json(
            Pizza::with('category')->get()
        );
    }

    // GET /api/pizzas/{id}
    public function show($id){
        return response()->json(
            Pizza::with('category')->findOrFail($id)
        );
    }

    // POST /api/pizzas
    public function store(Request $request){
        $pizza = Pizza::create($request->all());

        return response()->json($pizza, 201);
    }

    // PUT /api/pizzas/{id}
    public function update(Request $request, $id){
        $pizza = Pizza::findOrFail($id);
        $pizza->update($request->all());

        return response()->json($pizza);
    }

    // DELETE /api/pizzas/{id}
    public function destroy($id){
        Pizza::destroy($id);
        return response()->json(['message' => 'Pizza deleted']);
    }
}