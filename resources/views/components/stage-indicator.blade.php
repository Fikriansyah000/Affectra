@props([
    'currentStage' => 1,
    'stageLabels' => null,
    'alpineCurrentStage' => null,
])

@php
    $defaultLabels = [
        ['icon' => 'waving_hand', 'label' => 'Opening', 'fill' => false],
        ['icon' => 'psychology_alt', 'label' => 'Recall', 'fill' => false],
        ['icon' => 'psychology', 'label' => 'Reflection', 'fill' => true],
        ['icon' => 'favorite', 'label' => 'Affective', 'fill' => false],
        ['icon' => 'search', 'label' => 'Probing', 'fill' => false],
        ['icon' => 'flag', 'label' => 'Closing', 'fill' => false],
    ];
    $stages = $stageLabels ?? $defaultLabels;
    $stageExpression = $alpineCurrentStage ? "Number({$alpineCurrentStage} || 1)" : null;
@endphp

<div class="overflow-x-auto pb-1">
    <div class="relative flex justify-between items-center w-full min-w-[360px] px-2">
        {{-- Connecting Line --}}
        <div class="absolute h-0.5 bg-surface-container-high w-full top-1/2 -translate-y-1/2 z-0 rounded-full"></div>

        @foreach($stages as $index => $stage)
            @php
                $step = $index + 1;
                $isCompleted = $step < $currentStage;
                $isActive = $step === $currentStage;
                $isUpcoming = $step > $currentStage;
                $fillStyle = ($stage['fill'] ?? false) ? "font-variation-settings: 'FILL' 1;" : '';
            @endphp

            <div class="relative z-10 flex flex-col items-center gap-2">
                @if($stageExpression)
                    <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center shadow-md"
                        style="{{ $isCompleted ? '' : 'display: none;' }}"
                        x-show="{{ $stageExpression }} > {{ $step }}">
                        <span class="material-symbols-outlined text-sm">check</span>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-outline hidden md:block"
                        style="{{ $isCompleted ? '' : 'display: none;' }}"
                        x-show="{{ $stageExpression }} > {{ $step }}">{{ $stage['label'] }}</span>

                    <div class="w-10 h-10 rounded-full bg-white border-2 border-primary text-primary flex items-center justify-center shadow-xl scale-110"
                        style="{{ $isActive ? '' : 'display: none;' }}"
                        x-show="{{ $stageExpression }} === {{ $step }}">
                        <span class="material-symbols-outlined" style="{{ $fillStyle }}">{{ $stage['icon'] }}</span>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-primary hidden md:block"
                        style="{{ $isActive ? '' : 'display: none;' }}"
                        x-show="{{ $stageExpression }} === {{ $step }}">{{ $stage['label'] }}</span>

                    <div class="w-8 h-8 rounded-full bg-surface-container-high text-outline flex items-center justify-center"
                        style="{{ $isUpcoming ? '' : 'display: none;' }}"
                        x-show="{{ $stageExpression }} < {{ $step }}">
                        <span class="material-symbols-outlined text-sm">{{ $stage['icon'] }}</span>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-outline hidden md:block"
                        style="{{ $isUpcoming ? '' : 'display: none;' }}"
                        x-show="{{ $stageExpression }} < {{ $step }}">{{ $stage['label'] }}</span>
                @else
                    @if($isCompleted)
                        <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center shadow-md">
                            <span class="material-symbols-outlined text-sm">check</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-outline hidden md:block">{{ $stage['label'] }}</span>
                    @elseif($isActive)
                        <div class="w-10 h-10 rounded-full bg-white border-2 border-primary text-primary flex items-center justify-center shadow-xl scale-110">
                            <span class="material-symbols-outlined" style="{{ $fillStyle }}">{{ $stage['icon'] }}</span>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-primary hidden md:block">{{ $stage['label'] }}</span>
                    @else
                        <div class="w-8 h-8 rounded-full bg-surface-container-high text-outline flex items-center justify-center">
                            <span class="material-symbols-outlined text-sm">{{ $stage['icon'] }}</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-outline hidden md:block">{{ $stage['label'] }}</span>
                    @endif
                @endif
            </div>
        @endforeach
    </div>
</div>
