@props([
    'id',
    'name',
    'label' => '',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'container_style' => '',
    'label_style' => '',
    'input_style' => '',
])

<div class="relative mx-auto mb-[var(--spacing-md)] space-y-[var(--spacing-xs)] {{ $container_style }}">
    @if ($label)
        <label for="{{ $id }}" class="font-semibold {{ $label_style }}">
            {{ $label }}
        </label>
    @endif

    <div class="relative flex items-center">
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
            value="{{ old($name, $value) }}" @if ($required) required @endif
            class="{{ $input_style }} @if ($errors->has($name)) border-red-600 outline-red-600 @endif">
        @if ($type === 'password')
            <button type="button" class="absolute -right-1 text-gray-500" onclick="togglePassword('password', this)">
                <!-- Default icon (eye) -->
                <x-heroicon-s-eye class="size-4 eye-open" />
                <x-heroicon-s-eye-slash class="size-4 eye-slash hidden" />
            </button>
        @endif
    </div>

    @error($name)
        <div class="alert-danger-common">
            {{ $message }}
        </div>
    @enderror
</div>
