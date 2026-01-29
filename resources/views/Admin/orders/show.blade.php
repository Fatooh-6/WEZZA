<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-6">
            <div class="flex items-center justify-between">
                <h1 class="heading-2">Order #{{ $order->id }}</h1>
                <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Back to Orders</a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container-custom grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6">
                    <h2 class="heading-4 mb-4">Customer</h2>
                    <div class="space-y-1 text-sm">
                        <p><span class="text-gray-500">Name:</span> <span class="font-medium">{{ $order->shipping_name }}</span></p>
                        <p><span class="text-gray-500">Email:</span> <span class="font-medium">{{ $order->shipping_email ?? '—' }}</span></p>
                        <p><span class="text-gray-500">Phone:</span> <span class="font-medium">{{ $order->shipping_phone }}</span></p>
                        <p><span class="text-gray-500">Address:</span> <span class="font-medium">{{ $order->shipping_address }}, {{ $order->shipping_city }}</span></p>
                    </div>
                </div>

                <div class="card">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="heading-4">Products</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Product</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Qty</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="px-6 py-3 text-gray-900">{{ $item->product_name ?? $item->product->name ?? 'Product' }}</td>
                                        <td class="px-6 py-3">{{ $item->quantity }}</td>
                                        <td class="px-6 py-3">{{ number_format($item->price, 2) }} <span class="text-sm text-gray-500">{{ __('shop.currency') }}</span></td>
                                        <td class="px-6 py-3 font-medium">{{ number_format($item->price * $item->quantity, 2) }} <span class="text-sm text-gray-500">{{ __('shop.currency') }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 border-t border-gray-100 flex items-center justify-end gap-8">
                        <div class="text-right">
                            <p class="text-gray-500 text-sm">Total</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($order->total, 2) }} <span class="text-sm text-gray-500">{{ __('shop.currency') }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="heading-4 mb-4">Status</h2>
                    <div class="mb-4">
                        @php $color = $order->status_color; @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $color === 'default' ? 'gray' : $color }}-100 text-{{ $color === 'default' ? 'gray' : $color }}-800">{{ $order->status_label }}</span>
                    </div>
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <label class="form-label" for="status">Update status</label>
                        <select id="status" name="status" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                            @foreach(\App\Models\Order::statuses() as $value => $label)
                                <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="flex justify-end">
                            <button type="submit" class="btn-primary">Save</button>
                        </div>
                    </form>
                </div>

                <div class="card p-6">
                    <h2 class="heading-4 mb-4">Payment & Shipping</h2>
                    <div class="space-y-1 text-sm">
                        <p><span class="text-gray-500">Payment Method:</span> <span class="font-medium">{{ $order->payment_method ?? '—' }}</span></p>
                        <p><span class="text-gray-500">Payment Status:</span> <span class="font-medium">{{ $order->payment_status ?? '—' }}</span></p>
                        <p><span class="text-gray-500">Shipping Status:</span> <span class="font-medium">{{ $order->shipping_status ?? '—' }}</span></p>
                        <p><span class="text-gray-500">Tracking #:</span> <span class="font-medium">{{ $order->tracking_number ?? '—' }}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
