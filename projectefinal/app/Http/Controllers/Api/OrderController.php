<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

// Per enviar correus
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCompletedMail;

// Controlador per gestionar les orders
class OrderController extends Controller
{
    //Veure totes les comandes de l’usuari autenticat
    public function index(Request $request)
    {
        // Agafem l’usuari loguejat
        // Retornem les seves comandes amb els items i la pizza associada
        return response()->json(
            $request->user()->orders()->with('items.pizza')->get()
        );
    }

    //Crear una nova comanda buida
    public function store(Request $request)
    {
        // Creem la comanda amb estat pending
        $order = Order::create([
            'user_id' => $request->user()->id,
            'status' => 'pending',
            'total_price' => 0
        ]);

        // Retornem la comanda creada
        return response()->json($order, 201);
    }

    // Veure una comanda concreta
    public function show($id, Request $request)
    {
        // Busquem la comanda amb els seus items i pizzes
        $order = Order::with('items.pizza')->findOrFail($id);

        // Comprovem que la comanda sigui de l’usuari loguejat
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Retornem la comanda
        return response()->json($order);
    }

    //Finalitzar la comanda i enviar correu
    public function finalize($id, Request $request)
    {
        // Busquem la comanda amb items i usuari
        $order = Order::with('items', 'user')->findOrFail($id);

        // Comprovem que la comanda sigui de l’usuari
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Comprovem que la comanda encara no estigui finalitzada
        if ($order->status !== 'pending') {
            return response()->json(['message' => 'Order already finalized'], 400);
        }

        // No es pot finalitzar una comanda buida
        if ($order->items->count() === 0) {
            return response()->json(['message' => 'Order has no items'], 400);
        }

        // Calculem el total de la comanda
        $total = $order->items->sum(fn ($item) => $item->price * $item->quantity);

        // Actualitzem la comanda
        $order->update([
            'status' => 'completed',
            'total_price' => $total,
            // Generem un número de comanda tipus ORD-000123
            'order_number' => 'ORD-' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
        ]);

        // Enviem el correu de confirmació
        Mail::to($order->user->email)
            ->send(new OrderCompletedMail($order));

        // Retornem resposta OK
        return response()->json([
            'message' => 'Order finalized successfully',
            'order' => $order
        ]);
    }
}
