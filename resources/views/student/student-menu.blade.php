{{-- Inicio --}}
@php($homeActive = request()->routeIs('student.home'))
<a
    href="{{ route('student.home') }}"
    @if ($homeActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-1.5 text-[11px] transition duration-200 hover:bg-[#e4f8ed] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-bold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $homeActive,
        'font-semibold text-[#789287]' => ! $homeActive,
    ])
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-[#168d6b] shadow-sm transition group-hover:bg-[#f7fbf8] lg:h-9 lg:w-9">
        <i data-lucide="House" class="h-5 w-5"></i>
    </span>

    <span class="whitespace-nowrap">Inicio</span>
</a>

{{-- Escanear QR --}}
@php($scanActive = request()->routeIs('student.scan'))
<a
    href="{{ route('student.scan') }}"
    @if ($scanActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-1.5 text-[11px] transition duration-200 hover:bg-[#effbf6] hover:text-[#127257] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-bold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $scanActive,
        'font-semibold text-[#789287]' => ! $scanActive,
    ])
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-[#168d6b] transition group-hover:bg-white lg:h-9 lg:w-9">
        <i data-lucide="ScanQrCode" class="h-5 w-5"></i>
    </span>

    <span class="whitespace-nowrap">Escanear</span>
</a>

{{-- Mis clases --}}
@php($classesActive = request()->routeIs('student.classes'))
<a
    href="{{ route('student.classes') }}"
    @if ($classesActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-1.5 text-[11px] transition duration-200 hover:bg-[#effbf6] hover:text-[#127257] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-bold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $classesActive,
        'font-semibold text-[#789287]' => ! $classesActive,
    ])
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-[#168d6b] transition group-hover:bg-white lg:h-9 lg:w-9">
        <i data-lucide="calendar-days" class="h-5 w-5"></i>
    </span>

    <span class="whitespace-nowrap">Mis clases</span>
</a>

{{-- Justificaciones --}}
@php($justificationsActive = request()->routeIs('student.justifications'))
<a
    href="{{ route('student.justifications') }}"
    @if ($justificationsActive) aria-current="page" @endif
    @class([
        'group flex min-h-14 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl px-1 text-[10px] transition duration-200 hover:bg-[#effbf6] hover:text-[#127257] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#b5ebd2] sm:text-[11px] lg:min-h-0 lg:flex-row lg:justify-start lg:gap-3 lg:px-4 lg:py-3 lg:text-sm',
        'bg-[#effbf6] font-bold text-[#127257] ring-1 ring-inset ring-[#d8f5e7]' => $justificationsActive,
        'font-semibold text-[#789287]' => ! $justificationsActive,
    ])
>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-[#b96d48] transition group-hover:bg-white lg:h-9 lg:w-9">
        <i data-lucide="file-text" class="h-5 w-5"></i>
    </span>

    <span class="whitespace-nowrap">Justificaciones</span>
</a>
