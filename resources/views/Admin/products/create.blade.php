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
                <span class="text-gray-900 font-medium">Add Product</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom max-w-2xl">
            <div class="mb-8">
                <h1 class="heading-2">Add New Product</h1>
                <p class="text-gray-600 mt-1">Fill in the details to create a new product</p>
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

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <x-form.input 
                        name="name" 
                        label="Product Name" 
                        :value="old('name')"
                        placeholder="Enter product name"
                        required
                    />

                    <div>
                        <label for="category_id" class="form-label">Category</label>
                        <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                            <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string)old('category_id') === (string)$category->id ? 'selected' : '' }}>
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
                        placeholder="Enter product description"
                    >{{ old('description') }}</x-form.textarea>

                    <div class="grid grid-cols-2 gap-4">
                        <x-form.input 
                            name="price" 
                            type="number"
                            label="Price" 
                            :value="old('price')"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                            required
                        />

                        <x-form.input 
                            name="discount" 
                            type="number"
                            label="Discount" 
                            :value="old('discount', 0)"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                        />

                        <x-form.input 
                            name="stock" 
                            type="number"
                            label="Stock Quantity" 
                            :value="old('stock', 0)"
                            placeholder="0"
                            min="0"
                            required
                        />
                    </div>

                    <div>
                        <label class="form-label">Product Image</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-primary-500 transition-colors cursor-pointer" x-data="{ fileName: '' }">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="image" class="relative cursor-pointer rounded-md font-medium text-primary-600 hover:text-primary-500">
                                        <span>Upload a file</span>
                                        <input 
                                            id="image" 
                                            name="image" 
                                            type="file" 
                                            class="sr-only" 
                                            accept="image/*"
                                            @change="fileName = $event.target.files[0]?.name || ''"
                                        >
                                    </label>
                                    <p class="ltr:pl-1 rtl:pr-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500" x-show="!fileName">PNG, JPG, GIF up to 2MB</p>
                                <p class="text-sm text-primary-600 font-medium" x-show="fileName" x-text="fileName"></p>
                            </div>
                        </div>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary">
                            <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
