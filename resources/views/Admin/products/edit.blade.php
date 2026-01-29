<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.admin_panel') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">Edit Product</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom max-w-2xl">
            <div class="mb-8">
                <h1 class="heading-2">Edit Product</h1>
                <p class="text-gray-600 mt-1">Update the product information</p>
            </div>

            <div class="card p-6">
                @if($errors->any())
                    <x-ui.alert variant="error" class="mb-6">
                        <ul class="list-disc ltr:pl-4 rtl:pr-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </x-ui.alert>
                @endif

                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <x-form.input 
                        name="name" 
                        label="Product Name" 
                        :value="old('name', $product->name)"
                        placeholder="Enter product name"
                        required
                    />

                    <div>
                        <label for="category_id" class="form-label">Category</label>
                        <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string)old('category_id', $product->category_id) === (string)$category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-form.textarea 
                        name="description" 
                        label="Description" 
                        rows="4"
                    >{{ old('description', $product->description) }}</x-form.textarea>

                    <div class="grid grid-cols-2 gap-4">
                        <x-form.input 
                            name="price" 
                            type="number"
                            label="Price" 
                            :value="old('price', $product->price)"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                            required
                        />

                        <x-form.input 
                            name="discount" 
                            type="number"
                            label="Discount" 
                            :value="old('discount', $product->discount)"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                        />

                        <x-form.input 
                            name="stock" 
                            type="number"
                            label="Stock Quantity" 
                            :value="old('stock', $product->stock)"
                            placeholder="0"
                            min="0"
                            required
                        />
                    </div>

                    <div>
                        <label class="form-label">Product Image</label>
                        @if($product->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Current image" class="w-28 h-28 rounded-lg object-cover border" />
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancel</a>
                        <button type="submit" class="btn-primary">
                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
