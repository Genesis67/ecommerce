@extends('admin.layout')

@section('admin-content')
<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Add New Product</h1>
        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-800">
            ← Back to Products
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" 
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
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦) *</label>
                        <input type="number" name="price" value="{{ old('price') }}" 
                               step="0.01" min="0"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary"
                               required>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Compare Price (Was ₦)</label>
                        <input type="number" name="compare_price" value="{{ old('compare_price') }}" 
                               step="0.01" min="0"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary">
                        <p class="text-xs text-gray-500 mt-1">Leave empty if not on sale</p>
                        @error('compare_price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity *</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" 
                               min="0"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary"
                               required>
                        @error('stock_quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ✅ IMAGE UPLOAD -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Images</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full rounded-lg border-gray-300 focus:border-katala-primary focus:ring-katala-primary">
                        <p class="text-xs text-gray-500 mt-1">You can select multiple images (JPEG, PNG, GIF, WebP - Max 2MB each)</p>
                        @error('images.*')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-6">
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-katala-primary focus:ring-katala-primary">
                                <span class="ml-2 text-sm text-gray-700">Featured Product</span>
                            </label>
                        </div>
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-katala-primary focus:ring-katala-primary">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t">
                <button type="submit" class="bg-katala-primary text-purple px-6 py-2 rounded-lg hover:bg-opacity-90">
                    Create Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="ml-2 text-gray-500 hover:text-gray-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection