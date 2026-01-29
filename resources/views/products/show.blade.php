<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.products') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium truncate max-w-[200px]">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <section class="py-8 lg:py-12">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                <!-- Product Image -->
                <div class="space-y-4">
                    <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden">
                        @if($product->image)
                            <img 
                                src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="flex flex-col">
                    <!-- Stock Badge -->
                    <div class="mb-4">
                        @if($product->stock > 0)
                            <x-ui.badge variant="success" size="lg">{{ __('shop.in_stock') }} ({{ $product->stock }} {{ __('shop.available') }})</x-ui.badge>
                        @else
                            <x-ui.badge variant="danger" size="lg">{{ __('shop.out_of_stock') }}</x-ui.badge>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>

                    <!-- Price -->
                    <div class="flex items-baseline gap-3 mb-6">
                        <span class="text-3xl lg:text-4xl font-bold text-primary-600">
                            {{ number_format($product->price, 2) }}
                        </span>
                        <span class="text-lg text-gray-500">{{ __('shop.currency') }}</span>
                    </div>

                    <!-- Description -->
                    @if($product->description)
                        <div class="mb-8">
                            <h3 class="font-semibold text-gray-900 mb-2">{{ __('shop.description') }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                        </div>
                    @endif

                    <!-- Add to Cart Form -->
                    @if($product->stock > 0)
                        <form 
                            action="{{ route('cart.add', $product) }}" 
                            method="POST" 
                            class="space-y-6"
                            x-data="{ quantity: 1 }"
                        >
                            @csrf
                            
                            <!-- Quantity Selector -->
                            <div>
                                <label class="form-label">{{ __('shop.quantity') }}</label>
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center border border-gray-300 rounded-lg">
                                        <button 
                                            type="button"
                                            @click="quantity = Math.max(1, quantity - 1)"
                                            class="p-3 text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                            </svg>
                                        </button>
                                        <input 
                                            type="number" 
                                            name="quantity"
                                            x-model="quantity"
                                            min="1" 
                                            max="{{ $product->stock }}"
                                            class="w-16 text-center border-0 focus:ring-0 text-gray-900 font-medium"
                                        >
                                        <button 
                                            type="button"
                                            @click="quantity = Math.min({{ $product->stock }}, quantity + 1)"
                                            class="p-3 text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </div>
                                    <span class="text-sm text-gray-500">
                                        {{ __('shop.max_quantity', ['max' => $product->stock]) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Add to Cart Button -->
                            <button type="submit" class="btn-primary w-full py-4 text-base">
                                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                {{ __('shop.add_to_cart') }}
                            </button>
                        </form>
                    @else
                        <div class="bg-gray-50 rounded-xl p-6 text-center">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                            <p class="text-gray-600">{{ __('shop.product_unavailable') }}</p>
                        </div>
                    @endif

                    <!-- Product Features -->
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex items-center gap-3 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('shop.free_shipping') }}
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('shop.secure_checkout') }}
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('shop.easy_returns') }}
                            </div>
                            <div class="flex items-center gap-3 text-sm text-gray-600">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ __('shop.support_24_7') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <section class="section bg-gray-50">
            <div class="container-custom">
                <h2 class="heading-2 mb-8">{{ __('shop.related_products') }}</h2>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        <x-product.card :product="$relatedProduct" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-app-layout>
