<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-6">
            <h1 class="heading-2">Admin Dashboard</h1>
        </div>
    </div>

    <section class="section">
        <div class="container-custom space-y-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="card p-6">
                    <p class="text-sm text-gray-500">Total Orders</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $totalOrders }}</p>
                </div>
                <div class="card p-6">
                    <p class="text-sm text-gray-500">New (Pending)</p>
                    <p class="mt-1 text-3xl font-semibold text-amber-600">{{ $pendingOrders }}</p>
                </div>
                <div class="card p-6">
                    <p class="text-sm text-gray-500">Delivered</p>
                    <p class="mt-1 text-3xl font-semibold text-emerald-600">{{ $deliveredOrders }}</p>
                </div>
                <div class="card p-6">
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="mt-1 text-3xl font-semibold text-primary-600">{{ number_format($totalRevenue, 2) }} <span class="text-base text-gray-500">{{ __('shop.currency') }}</span></p>
                </div>
            </div>

            <!-- Orders by Status (Simple Bar Chart) -->
            <div class="card p-6">
                <h2 class="heading-4 mb-4">Orders by Status</h2>
                @php
                    $max = max($statusCounts ?? [0]);
                    $max = $max > 0 ? $max : 1;
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                    @foreach($statusCounts as $label => $value)
                        <div class="flex flex-col items-center">
                            <div class="w-10 sm:w-12 h-40 bg-gray-100 rounded-lg flex items-end">
                                <div 
                                    class="w-full rounded-b-lg"
                                    style="height: {{ round(($value / $max) * 100) }}%; background: linear-gradient(180deg, rgba(58,131,255,0.85) 0%, rgba(58,131,255,0.65) 100%);"
                                    title="{{ $label }}: {{ $value }}">
                                </div>
                            </div>
                            <div class="mt-2 text-center">
                                <p class="text-xs font-medium text-gray-700">{{ $label }}</p>
                                <p class="text-xs text-gray-500">{{ $value }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <h2 class="heading-4">Latest Orders</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">View all</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Order #</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Created</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($latestOrders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 font-medium text-gray-900">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-primary-600 hover:underline">#{{ $order->id }}</a>
                                    </td>
                                    <td class="px-6 py-3 text-gray-700">{{ $order->user->name ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-900 font-semibold">{{ number_format($order->total, 2) }} <span class="text-sm text-gray-500">{{ __('shop.currency') }}</span></td>
                                    <td class="px-6 py-3">
                                        @php $color = $order->status_color; @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $color === 'default' ? 'gray' : $color }}-100 text-{{ $color === 'default' ? 'gray' : $color }}-800">{{ $order->status_label }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">No orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
