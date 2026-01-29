<x-app-layout>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100" height="100" fill="url(#grid)"/>
            </svg>
        </div>
        
        <div class="container-custom relative">
            <div class="py-16 lg:py-24 flex flex-col lg:flex-row items-center gap-12">
                <!-- Hero Content -->
                <div class="flex-1 text-center lg:text-start">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm text-white/90 mb-6">
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        {{ __('shop.hero_badge') }}
                    </span>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                        {{ __('shop.hero_title') }}
                        <span class="block text-primary-200">{{ __('shop.hero_title_highlight') }}</span>
                    </h1>
                    
                    <p class="text-lg text-white/80 mb-8 max-w-xl mx-auto lg:mx-0">
                        {{ __('shop.hero_description') }}
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="{{ route('products.index') }}" class="w-full sm:w-auto btn bg-white text-primary-600 hover:bg-gray-100 px-8 py-3.5 text-base font-semibold shadow-lg hover:shadow-xl transition-all">
                            {{ __('shop.shop_now') }}
                            <svg class="w-5 h-5 ltr:ml-2 rtl:mr-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                        <a href="#featured" class="w-full sm:w-auto btn bg-transparent text-white border-2 border-white/30 hover:border-white/50 hover:bg-white/10 px-8 py-3.5 text-base font-semibold">
                            {{ __('shop.explore_products') }}
                        </a>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex items-center justify-center lg:justify-start gap-8 mt-12 pt-8 border-t border-white/20">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white">10K+</div>
                            <div class="text-sm text-white/70">{{ __('shop.happy_customers') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white">500+</div>
                            <div class="text-sm text-white/70">{{ __('shop.products_available') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white">4.9</div>
                            <div class="text-sm text-white/70">{{ __('shop.average_rating') }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Hero Image -->
                <div class="flex-1 relative">
                    <div class="relative w-full max-w-lg mx-auto">
                        <!-- Decorative Elements -->
                        <div class="absolute -top-8 -left-8 w-24 h-24 bg-primary-400/30 rounded-full blur-2xl"></div>
                        <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-primary-300/30 rounded-full blur-2xl"></div>
                        
                        <!-- Main Image Card -->
                        <div class="relative bg-white/10 backdrop-blur-sm rounded-3xl p-4 shadow-2xl">
                            <img 
                                src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=600&fit=crop" 
                                alt="Shopping"
                                class="w-full h-80 lg:h-96 object-cover rounded-2xl"
                            >
                            
                            <!-- Floating Card -->
                            <div class="absolute -bottom-6 ltr:-left-6 rtl:-right-6 bg-white rounded-xl shadow-lg p-4 flex items-center gap-3">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ __('shop.fast_delivery') }}</div>
                                    <div class="text-xs text-gray-500">{{ __('shop.delivery_time') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Badges -->
    <section class="py-8 border-b border-gray-100 bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
                <!-- Free Shipping -->
                <div class="flex items-center gap-4 p-4">
                    <div class="w-12 h-12 bg-primary-100 text-primary-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">{{ __('shop.free_shipping') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('shop.free_shipping_desc') }}</p>
                    </div>
                </div>
                
                <!-- Secure Payment -->
                <div class="flex items-center gap-4 p-4">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">{{ __('shop.secure_payment') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('shop.secure_payment_desc') }}</p>
                    </div>
                </div>
                
                <!-- 24/7 Support -->
                <div class="flex items-center gap-4 p-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">{{ __('shop.support_24_7') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('shop.support_desc') }}</p>
                    </div>
                </div>
                
                <!-- Easy Returns -->
                <div class="flex items-center gap-4 p-4">
                    <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">{{ __('shop.easy_returns') }}</h4>
                        <p class="text-xs text-gray-500">{{ __('shop.easy_returns_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="heading-2 mb-4">{{ __('shop.browse_categories') }}</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">{{ __('shop.categories_description') }}</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 lg:gap-6">
                @php
                    $categories = [
                        ['name' => __('shop.category_electronics'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />', 'color' => 'primary'],
                        ['name' => __('shop.category_fashion'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />', 'color' => 'pink'],
                        ['name' => __('shop.category_home'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />', 'color' => 'green'],
                        ['name' => __('shop.category_sports'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />', 'color' => 'orange'],
                        ['name' => __('shop.category_beauty'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />', 'color' => 'rose'],
                        ['name' => __('shop.category_books'), 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />', 'color' => 'blue'],
                    ];
                    
                    $colorClasses = [
                        'primary' => 'bg-primary-100 text-primary-600 group-hover:bg-primary-600 group-hover:text-white',
                        'pink' => 'bg-pink-100 text-pink-600 group-hover:bg-pink-600 group-hover:text-white',
                        'green' => 'bg-green-100 text-green-600 group-hover:bg-green-600 group-hover:text-white',
                        'orange' => 'bg-orange-100 text-orange-600 group-hover:bg-orange-600 group-hover:text-white',
                        'rose' => 'bg-rose-100 text-rose-600 group-hover:bg-rose-600 group-hover:text-white',
                        'blue' => 'bg-blue-100 text-blue-600 group-hover:bg-blue-600 group-hover:text-white',
                    ];
                @endphp
                
                @foreach($categories as $category)
                    <a href="{{ route('products.index') }}" class="group block">
                        <div class="card-hover p-6 text-center">
                            <div class="w-14 h-14 mx-auto mb-4 rounded-xl flex items-center justify-center transition-all duration-300 {{ $colorClasses[$category['color']] }}">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $category['icon'] !!}
                                </svg>
                            </div>
                            <h3 class="font-medium text-gray-900 text-sm">{{ $category['name'] }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="featured" class="section bg-gray-50">
        <div class="container-custom">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="heading-2 mb-2">{{ __('shop.featured_products') }}</h2>
                    <p class="text-gray-600">{{ __('shop.featured_description') }}</p>
                </div>
                <a href="{{ route('products.index') }}" class="hidden sm:flex items-center gap-2 text-primary-600 hover:text-primary-700 font-medium transition-colors">
                    {{ __('shop.view_all') }}
                    <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
            
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products->take(8) as $product)
                        <x-product.card :product="$product" />
                    @endforeach
                </div>
                
                <div class="mt-12 text-center sm:hidden">
                    <a href="{{ route('products.index') }}" class="btn-primary px-8">
                        {{ __('shop.view_all_products') }}
                    </a>
                </div>
            @else
                <div class="text-center py-16">
                    <div class="w-20 h-20 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ __('shop.no_products') }}</h3>
                    <p class="text-gray-600 mb-6">{{ __('shop.no_products_desc') }}</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 lg:py-24 bg-primary-600">
        <div class="container-custom text-center">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">{{ __('shop.cta_title') }}</h2>
            <p class="text-lg text-white/80 mb-8 max-w-2xl mx-auto">{{ __('shop.cta_description') }}</p>
            
            <form class="flex flex-col sm:flex-row gap-4 justify-center max-w-md mx-auto">
                <input 
                    type="email" 
                    placeholder="{{ __('shop.email_placeholder') }}"
                    class="flex-1 px-6 py-3 rounded-lg border-0 focus:ring-2 focus:ring-white/50"
                >
                <button type="submit" class="btn bg-white text-primary-600 hover:bg-gray-100 px-8 py-3 font-semibold">
                    {{ __('shop.subscribe') }}
                </button>
            </form>
            
            <p class="text-sm text-white/60 mt-4">{{ __('shop.newsletter_note') }}</p>
        </div>
    </section>
</x-app-layout>
