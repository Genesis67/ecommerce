@extends('admin.layout')

@section('admin-content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Product</h1>
        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-800">
            ← Back to Products
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary"
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                        <select name="category_id" class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon }} {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                        <textarea name="description" rows="4" 
                                  class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary"
                                  required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦) *</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" 
                               step="0.01" min="0"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary"
                               required>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Compare Price (Was ₦)</label>
                        <input type="number" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" 
                               step="0.01" min="0"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary">
                        <p class="text-xs text-gray-500 mt-1">Leave empty if not on sale</p>
                        @error('compare_price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" 
                               min="0"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary"
                               required>
                        @error('stock_quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ✅ CURRENT IMAGES -->
                    @if($product->hasImages())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Images</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->images as $image)
                                    <div class="relative w-20 h-20">
                                        <img src="{{ asset('storage/' . $image) }}" 
                                             alt="Product image"
                                             class="w-full h-full object-cover rounded border">
                                        <label class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center cursor-pointer text-xs hover:bg-red-600">
                                            <input type="checkbox" name="remove_images[]" value="{{ $image }}" class="hidden">
                                            ✕
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Click ✕ on any image to remove it</p>
                        </div>
                    @endif

                    <!-- ✅ ADD NEW IMAGES -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Add New Images</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary">
                        <p class="text-xs text-gray-500 mt-1">Add more images (JPEG, PNG, GIF, WebP - Max 2MB each)</p>
                        @error('images.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-6">
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-katala-primary focus:ring-katala-primary">
                                <span class="ml-2 text-sm text-gray-700">Featured Product</span>
                            </label>
                        </div>
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-katala-primary focus:ring-katala-primary">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t">
                <button type="submit" class="bg-katala-primary text-white px-6 py-2 rounded-lg hover:bg-opacity-90">
                    Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="ml-2 text-gray-500 hover:text-gray-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection