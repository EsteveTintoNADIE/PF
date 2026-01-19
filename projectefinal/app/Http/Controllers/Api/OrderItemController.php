<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pizza;

class OrderItemController extends Controller{
    
    // Afegir pizza a una comanda
    public function store(Request $request){
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'pizza_id' => 'required|exists:pizzas,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $pizza = Pizza::findOrFail($request->pizza_id);

        $item = OrderItem::create([
            'order_id' => $request->order_id,
            'pizza_id' => $pizza->id,
            'quantity' => $request->quantity,
            'price' => $pizza->price
        ]);

        // Recalcular total de la comanda
        $order = Order::find($request->order_id);
        $total = $order->items->sum(fn ($i) => $i->price * $i->quantity);
        $order->update(['total_price' => $total]);

        return response()->json(['message' => 'Item added to order','item' => $item], 201);
    }

    // Eliminar item d'una comanda
    public function destroy($id){

        $item = OrderItem::findOrFail($id);
        $order = $item->order;

        $item->delete();

        // Recalcular total
        $total = $order->items->sum(fn ($i) => $i->price * $i->quantity);
        $order->update(['total_price' => $total]);

        return response()->json(['message' => 'Item removed']);
    }
}