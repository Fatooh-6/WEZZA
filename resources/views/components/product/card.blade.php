@props([
    'product',
    'showAddToCart' => true,
])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-xl shadow-soft overflow-hidden transition-all duration-300 hover:shadow-soft-lg hover:-translate-y-1']) }}>
    <!-- Product Image -->
    <a href="{{ route('products.show', $product) }}" class="block relative overflow-hidden aspect-square bg-gray-100">
        @if($product->image)
            <img 
                src="{{ asset('storage/' . $product->image) }}" 
                alt="{{ $product->name }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
            >
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
        
        <!-- Stock Badge -->
        @if($product->stock <= 0)
            <div class="absolute top-3 ltr:left-3 rtl:right-3">
                <x-ui.badge variant="danger">{{ __('shop.out_of_stock') }}</x-ui.badge>
            </div>
        @elseif($product->stock < 5)
            <div class="absolute top-3 ltr:left-3 rtl:right-3">
                <x-ui.badge variant="warning">{{ __('shop.low_stock') }}</x-ui.badge>
            </div>
        @endif
    </a>
    
    <!-- Product Info -->
    <div class="p-4">
        <a href="{{ route('products.show', $product) }}" class="block">
            <h3 class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition-colors line-clamp-2 mb-1">
                {{ $product->name }}
            </h3>
        </a>
        
        @if($product->description)
            <p class="text-xs text-gray-500 line-clamp-1 mb-2">
                {{ $product->description }}
            </p>
        @endif
        
        <div class="flex items-center justify-between mb-3">
            <span class="text-lg font-bold text-primary-600">
                @if(($product->discount ?? 0) > 0)
                    <span class="text-gray-500 line-through mr-2">{{ number_format($product->price, 2) }}</span>
                    {{ number_format($product->final_price, 2) }}
                @else
                    {{ number_format($product->price, 2) }}
                @endif
                <span class="text-xs font-normal text-gray-500">{{ __('shop.currency') }}</span>
            </span>
            
            @if($product->stock > 0)
                <span class="text-xs text-green-600 font-medium">{{ __('shop.in_stock') }}</span>
            @else
                <span class="text-xs text-red-600 font-medium">{{ __('shop.out_of_stock') }}</span>
            @endif
        </div>
        
        <!-- Add to Cart Button - Always Visible -->
        @if($showAddToCart)
            @if($product->stock > 0)
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full btn-primary text-sm py-2.5 group/btn">
                        <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        {{ __('shop.add_to_cart') }}
                    </button>
                </form>
            @else
                <button disabled class="w-full btn bg-gray-100 text-gray-400 text-sm py-2.5 cursor-not-allowed">
                    <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                    {{ __('shop.out_of_stock') }}
                </button>
            @endif
        @endif
    </div>
</div>
