<x-app-layout>
    <section class="section">
        <div class="container-custom">
            <div class="max-w-2xl mx-auto text-center">
                <!-- Success Icon -->
                <div class="w-20 h-20 mx-auto mb-6 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h1 class="heading-2 mb-4">{{ __('shop.order_confirmed') }}</h1>
                <p class="text-gray-600 mb-8">{{ __('shop.order_confirmed_desc') }}</p>

                <!-- Order Number -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8">
                    <p class="text-sm text-gray-500 mb-1">{{ __('shop.order_number') }}</p>
                    <p class="text-2xl font-bold text-gray-900">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>

                <!-- Order Details Card -->
                <div class="card text-start mb-8">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-900 mb-4">{{ __('shop.order_details') }}</h3>
                        
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">{{ __('shop.date') }}</span>
                                <p class="font-medium text-gray-900">{{ $order->created_at->format('M d, Y - h:i A') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ __('shop.status') }}</span>
                                <p>
                                    <x-ui.badge :variant="$order->status_color">{{ $order->status_label }}</x-ui.badge>
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ __('shop.payment_method') }}</span>
                                <p class="font-medium text-gray-900">{{ __('shop.cash_on_delivery') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">{{ __('shop.total') }}</span>
                                <p class="font-medium text-primary-600">{{ number_format($order->total, 2) }} {{ __('shop.currency') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Details -->
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-900 mb-4">{{ __('shop.shipping_details') }}</h3>
                        
                        <div class="text-sm text-gray-600 space-y-1">
                            <p class="font-medium text-gray-900">{{ $order->shipping_name }}</p>
                            <p>{{ $order->shipping_address }}</p>
                            <p>{{ $order->shipping_city }}</p>
                            <p>{{ $order->shipping_phone }}</p>
                            @if($order->shipping_email)
                                <p>{{ $order->shipping_email }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">{{ __('shop.order_items') }}</h3>
                        
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                        @if($item->product && $item->product->image)
                                            <img 
                                                src="{{ asset('storage/' . $item->product->image) }}" 
                                                alt="{{ $item->product_name }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $item->product_name }}</h4>
                                        <p class="text-sm text-gray-500">{{ $item->quantity }} x {{ number_format($item->price, 2) }} {{ __('shop.currency') }}</p>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->subtotal, 2) }} {{ __('shop.currency') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('orders.show', $order) }}" class="btn-secondary px-8 py-3">
                        {{ __('shop.view_order') }}
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-primary px-8 py-3">
                        {{ __('shop.continue_shopping') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
