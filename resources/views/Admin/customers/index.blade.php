<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-6">
            <h1 class="heading-2">Customers</h1>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <div class="card">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="heading-4">All Customers</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Orders</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($customers as $customer)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 font-medium text-gray-900">{{ $customer->name }}</td>
                                    <td class="px-6 py-3 text-gray-700">{{ $customer->email }}</td>
                                    <td class="px-6 py-3">{{ $customer->orders_count }}</td>
                                    <td class="px-6 py-3">
                                        @if($customer->is_active)
                                            <x-ui.badge variant="success">Active</x-ui.badge>
                                        @else
                                            <x-ui.badge variant="danger">Disabled</x-ui.badge>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        @if(!$customer->is_admin)
                                            <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn {{ $customer->is_active ? 'btn-danger' : 'btn-primary' }}">
                                                    {{ $customer->is_active ? 'Disable' : 'Enable' }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">No customers found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6 border-t border-gray-100">{{ $customers->links() }}</div>
            </div>
        </div>
    </section>
</x-app-layout>
