{{-- Flash Messages - Modern Tailwind Design --}}

{{-- SUCCESS --}}
@if (session('success'))
<div 
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 4000)"
    x-show="show"
    x-transition.opacity.duration.300ms
    class="mb-4"
>
    <div class="flex items-start gap-3 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg shadow-sm">

        {{-- Icon --}}
        <div class="text-green-600 text-xl">
            ✓
        </div>

        <div class="flex-1">
            <p class="font-semibold">Success</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>

        {{-- Close Button --}}
        <button 
            @click="show = false"
            class="text-green-700 hover:text-green-900 font-bold text-lg"
        >
            ×
        </button>

    </div>
</div>
@endif



{{-- ERROR --}}
@if (session('error'))
<div 
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 5000)"
    x-show="show"
    x-transition.opacity.duration.300ms
    class="mb-4"
>
    <div class="flex items-start gap-3 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg shadow-sm">

        {{-- Icon --}}
        <div class="text-red-600 text-xl">
            ⚠
        </div>

        <div class="flex-1">
            <p class="font-semibold">Error</p>
            <p class="text-sm">{{ session('error') }}</p>
        </div>

        {{-- Close --}}
        <button 
            @click="show = false"
            class="text-red-700 hover:text-red-900 font-bold text-lg"
        >
            ×
        </button>

    </div>
</div>
@endif



{{-- VALIDATION ERRORS --}}
@if ($errors->any())
<div 
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 6000)"
    x-show="show"
    x-transition.opacity.duration.300ms
    class="mb-4"
>
    <div class="flex items-start gap-3 bg-yellow-50 border border-yellow-300 text-yellow-900 px-4 py-3 rounded-lg shadow-sm">

        {{-- Icon --}}
        <div class="text-yellow-500 text-xl">
            !
        </div>

        <div class="flex-1">
            <p class="font-semibold">Please fix the following:</p>
            <ul class="text-sm list-disc list-inside mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Close --}}
        <button 
            @click="show = false"
            class="text-yellow-700 hover:text-yellow-900 font-bold text-lg"
        >
            ×
        </button>

    </div>
</div>
@endif
