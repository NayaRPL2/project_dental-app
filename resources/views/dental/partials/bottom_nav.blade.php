<div class="bg-white border-t border-gray-100 px-6 py-3.5 flex justify-between items-center text-lg text-gray-400 rounded-t-[25px] shadow-lg">
    <a href="{{ route('dental.homepage') }}" class="{{ $active == 'home' ? 'text-[#0d7c85]' : 'hover:text-gray-600' }}"><i class="fa-solid fa-house text-sm"></i></a>
    <a href="{{ route('dental.search') }}" class="{{ $active == 'search' ? 'text-[#0d7c85]' : 'hover:text-gray-600' }}"><i class="fa-solid fa-magnifying-glass text-sm"></i></a>
    <a href="{{ route('dental.nearby') }}" class="{{ $active == 'list' ? 'text-[#0d7c85]' : 'hover:text-gray-600' }}"><i class="fa-solid fa-calendar-days text-sm"></i></a>
    <a href="#" class="{{ $active == 'profile' ? 'text-[#0d7c85]' : 'hover:text-gray-600' }}"><i class="fa-regular fa-user text-sm"></i></a>
</div>