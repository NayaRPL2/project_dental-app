@props(['icon', 'label'])

<div class="flex flex-col items-center">
    <div class="w-12 h-12 bg-gray-50 border border-gray-100 rounded-2xl flex items-center justify-center text-[#0d7c85] shadow-sm hover:bg-[#e6f2f3] transition cursor-pointer">
        <i class="fa-solid {{ $icon }} text-lg"></i>
    </div>
    <span class="text-[11px] font-medium text-gray-600 mt-2 leading-tight max-w-[70px] text-center">{{ $label }}</span>
</div>