<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Session;

class ProductListing extends Component
{
    public $selectedCategory = null;
    public $search = '';

    public function render()
    {
        $query = Product::query()->where('is_active', true);

        // Filter by category
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        // Search feature 
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $products = $query->with('category')->get();
        $categories = Category::all();

        return view('livewire.product-listing', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function filterByCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
    }

    public function clearFilter()
    {
        $this->selectedCategory = null;
        $this->search = '';
    }

    public function updatedSearch()
    {
        // Automatically re-renders when search changes
    }

    /**
     * Add to cart - dispatches event to Cart component
     */
    public function addToCart($productId, $quantity = 1)
    {
        // Dispatch event to the Cart component
        $this->dispatch('addToCart', productId: $productId, quantity: $quantity);
        
        // Also dispatch cartUpdated to refresh any other components
        $this->dispatch('cartUpdated');
    }
}