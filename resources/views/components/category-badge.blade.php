@props(['category'])

@php
    $styles = match ($category) {
        \App\Enums\PackageCategory::UmrohReguler => 'bg-emerald-50/85 text-emerald-900 ring-emerald-700/25',
        \App\Enums\PackageCategory::UmrohPlus => 'bg-blue-50/85 text-blue-900 ring-blue-700/25',
        \App\Enums\PackageCategory::HajiKhusus => 'bg-amber-50/85 text-amber-900 ring-amber-700/25',
        \App\Enums\PackageCategory::HajiFuroda => 'bg-purple-50/85 text-purple-900 ring-purple-700/25',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold whitespace-nowrap ring-1 backdrop-blur-md shadow-xs {$styles}"]) }}>
    {{ $category->label() }}
</span>

