<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-4">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600 transition-colors">{{ __('shop.home') }}</a>
                <svg class="w-4 h-4 text-gray-400 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">{{ __('shop.products') }}</span>
            </nav>
        </div>
    </div>

    <section class="section">
        <div class="container-custom">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Sidebar Filters -->
                <aside class="lg:w-64 flex-shrink-0">
                    <div class="lg:sticky lg:top-24">
                        <div class="card p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="font-semibold text-gray-900">{{ __('shop.filters') }}</h3>
                                <a href="{{ route('products.index') }}" class="text-sm text-primary-600 hover:text-primary-700">{{ __('shop.clear_all') }}</a>
                            </div>
                            
                            <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                                <!-- Search -->
                                <div>
                                    <label class="form-label">{{ __('shop.search') }}</label>
                                    <div class="relative">
                                        <input 
                                            type="text" 
                                            name="search" 
                                            value="{{ request('search') }}"
                                            placeholder="{{ __('shop.search_placeholder') }}"
                                            class="form-input ltr:pl-10 rtl:pr-10"
                                        >
                                        <svg class="w-5 h-5 text-gray-400 absolute ltr:left-3 rtl:right-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                </div>
                                
                                <!-- Price Range -->
                                <div>
                                    <label class="form-label">{{ __('shop.price_range') }}</label>
                                    <div class="flex items-center gap-3">
                                        <input 
                                            type="number" 
                                            name="min_price" 
                                            value="{{ request('min_price') }}"
                                            placeholder="{{ __('shop.min') }}"
                                            class="form-input"
                                            min="0"
                                        >
                                        <span class="text-gray-400">-</span>
                                        <input 
                                            type="number" 
                                            name="max_price" 
                                            value="{{ request('max_price') }}"
                                            placeholder="{{ __('shop.max') }}"
                                            class="form-input"
                                            min="0"
                                        >
                                    </div>
                                </div>
                                
                                <!-- Stock Filter -->
                                <div>
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input 
                                            type="checkbox" 
                                            name="in_stock" 
                                            value="1"
                                            {{ request('in_stock') ? 'checked' : '' }}
                                            class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                                        >
                                        <span class="text-sm text-gray-700">{{ __('shop.in_stock_only') }}</span>
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn-primary w-full">
                                    {{ __('shop.apply_filters') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <!-- Products Grid -->
                <div class="flex-1">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <h1 class="heading-2">{{ __('shop.all_products') }}</h1>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ __('shop.showing_results', ['count' => $products->total()]) }}
                            </p>
                        </div>
                        
                        <!-- Sort -->
                        <div class="flex items-center gap-3">
                            <label class="text-sm text-gray-600">{{ __('shop.sort_by') }}:</label>
                            <select 
                                name="sort" 
                                onchange="window.location.href = this.value"
                                class="form-input py-2 ltr:pr-10 rtl:pl-10 min-w-[150px]"
                            >
                                @php
                                    $currentSort = request('sort', 'latest');
                                    $queryParams = request()->except('sort');
                                @endphp
                                <option value="{{ route('products.index', array_merge($queryParams, ['sort' => 'latest'])) }}" {{ $currentSort === 'latest' ? 'selected' : '' }}>
                                    {{ __('shop.sort_latest') }}
                                </option>
                                <option value="{{ route('products.index', array_merge($queryParams, ['sort' => 'price_low'])) }}" {{ $currentSort === 'price_low' ? 'selected' : '' }}>
                                    {{ __('shop.sort_price_low') }}
                                </option>
                                <option value="{{ route('products.index', array_merge($queryParams, ['sort' => 'price_high'])) }}" {{ $currentSort === 'price_high' ? 'selected' : '' }}>
                                    {{ __('shop.sort_price_high') }}
                                </option>
                                <option value="{{ route('products.index', array_merge($queryParams, ['sort' => 'name'])) }}" {{ $currentSort === 'name' ? 'selected' : '' }}>
                                    {{ __('shop.sort_name') }}
                                </option>
                            </select>
                        </div>
                    </div>

                    @if($products->count() > 0)
                        <!-- Products Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                            @foreach($products as $product)
                                <x-product.card :product="$product" />
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-12">
                            {{ $products->links() }}
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-16">
                            <div class="w-20 h-20 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('shop.no_products_found') }}</h3>
                            <p class="text-gray-600 mb-6">{{ __('shop.try_different_filters') }}</p>
                            <a href="{{ route('products.index') }}" class="btn-secondary">
                                {{ __('shop.clear_filters') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
