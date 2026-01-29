<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">{{ __('shop.cart') }}</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <h1 class="heading-2 mb-8">{{ __('shop.shopping_cart') }}</h1>
            
            @if($carts->count() > 0)
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Cart Items -->
                    <div class="flex-1">
                        <div class="card divide-y divide-gray-100">
                            @foreach($carts as $cart)
                                <div class="p-6 flex flex-col sm:flex-row gap-6">
                                    <!-- Product Image -->
                                    <a href="{{ route('products.show', $cart->product) }}" class="flex-shrink-0">
                                        <div class="w-24 h-24 sm:w-32 sm:h-32 bg-gray-100 rounded-xl overflow-hidden">
                                            @if($cart->product->image)
                                                <img 
                                                    src="{{ asset('storage/' . $cart->product->image) }}" 
                                                    alt="{{ $cart->product->name }}"
                                                    class="w-full h-full object-cover"
                                                >
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    </a>
                                    
                                    <!-- Product Info -->
                                    <div class="flex-1 flex flex-col">
                                        <div class="flex-1">
                                            <a href="{{ route('products.show', $cart->product) }}" class="font-semibold text-gray-900 hover:text-primary-600 transition-colors">
                                                {{ $cart->product->name }}
                                            </a>
                                            <p class="text-primary-600 font-medium mt-1">
                                                {{ number_format($cart->product->price, 2) }} {{ __('shop.currency') }}
                                            </p>
                                            @if($cart->product->stock <= 5 && $cart->product->stock > 0)
                                                <p class="text-sm text-orange-600 mt-1">{{ __('shop.only_left', ['count' => $cart->product->stock]) }}</p>
                                            @endif
                                        </div>
                                        
                                        <!-- Quantity & Actions -->
                                        <div class="flex flex-wrap items-center gap-4 mt-4">
                                            <!-- Quantity Selector -->
                                            <form 
                                                action="{{ route('cart.update', $cart) }}" 
                                                method="POST"
                                                class="flex items-center"
                                                x-data="{ quantity: {{ $cart->quantity }} }"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex items-center border border-gray-300 rounded-lg">
                                                    <button 
                                                        type="button"
                                                        @click="quantity = Math.max(1, quantity - 1); $refs.qty.value = quantity; $el.closest('form').submit()"
                                                        class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                                        </svg>
                                                    </button>
                                                    <input 
                                                        type="number" 
                                                        name="quantity"
                                                        x-ref="qty"
                                                        x-model="quantity"
                                                        min="1" 
                                                        max="{{ $cart->product->stock }}"
                                                        class="w-12 text-center border-0 focus:ring-0 text-gray-900 font-medium text-sm"
                                                        @change="$el.closest('form').submit()"
                                                    >
                                                    <button 
                                                        type="button"
                                                        @click="quantity = Math.min({{ $cart->product->stock }}, quantity + 1); $refs.qty.value = quantity; $el.closest('form').submit()"
                                                        class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </form>
                                            
                                            <!-- Remove Button -->
                                            <form action="{{ route('cart.remove', $cart->product) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    {{ __('shop.remove') }}
                                                </button>
                                            </form>
                                            
                                            <!-- Line Total -->
                                            <span class="ltr:ml-auto rtl:mr-auto font-semibold text-gray-900">
                                                {{ number_format($cart->product->price * $cart->quantity, 2) }} {{ __('shop.currency') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Continue Shopping -->
                        <div class="mt-6">
                            <a href="{{ route('products.index') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-2">
                                <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                {{ __('shop.continue_shopping') }}
                            </a>
                        </div>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="lg:w-96">
                        <div class="card p-6 lg:sticky lg:top-24">
                            <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('shop.order_summary') }}</h3>
                            
                            <div class="space-y-4">
                                <div class="flex items-center justify-between text-gray-600">
                                    <span>{{ __('shop.subtotal') }} ({{ $carts->sum('quantity') }} {{ __('shop.items') }})</span>
                                    <span>{{ number_format($subtotal, 2) }} {{ __('shop.currency') }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between text-gray-600">
                                    <span>{{ __('shop.shipping') }}</span>
                                    <span>{{ number_format($shipping, 2) }} {{ __('shop.currency') }}</span>
                                </div>
                                
                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-lg font-semibold text-gray-900">{{ __('shop.total') }}</span>
                                        <span class="text-xl font-bold text-primary-600">{{ number_format($total, 2) }} {{ __('shop.currency') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <a href="{{ route('checkout.index') }}" class="btn-primary w-full mt-6 py-3 text-base">
                                {{ __('shop.proceed_to_checkout') }}
                                <svg class="w-5 h-5 ltr:ml-2 rtl:mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                            
                            <!-- Trust Badges -->
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <div class="flex items-center gap-4 text-xs text-gray-500">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        {{ __('shop.secure_checkout') }}
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        {{ __('shop.easy_returns') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('shop.cart_empty') }}</h2>
                    <p class="text-gray-600 mb-8">{{ __('shop.cart_empty_desc') }}</p>
                    <a href="{{ route('products.index') }}" class="btn-primary px-8 py-3">
                        {{ __('shop.start_shopping') }}
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
