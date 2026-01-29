@php
    $currentLocale = app()->getLocale();
    $locales = [
        'en' => ['name' => 'English', 'flag' => '🇺🇸', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'flag' => 'eg', 'dir' => 'rtl'],
    ];
@endphp

<div x-data="{ open: false }" class="relative">
    <button 
        @click="open = !open"
        @click.away="open = false"
        type="button"
        class="flex items-center gap-1.5 px-2 py-1.5 text-sm text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors"
    >
        <span>{{ $locales[$currentLocale]['flag'] ?? '🌐' }}</span>
        <span class="hidden sm:inline">{{ strtoupper($currentLocale) }}</span>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute ltr:right-0 rtl:left-0 mt-2 w-40 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50"
    >
        @foreach($locales as $code => $locale)
            <a 
                href="{{ route('language.switch', $code) }}"
                class="flex items-center gap-3 px-4 py-2 text-sm {{ $currentLocale === $code ? 'text-primary-600 bg-primary-50' : 'text-gray-700 hover:bg-gray-50' }}"
            >
                <span>{{ $locale['flag'] }}</span>
                <span>{{ $locale['name'] }}</span>
                @if($currentLocale === $code)
                    <svg class="w-4 h-4 ltr:ml-auto rtl:mr-auto text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                @endif
            </a>
        @endforeach
    </div>
</div>
