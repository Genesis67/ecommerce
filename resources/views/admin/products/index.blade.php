@extends('admin.layout')

@section('admin-content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-katala-primary text-white px-4 py-2 rounded-lg hover:bg-opacity-90">
            + Add New Product
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-4">
            <div>
                <label class="block text-sm text-gray-600 mb-1">Category</label>
                <select name="category" class="rounded-lg border-gray-300 text-sm">
                    <option value="">All</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Status</label>
                <select name="status" class="rounded-lg border-gray-300 text-sm">
                    <option value="">All</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Product name..."
                       class="rounded-lg border-gray-300 text-sm">
            </div>

            <div class="flex items-end">
                <button type="submit" class="bg-katala-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-opacity-90">
                    Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="ml-2 text-gray-500 text-sm hover:underline py-2">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-left text-gray-600 text-sm">
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <!-- Product Image -->
                                    <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center overflow-hidden">
                                        @if($product->hasImages())
                                            <img src="{{ asset('storage/' . $product->first_image) }}" 
                                                 alt="{{ $product->name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <span class="text-2xl">{{ $product->category->icon ?? '📦' }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-medium text-sm">{{ $product->name }}</div>
                                        @if($product->is_featured)
                                            <span class="text-xs text-katala-primary">⭐ Featured</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $product->category->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">₦{{ number_format($product->price, 0) }}</div>
                                @if($product->compare_price)
                                    <div class="text-xs text-gray-500 line-through">₦{{ number_format($product->compare_price, 0) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($product->stock_quantity > 10)
                                    <span class="text-green-600">{{ $product->stock_quantity }}</span>
                                @elseif($product->stock_quantity > 0)
                                    <span class="text-yellow-600">{{ $product->stock_quantity }}</span>
                                @else
                                    <span class="text-red-600">Out of stock</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Delete this product?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                No products found. <a href="{{ route('admin.products.create') }}" class="text-katala-primary hover:underline">Add your first product</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection