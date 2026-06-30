<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Session;

class Cart extends Component
{
    public $cart = [];
    public $total = 0;
    public $itemCount = 0;

    // Listeners for events
    protected $listeners = [
        'cartUpdated' => 'loadCart',
        'addToCart' => 'addToCart', // ✅ Added this listener
    ];

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cart = Session::get('cart', []);
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->total = 0;
        $this->itemCount = 0;

        foreach ($this->cart as $item) {
            $this->itemCount += $item['quantity'];
            $this->total += $item['price'] * $item['quantity'];
        }
    }

    /**
     * Add item to cart (with quantity support)
     */
    public function addToCart($productId, $quantity = 1)
    {
        $product = Product::findOrFail($productId);
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->images[0] ?? null,
            ];
        }
        
        Session::put('cart', $cart);
        $this->loadCart();
        
        // Dispatch event to notify other components
        $this->dispatch('cartUpdated');
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart($productId)
    {
        $cart = Session::get('cart', []);
        unset($cart[$productId]);
        Session::put('cart', $cart);
        $this->loadCart();
        $this->dispatch('cartUpdated');
    }

    /**
     * Update item quantity
     */
    public function updateQuantity($productId, $quantity)
    {
        if ($quantity < 1) {
            $this->removeFromCart($productId);
            return;
        }
        
        $cart = Session::get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            Session::put('cart', $cart);
            $this->loadCart();
            $this->dispatch('cartUpdated');
        }
    }

    /**
     * Clear entire cart
     */
    public function clearCart()
    {
        Session::forget('cart');
        $this->loadCart();
        $this->dispatch('cartUpdated');
    }

    public function render()
    {
        return view('livewire.cart');
    }
}