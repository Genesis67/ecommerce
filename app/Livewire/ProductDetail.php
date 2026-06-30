<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;

    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();
    }

    public function addToCart()
    {
        // Dispatch event to Cart component
        $this->dispatch('addToCart', productId: $this->product->id, quantity: $this->quantity);
        $this->dispatch('cartUpdated');

        // Flash message
        session()->flash('message', 'Product added to cart!');
    }

    public function incrementQuantity()
    {
        if ($this->quantity < $this->product->stock_quantity) {
            $this->quantity++;
        }
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function getRelatedProductsProperty()
    {
        return Product::where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();
    }

    public function render()
    {
        return view('livewire.product-detail', [
            'relatedProducts' => $this->relatedProducts,
        ]);
    }
}