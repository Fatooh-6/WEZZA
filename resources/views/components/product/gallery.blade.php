@props([
    'images' => [],
    'mainImage' => null,
    'productName' => '',
])

<div x-data="{ 
    activeImage: '{{ $mainImage ? asset('storage/' . $mainImage) : '' }}',
    images: {{ json_encode($images) }}
}" class="space-y-4">
    <!-- Main Image -->
    <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden">
        <template x-if="activeImage">
            <img 
                :src="activeImage" 
                alt="{{ $productName }}"
                class="w-full h-full object-cover"
            >
        </template>
        <template x-if="!activeImage">
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </template>
    </div>
    
    <!-- Thumbnails (if multiple images) -->
    @if(count($images) > 1)
        <div class="grid grid-cols-4 gap-3">
            @foreach($images as $image)
                <button 
                    type="button"
                    @click="activeImage = '{{ asset('storage/' . $image) }}'"
                    class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 transition-colors"
                    :class="activeImage === '{{ asset('storage/' . $image) }}' ? 'border-primary-500' : 'border-transparent hover:border-gray-300'"
                >
                    <img 
                        src="{{ asset('storage/' . $image) }}" 
                        alt="{{ $productName }}"
                        class="w-full h-full object-cover"
                    >
                </button>
            @endforeach
        </div>
    @endif
</div>
