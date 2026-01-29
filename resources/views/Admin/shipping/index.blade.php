<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">إعدادات الشحن</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- Global Settings -->
                <div class="card p-6 lg:col-span-1">
                    <h2 class="heading-4 mb-4">الشحن العام</h2>

                    @if(session('success'))
                        <x-ui.alert variant="success" class="mb-4">{{ session('success') }}</x-ui.alert>
                    @endif

                    <form action="{{ route('admin.shipping.updateSettings') }}" method="POST" class="space-y-4">
                        @csrf
                        <x-form.input 
                            name="global_flat_rate" 
                            type="number"
                            label="سعر الشحن الثابت"
                            :value="old('global_flat_rate', $settings->global_flat_rate)"
                            step="0.01" min="0" required
                        />

                        <div>
                            <label class="form-label">شحن مجاني</label>
                            <div class="mt-2 space-y-3">
                                <label class="flex items-center gap-3">
                                    <input type="checkbox" name="free_over_total_enabled" value="1" class="h-4 w-4 text-primary-600"
                                        {{ old('free_over_total_enabled', $settings->free_over_total_enabled) ? 'checked' : '' }}>
                                    <span>تفعيل الشحن المجاني فوق مبلغ محدد</span>
                                </label>
                                <x-form.input 
                                    name="free_over_total_amount" 
                                    type="number"
                                    label="الشحن المجاني فوق مبلغ"
                                    :value="old('free_over_total_amount', $settings->free_over_total_amount)"
                                    step="0.01" min="0"
                                />
                            </div>
                        </div>

                        <div class="pt-2">
                            <button class="btn-primary w-full">حفظ الإعدادات</button>
                        </div>
                    </form>
                </div>

                <!-- Zones -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="card p-6">
                        <h2 class="heading-4 mb-4">مناطق/مدن مخصصة</h2>

                        <form action="{{ route('admin.shipping.zones.store') }}" method="POST" class="grid sm:grid-cols-3 gap-3">
                            @csrf
                            <x-form.input name="name" label="المدينة/المنطقة" :value="old('name')" required />
                            <x-form.input name="rate" type="number" label="سعر الشحن" :value="old('rate', 0)" step="0.01" min="0" required />
                            <div class="flex items-end gap-3">
                                <label class="flex items-center gap-2 mb-2">
                                    <input type="checkbox" name="enabled" value="1" class="h-4 w-4 text-primary-600" checked>
                                    <span>مفعل</span>
                                </label>
                                <button class="btn-primary">إضافة منطقة</button>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">المدينة/المنطقة</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">سعر الشحن</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">الحالة</th>
                                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($zones as $zone)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-3">
                                                <form action="{{ route('admin.shipping.zones.update', $zone) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="name" value="{{ $zone->name }}" class="form-input w-full" required>
                                            </td>
                                            <td class="px-6 py-3">
                                                    <input type="number" name="rate" value="{{ $zone->rate }}" step="0.01" min="0" class="form-input w-32" required>
                                            </td>
                                            <td class="px-6 py-3">
                                                    <label class="inline-flex items-center gap-2">
                                                        <input type="checkbox" name="enabled" value="1" class="h-4 w-4 text-primary-600" {{ $zone->enabled ? 'checked' : '' }}>
                                                        <span class="text-sm text-gray-700">مفعل</span>
                                                    </label>
                                            </td>
                                            <td class="px-6 py-3 text-right">
                                                    <div class="inline-flex items-center gap-2">
                                                        <button class="btn-secondary btn-sm">حفظ</button>
                                                </form>
                                                <form action="{{ route('admin.shipping.zones.destroy', $zone) }}" method="POST" onsubmit="return confirm('Delete this zone?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn-danger btn-sm">حذف</button>
                                                </form>
                                                    </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">لا توجد مناطق بعد</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
