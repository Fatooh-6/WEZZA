<footer class="bg-gray-900 text-gray-300">
    <!-- Main Footer -->
    <div class="container-custom py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            <!-- Brand Column -->
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-lg">W</span>
                    </div>
                    <span class="text-xl font-bold text-white">WEZZA</span>
                </a>
                <p class="text-sm text-gray-400 mb-4 leading-relaxed">
                    {{ __('shop.footer_description') }}
                </p>
                <!-- Social Links -->
                <div class="flex items-center gap-3">
                    <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/aboelftoh_ahmd?utm_source=qr" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/share/1X2ibNHLaH/" class="w-9 h-9 bg-gray-800 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('shop.quick_links') }}</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.home') }}</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.products') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.about_us') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.contact') }}</a></li>
                </ul>
            </div>
            
            <!-- Customer Service -->
            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('shop.customer_service') }}</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.faq') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.shipping_info') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.returns') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-primary-400 transition-colors">{{ __('shop.privacy_policy') }}</a></li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('shop.newsletter') }}</h4>
                <p class="text-sm text-gray-400 mb-4">{{ __('shop.newsletter_description') }}</p>
                <form class="flex gap-2">
                    <input 
                        type="email" 
                        placeholder="{{ __('shop.email_placeholder') }}"
                        class="flex-1 px-4 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-sm text-white placeholder-gray-500 focus:border-primary-500 focus:ring-primary-500"
                    >
                    <button type="submit" class="btn-primary px-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="border-t border-gray-800">
        <div class="container-custom py-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500">
                &copy; {{ date('Y') }} WEZA. {{ __('shop.all_rights_reserved') }}
            </p>
            
            <!-- Payment Methods -->
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-500">{{ __('shop.secure_payment') }}:</span>
                <div class="flex items-center gap-2">
                    <div class="w-10 h-6 bg-gray-800 rounded flex items-center justify-center">
                        <svg class="w-6 h-4" viewBox="0 0 38 24" fill="none"><path fill="#fff" d="M35 0H3C1.3 0 0 1.3 0 3v18c0 1.7 1.4 3 3 3h32c1.7 0 3-1.3 3-3V3c0-1.7-1.4-3-3-3z"/><path fill="#006FCF" d="M35 1c1.1 0 2 .9 2 2v18c0 1.1-.9 2-2 2H3c-1.1 0-2-.9-2-2V3c0-1.1.9-2 2-2h32"/></svg>
                    </div>
                    <div class="w-10 h-6 bg-gray-800 rounded flex items-center justify-center">
                        <svg class="w-6 h-4" viewBox="0 0 38 24" fill="none"><path fill="#fff" d="M35 0H3C1.3 0 0 1.3 0 3v18c0 1.7 1.4 3 3 3h32c1.7 0 3-1.3 3-3V3c0-1.7-1.4-3-3-3z"/><circle cx="15" cy="12" r="7" fill="#EB001B"/><circle cx="23" cy="12" r="7" fill="#F79E1B"/><path fill="#FF5F00" d="M19 7.5c1.3 1.1 2 2.7 2 4.5s-.7 3.4-2 4.5c-1.3-1.1-2-2.7-2-4.5s.7-3.4 2-4.5z"/></svg>
                    </div>
                    <div class="w-10 h-6 bg-gray-800 rounded flex items-center justify-center">
                        <svg class="w-6 h-4" viewBox="0 0 38 24" fill="none"><path fill="#fff" d="M35 0H3C1.3 0 0 1.3 0 3v18c0 1.7 1.4 3 3 3h32c1.7 0 3-1.3 3-3V3c0-1.7-1.4-3-3-3z"/><path fill="#1A1F71" d="M15.5 16.5h-2l1.3-8h2l-1.3 8zm7.2-7.8c-.4-.2-1-.3-1.8-.3-2 0-3.4 1-3.4 2.5 0 1.1 1 1.7 1.8 2 .8.4 1.1.6 1.1 1 0 .5-.7.8-1.3.8-.8 0-1.3-.1-2-.4l-.3-.1-.3 1.7c.5.2 1.4.4 2.4.4 2.1 0 3.5-1 3.5-2.6 0-.9-.5-1.5-1.7-2.1-.7-.3-1.1-.6-1.1-.9 0-.3.4-.6 1.1-.6.6 0 1.1.1 1.5.3l.2.1.3-1.7zm4.8-.2h-1.5c-.5 0-.8.1-1 .6l-2.9 6.9h2l.4-1.1h2.5l.2 1.1h1.8l-1.5-7.5zm-2.2 4.9c.2-.4.8-2.1.8-2.1l.2.9.5 1.2h-1.5z"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Developer Credit -->
    <div class="bg-gray-950 border-t border-gray-800">
        <div class="container-custom py-4 text-center">
            <p class="text-sm text-gray-400">
                {{ __('shop.developed_by') }} 
                <a href="https://wa.me/201024730375" target="_blank" style="text-decoration: none; color: inherit;">ABO_ELFTOH AHMED</a>
            </p>
            <p class="text-xs text-gray-500 mt-1">
                <a href="tel:01024730375" class="hover:text-primary-400 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    01024730375
                </a>
            </p>
        </div>
    </div>
</footer>
