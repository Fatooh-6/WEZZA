<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.cart') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">{{ __('shop.checkout') }}</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <h1 class="heading-2 mb-8">{{ __('shop.checkout') }}</h1>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Shipping Information -->
                    <div class="flex-1">
                        <div class="card p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center text-sm font-bold">1</span>
                                {{ __('shop.shipping_information') }}
                            </h2>
                            
                            <div class="space-y-4">
                                <x-form.input 
                                    name="shipping_name" 
                                    :label="__('shop.full_name')" 
                                    :value="old('shipping_name', auth()->user()->name)"
                                    required
                                />
                                
                                <x-form.input 
                                    name="shipping_email" 
                                    type="email"
                                    :label="__('shop.email')" 
                                    :value="old('shipping_email', auth()->user()->email)"
                                />
                                
                                <x-form.input 
                                    name="shipping_phone" 
                                    type="tel"
                                    :label="__('shop.phone')" 
                                    :value="old('shipping_phone')"
                                    required
                                />
                                
                                <x-form.input 
                                    name="shipping_city" 
                                    :label="__('shop.city')" 
                                    :value="old('shipping_city')"
                                    required
                                />
                                @isset($zones)
                                <div>
                                    <label for="shipping_zone" class="form-label">{{ __('shop.city') }} / {{ __('shop.region') }}</label>
                                    <select id="shipping_zone" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                                        <option value="">— {{ __('shop.select') }} —</option>
                                        @foreach($zones as $zone)
                                            <option value="{{ $zone->name }}">{{ $zone->name }} ({{ number_format($zone->rate, 2) }} {{ __('shop.currency') }})</option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">اختر المدينة/المنطقة لتحديث سعر الشحن تلقائياً</p>
                                </div>
                                @endisset
                                
                                <x-form.textarea 
                                    name="shipping_address" 
                                    :label="__('shop.address')" 
                                    rows="3"
                                    required
                                >{{ old('shipping_address') }}</x-form.textarea>
                                
                                <x-form.textarea 
                                    name="notes" 
                                    :label="__('shop.order_notes')" 
                                    rows="2"
                                    :hint="__('shop.order_notes_hint')"
                                >{{ old('notes') }}</x-form.textarea>
                            </div>
                        </div>
                        
                        <!-- Payment Method (Placeholder) -->
                        <div class="card p-6 mt-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center text-sm font-bold">2</span>
                                {{ __('shop.payment_method') }}
                            </h2>
                            
                            <div class="space-y-3">
                                <label class="flex items-center gap-4 p-4 border border-primary-500 bg-primary-50 rounded-xl cursor-pointer">
                                    <input type="radio" name="payment_method" value="cod" checked class="text-primary-600 focus:ring-primary-500">
                                    <div class="flex-1">
                                        <span class="font-medium text-gray-900">{{ __('shop.cash_on_delivery') }}</span>
                                        <p class="text-sm text-gray-500">{{ __('shop.cod_description') }}</p>
                                    </div>
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:w-96">
                        <div class="card p-6 lg:sticky lg:top-24">
                            <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center gap-3">
                                <span class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center text-sm font-bold">3</span>
                                {{ __('shop.order_review') }}
                            </h2>

                            <!-- Cart Items Summary -->
                            <div class="space-y-4 mb-6">
                                @foreach($carts as $cart)
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                            @if($cart->product->image)
                                                <img 
                                                    src="{{ asset('storage/' . $cart->product->image) }}" 
                                                    alt="{{ $cart->product->name }}"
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
                                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $cart->product->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ __('shop.qty') }}: {{ $cart->quantity }}</p>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">
                                            {{ number_format($cart->product->price * $cart->quantity, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t border-gray-200 pt-4 space-y-3">
                                <div class="flex items-center justify-between text-gray-600">
                                    <span>{{ __('shop.subtotal') }}</span>
                                    <span id="subtotal-amount">{{ number_format($subtotal, 2) }} {{ __('shop.currency') }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between text-gray-600">
                                    <span>{{ __('shop.shipping') }}</span>
                                    <span id="shipping-amount">{{ number_format($shipping, 2) }} {{ __('shop.currency') }}</span>
                                </div>
                                
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-lg font-semibold text-gray-900">{{ __('shop.total') }}</span>
                                        <span id="total-amount" class="text-xl font-bold text-primary-600">{{ number_format($total, 2) }} {{ __('shop.currency') }}</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-primary w-full mt-6 py-3 text-base">
                                <svg class="w-5 h-5 ltr:mr-2 rtl:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('shop.place_order') }}
                            </button>

                            <p class="text-xs text-gray-500 text-center mt-4">
                                {{ __('shop.terms_agreement') }}
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
    @auth
    <script>
        (function(){
            const zoneSelect = document.getElementById('shipping_zone');
            const cityInput = document.querySelector('input[name="shipping_city"]');
            const subtotalEl = document.getElementById('subtotal-amount');
            const shippingEl = document.getElementById('shipping-amount');
            const totalEl = document.getElementById('total-amount');
            if (!zoneSelect || !cityInput) return;
            zoneSelect.addEventListener('change', async function(){
                if (this.value) cityInput.value = this.value;
                try {
                    const url = new URL('{{ route('checkout.shipping.preview') }}', window.location.origin);
                    if (this.value) url.searchParams.set('city', this.value);
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
                    const data = await res.json();
                    if (data && !data.error) {
                        const currency = '{{ __('shop.currency') }}';
                        subtotalEl && (subtotalEl.textContent = Number(data.subtotal).toFixed(2) + ' ' + currency);
                        shippingEl && (shippingEl.textContent = Number(data.shipping).toFixed(2) + ' ' + currency);
                        totalEl && (totalEl.textContent = Number(data.total).toFixed(2) + ' ' + currency);
                    }
                } catch(e) { /* silent */ }
            });
        })();
    </script>
    @endauth
</x-app-layout>
