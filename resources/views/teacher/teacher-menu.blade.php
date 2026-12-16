
@php($groupsActive = request()->routeIs('teacher.groups'))
<a
    href="{{ route('teacher.groups') }}"
    @if ($groupsActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-2 text-xs transition duration-200 hover:bg-[#effbf6] hover:text-[#127257] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-semibold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $groupsActive,
        'font-medium text-slate-500' => ! $groupsActive,
    ])
>
    <span class="flex h-8 w-8 items-center justify-center rounded-xl text-[#168d6b] transition group-hover:bg-white lg:h-9 lg:w-9">
        <i data-lucide="users" class="h-4 w-4 lg:h-5 lg:w-5"></i>
    </span>
    <span>Grupos</span>
</a>

@php($classesActive = request()->routeIs('teacher.classes'))
<a
    href="{{ route('teacher.classes') }}"
    @if ($classesActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-2 text-xs transition duration-200 hover:bg-[#effbf6] hover:text-[#127257] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-semibold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $classesActive,
        'font-medium text-slate-500' => ! $classesActive,
    ])
>
    <span class="flex h-8 w-8 items-center justify-center rounded-xl text-[#168d6b] transition group-hover:bg-white lg:h-9 lg:w-9">
        <i data-lucide="calendar-days" class="h-4 w-4 lg:h-5 lg:w-5"></i>
    </span>
    <span>Clases</span>
</a>

@php($justificationsActive = request()->routeIs('teacher.justifications'))
<a
    href="{{ route('teacher.justifications') }}"
    @if ($justificationsActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-2 text-xs transition duration-200 hover:bg-[#effbf6] hover:text-[#127257] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-semibold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $justificationsActive,
        'font-medium text-slate-500' => ! $justificationsActive,
    ])
>
    <span class="flex h-8 w-8 items-center justify-center rounded-xl text-[#168d6b] transition group-hover:bg-white lg:h-9 lg:w-9">
        <i data-lucide="file-text" class="h-4 w-4 lg:h-5 lg:w-5"></i>
    </span>
    <span>Justificantes</span>
</a>
