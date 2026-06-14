@props([
    'level' => 'receiving',
    'confidence' => null
])

@php
    $levelConfig = [
        'receiving' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'dot' => 'bg-blue-500', 'label' => 'Receiving'],
        'responding' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500', 'label' => 'Responding'],
        'valuing' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'dot' => 'bg-emerald-500', 'label' => 'Valuing'],
        'organization' => ['bg' => 'bg-violet-100', 'text' => 'text-violet-700', 'dot' => 'bg-violet-500', 'label' => 'Organization'],
        'characterization' => ['bg' => 'bg-rose-100', 'text' => 'text-rose-700', 'dot' => 'bg-rose-500', 'label' => 'Characterization'],
    ];

    $confidenceConfig = [
        'tinggi' => ['dot' => 'bg-emerald-500', 'label' => 'Tinggi'],
        'sedang' => ['dot' => 'bg-amber-500', 'label' => 'Sedang'],
        'rendah' => ['dot' => 'bg-red-500', 'label' => 'Rendah'],
    ];

    $lc = $levelConfig[$level] ?? $levelConfig['receiving'];
    $cc = $confidence ? ($confidenceConfig[$confidence] ?? null) : null;
@endphp

<span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full {{ $lc['bg'] }} {{ $lc['text'] }} text-sm font-bold"
      title="{{ $lc['label'] }}{{ $cc ? ' — Confidence: ' . $cc['label'] : '' }}">
    <span class="w-2 h-2 rounded-full {{ $lc['dot'] }} {{ $level === 'responding' ? 'animate-pulse' : '' }}"></span>
    {{ $lc['label'] }}
    @if($cc)
        <span class="w-1.5 h-1.5 rounded-full {{ $cc['dot'] }} ml-1" title="Confidence: {{ $cc['label'] }}"></span>
    @endif
</span>
