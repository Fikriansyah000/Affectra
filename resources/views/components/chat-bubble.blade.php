@props([
    'role' => 'bot',
    'message' => '',
    'timestamp' => null,
    'tahap' => null,
])

@if($role === 'bot')
<div class="flex items-start gap-3 sm:gap-4 max-w-[92%] sm:max-w-[85%]">
    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white flex-shrink-0 flex items-center justify-center shadow-sm border border-outline-variant/20">
        <span class="material-symbols-outlined text-primary">smart_toy</span>
    </div>
    <div class="flex flex-col gap-1">
        <div class="bg-surface-container-lowest p-4 sm:p-5 rounded-2xl rounded-tl-none shadow-sm border border-outline-variant/10 text-sm sm:text-base text-on-surface leading-relaxed">
            {!! nl2br(e($message)) !!}
        </div>
        @if($timestamp)
            <span class="text-[10px] font-bold uppercase tracking-tighter text-outline ml-1">Affectra • {{ $timestamp }}</span>
        @endif
    </div>
</div>
@else
<div class="flex items-start gap-3 sm:gap-4 self-end max-w-[92%] sm:max-w-[85%] flex-row-reverse">
    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary-container flex-shrink-0 flex items-center justify-center shadow-lg">
        <span class="material-symbols-outlined text-white">person</span>
    </div>
    <div class="flex flex-col items-end gap-1">
        <div class="bg-primary p-4 sm:p-5 rounded-2xl rounded-tr-none shadow-md text-sm sm:text-base text-on-primary leading-relaxed">
            {!! nl2br(e($message)) !!}
        </div>
        @if($timestamp)
            <span class="text-[10px] font-bold uppercase tracking-tighter text-outline mr-1">Kamu • {{ $timestamp }}</span>
        @endif
    </div>
</div>
@endif
