@props([
    'name' => '',
    'options' => [],
    'selected' => '',
    'placeholder' => '-- Pilih Opsi --',
    'required' => false,
    'xModel' => null,
    'size' => 'md',
])

@php
    $paddingClass = $size === 'xs' ? 'py-1.5 px-2.5 text-xs' : 'py-2 px-3 text-sm';
    $itemTextClass = $size === 'xs' ? 'text-xs' : 'text-sm';
@endphp

<div
    x-data="{
        open: false,
        options: {{ Js::from($options) }},
        value: {{ $xModel ? $xModel : Js::from((string) $selected) }},
        get selectedLabel() {
            for (let i = 0; i < this.options.length; i++) {
                if (String(this.options[i].value) === String(this.value)) {
                    return this.options[i].label;
                }
            }
            return '{{ $placeholder }}';
        },
        selectOption(val) {
            this.value = val;
            @if ($xModel)
                {{ $xModel }} = val;
            @endif
            this.open = false;
        }
    }"
    @if ($xModel)
        x-effect="value = {{ $xModel }}"
    @endif
    @click.away="open = false"
    class="relative w-full"
>
    @if ($name)
        <input type="hidden" name="{{ $name }}" :value="value" @if($required) required @endif>
    @endif

    <button
        type="button"
        @click="open = !open"
        class="w-full flex items-center justify-between gap-2 bg-white border border-gray-300 hover:border-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-lg shadow-xs transition duration-150 text-left {{ $paddingClass }}"
    >
        <span :class="value === '' || value === null ? 'text-gray-400' : 'text-gray-800 font-medium'" class="truncate" x-text="selectedLabel"></span>
        <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="open ? 'rotate-180 text-indigo-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-40 mt-1.5 w-full bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-y-auto py-1"
    >
        @foreach ($options as $opt)
            <button
                type="button"
                @click="selectOption('{{ $opt['value'] }}')"
                class="w-full px-3 py-2 text-left flex items-center justify-between gap-2 hover:bg-indigo-50/80 transition {{ $itemTextClass }}"
                :class="String(value) === '{{ $opt['value'] }}' ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-gray-700'"
            >
                <span>{{ $opt['label'] }}</span>
                <svg x-show="String(value) === '{{ $opt['value'] }}'" class="w-4 h-4 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </button>
        @endforeach
    </div>
</div>