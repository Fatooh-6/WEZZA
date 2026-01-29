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
                <span class="text-gray-900 font-medium">Orders</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <div>
                    <h1 class="heading-2">All Orders (Payments)</h1>
                    <p class="text-gray-600 mt-1">View all customer orders, totals and statuses</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn-secondary">Manage Products</a>
            </div>
            <form action="{{ route('admin.orders.index') }}" method="GET" class="mb-6 flex gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search by Order # or Customer name" class="form-input w-72" />
                <button class="btn-secondary">Search</button>
            </form>
            <div class="mb-6">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border {{ empty($filter) ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        <span>All</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $counts['all'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['filter' => 'pending']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border {{ $filter === 'pending' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        <span>Pending</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $counts['pending'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['filter' => 'processing']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border {{ $filter === 'processing' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        <span>Processing</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $counts['processing'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['filter' => 'shipped']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border {{ $filter === 'shipped' || $filter === 'arrived' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}" title="Arrived = Shipped">
                        <span>Shipped</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $counts['shipped'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['filter' => 'delivered']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border {{ $filter === 'delivered' || $filter === 'completed' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}" title="Completed = Delivered">
                        <span>Delivered</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $counts['delivered'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.orders.index', ['filter' => 'cancelled']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border {{ $filter === 'cancelled' ? 'border-primary-200 bg-primary-50 text-primary-700' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        <span>Cancelled</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ $counts['cancelled'] ?? 0 }}</span>
                    </a>
                </div>
            </div>

            <div class="card">
                @if($orders->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">Order #</th>
                                    <th class="px-6 py-4 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                                    <th class="px-6 py-4 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-4 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-start text-xs font-semibold text-gray-600 uppercase tracking-wider">Created</th>
                                    <th class="px-6 py-4 text-end text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-gray-900">#{{ $order->id }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-semibold text-xs">
                                                    {{ $order->user ? substr($order->user->name, 0, 1) : '?' }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ $order->user->name ?? 'Deleted user' }}</p>
                                                    <p class="text-xs text-gray-500">ID: {{ $order->user_id }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-900">{{ number_format($order->total, 2) }}</span>
                                            <span class="text-gray-500 text-sm">{{ __('shop.currency') }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @php $color = $order->status_color; @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $color === 'default' ? 'gray' : $color }}-100 text-{{ $color === 'default' ? 'gray' : $color }}-800">
                                                {{ $order->status_label }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            {{ $order->created_at->format('M d, Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-secondary btn-sm">Details</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-6 border-t border-gray-100">
                        {{ $orders->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-20 h-20 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No orders yet</h3>
                        <p class="text-gray-600 mb-6">Orders will appear here once customers place them</p>
                        <a href="{{ route('admin.products.index') }}" class="btn-primary">
                            Manage Products
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-app-layout>
