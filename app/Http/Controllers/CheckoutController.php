<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Auth::user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        $cart->load('items.product');
        
        return view('checkout.index', compact('cart'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'contact_number' => 'required|string',
            'notes' => 'nullable|string'
        ]);
        
        $cart = Auth::user()->cart;
        
        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        DB::beginTransaction();
        
        try {
            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'total_amount' => $cart->total,
                'shipping_address' => $request->shipping_address,
                'contact_number' => $request->contact_number,
                'notes' => $request->notes,
                'status' => 'pending'
            ]);
            
            // Create order items
            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price
                ]);
                
                // Update product stock
                $product = $cartItem->product;
                $product->stock -= $cartItem->quantity;
                $product->save();
            }
            
            // Clear cart
            $cart->items()->delete();
            
            DB::commit();
            
            return redirect()->route('order.confirmation', $order)->with('success', 'Order placed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    
    public function confirmation(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load('items.product');
        
        return view('checkout.confirmation', compact('order'));
    }
}