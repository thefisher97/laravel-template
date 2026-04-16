@props([
    'type' => 'text', // text, circle, block, card
    'count' => 1,
    'width' => 'full', // full, [any w- class]
    'height' => null,  // null = default for type
    'class' => '',
])

@php
    $baseClass = "premium-shimmer bg-white/5 " . $class;
    
    $typeClasses = [
        'text' => 'h-3 w-' . $width . ' rounded-lg mb-3',
        'circle' => 'h-12 w-12 rounded-full',
        'block' => 'h-24 w-' . $width . ' rounded-xl',
        'card' => 'h-48 w-' . $width . ' rounded-3xl',
    ];

    if ($height) {
        $typeClasses[$type] = preg_replace('/h-\d+/', 'h-' . $height, $typeClasses[$type]);
    }

    $finalClass = $baseClass . ' ' . $typeClasses[$type];
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @for ($i = 0; $i < $count; $i++)
        <div class="{{ $finalClass }}" 
             style="{{ $i === $count - 1 && $type === 'text' && $count > 1 ? 'width: 65%' : '' }}">
        </div>
    @endfor
</div>
