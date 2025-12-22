@props(['id', 'name', 'label' => '', 'required' => false])

<div class="flex items-center justify-between relative">
    <label class="checkbox-common flex items-center gap-[0.64rem] cursor-pointer select-none mb-0"
        for="{{ $id }}">
        <input type="checkbox" @if ($required) required @endif id="{{ $id }}"
            name="={{ $name }}">
        <div class="checkbox-box size-[1rem] border-2 border-gray-300 rounded transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3"
                stroke-linecap="round" stroke-linejoin="round"
                class="check-icon w-3 h-3 opacity-0 transition-opacity duration-200">
                <path d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <span class="mb-0">{{ $label }}</span>
    </label>

    {{ $slot }}
</div>
