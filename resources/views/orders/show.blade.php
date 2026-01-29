<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.my_orders') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Main Content -->
                <div class="flex-1">
                    <!-- Order Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                        <div>
                            <h1 class="heading-2 mb-2">{{ __('shop.order') }} #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h1>
                            <p class="text-gray-500">{{ __('shop.placed_on') }} {{ $order->created_at->format('F d, Y - h:i A') }}</p>
                        </div>
                        <x-ui.badge :variant="$order->status_color" size="lg">{{ $order->status_label }}</x-ui.badge>
                    </div>

                    <!-- Order Progress -->
                    <div class="card p-6 mb-6">
                        <h3 class="font-semibold text-gray-900 mb-6">{{ __('shop.order_progress') }}</h3>
                        
                        @php
                            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                            $currentIndex = array_search($order->status, $statuses);
                            if ($currentIndex === false) $currentIndex = -1;
                        @endphp
                        
                        <div class="relative">
                            <div class="flex items-center justify-between">
                                @foreach($statuses as $index => $status)
                                    <div class="flex flex-col items-center relative z-10">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $index <= $currentIndex ? 'bg-primary-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                                            @if($index <= $currentIndex)
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @else
                                                <span class="text-sm font-medium">{{ $index + 1 }}</span>
                                            @endif
                                        </div>
                                        <span class="text-xs mt-2 text-center {{ $index <= $currentIndex ? 'text-primary-600 font-medium' : 'text-gray-500' }}">
                                            {{ \App\Models\Order::statuses()[$status] ?? ucfirst($status) }}
                                        </span>
                                    </div>
                                    @if($index < count($statuses) - 1)
                                        <div class="flex-1 h-1 mx-2 {{ $index < $currentIndex ? 'bg-primary-600' : 'bg-gray-200' }}"></div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card mb-6">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="font-semibold text-gray-900">{{ __('shop.order_items') }}</h3>
                        </div>
                        
                        <div class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                                <div class="p-6 flex items-center gap-4">
                                    <div class="w-20 h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                        @if($item->product && $item->product->image)
                                            <img 
                                                src="{{ asset('storage/' . $item->product->image) }}" 
                                                alt="{{ $item->product_name }}"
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
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-medium text-gray-900">{{ $item->product_name }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">{{ $item->quantity }} x {{ number_format($item->price, 2) }} {{ __('shop.currency') }}</p>
                                    </div>
                                    <span class="font-semibold text-gray-900">
                                        {{ number_format($item->subtotal, 2) }} {{ __('shop.currency') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Shipping Details -->
                    <div class="card p-6">
                        <h3 class="font-semibold text-gray-900 mb-4">{{ __('shop.shipping_details') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-sm text-gray-500 mb-1">{{ __('shop.recipient') }}</h4>
                                <p class="font-medium text-gray-900">{{ $order->shipping_name }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm text-gray-500 mb-1">{{ __('shop.phone') }}</h4>
                                <p class="font-medium text-gray-900">{{ $order->shipping_phone }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <h4 class="text-sm text-gray-500 mb-1">{{ __('shop.address') }}</h4>
                                <p class="font-medium text-gray-900">{{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
                            </div>
                            @if($order->notes)
                                <div class="md:col-span-2">
                                    <h4 class="text-sm text-gray-500 mb-1">{{ __('shop.notes') }}</h4>
                                    <p class="text-gray-600">{{ $order->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:w-80">
                    <div class="card p-6 lg:sticky lg:top-24">
                        <h3 class="font-semibold text-gray-900 mb-6">{{ __('shop.order_summary') }}</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-gray-600">
                                <span>{{ __('shop.subtotal') }}</span>
                                <span>{{ number_format($order->total - 10, 2) }} {{ __('shop.currency') }}</span>
                            </div>
                            
                            <div class="flex items-center justify-between text-gray-600">
                                <span>{{ __('shop.shipping') }}</span>
                                <span>10.00 {{ __('shop.currency') }}</span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-lg font-semibold text-gray-900">{{ __('shop.total') }}</span>
                                    <span class="text-xl font-bold text-primary-600">{{ number_format($order->total, 2) }} {{ __('shop.currency') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="text-sm text-gray-500 mb-2">{{ __('shop.payment_method') }}</h4>
                            <p class="font-medium text-gray-900">{{ __('shop.cash_on_delivery') }}</p>
                        </div>
                        
                        <a href="{{ route('orders.index') }}" class="btn-secondary w-full mt-6">
                            <svg class="w-4 h-4 ltr:mr-2 rtl:ml-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            {{ __('shop.back_to_orders') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
