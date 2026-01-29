<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">{{ __('shop.my_orders') }}</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <h1 class="heading-2 mb-8">{{ __('shop.my_orders') }}</h1>

            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="card hover:shadow-soft-lg transition-shadow">
                            <div class="p-6">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                    <!-- Order Info -->
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-3 mb-1">
                                                <h3 class="font-semibold text-gray-900">{{ __('shop.order') }} #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h3>
                                                <x-ui.badge :variant="$order->status_color">{{ $order->status_label }}</x-ui.badge>
                                            </div>
                                            <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y - h:i A') }}</p>
                                            <p class="text-sm text-gray-600 mt-1">{{ $order->items->count() }} {{ __('shop.items') }} - {{ number_format($order->total, 2) }} {{ __('shop.currency') }}</p>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex items-center gap-3 ltr:lg:ml-auto rtl:lg:mr-auto">
                                        <a href="{{ route('orders.show', $order) }}" class="btn-secondary">
                                            {{ __('shop.view_details') }}
                                        </a>
                                    </div>
                                </div>

                                <!-- Order Items Preview -->
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <div class="flex items-center gap-2 overflow-x-auto scrollbar-hide">
                                        @foreach($order->items->take(4) as $item)
                                            <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                                @if($item->product && $item->product->image)
                                                    <img 
                                                        src="{{ asset('storage/' . $item->product->image) }}" 
                                                        alt="{{ $item->product_name }}"
                                                        class="w-full h-full object-cover"
                                                    >
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                        @if($order->items->count() > 4)
                                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <span class="text-xs font-medium text-gray-600">+{{ $order->items->count() - 4 }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ __('shop.no_orders') }}</h2>
                    <p class="text-gray-600 mb-8">{{ __('shop.no_orders_desc') }}</p>
                    <a href="{{ route('products.index') }}" class="btn-primary px-8 py-3">
                        {{ __('shop.start_shopping') }}
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
