@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null])
<div>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes->merge(['class' => 'input']) }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
               value="{{ $type === 'password' ? '' : old($name, $value) }}"
               {{ $attributes->merge(['class' => 'input']) }}>
    @endif
    @if ($hint) <p class="hint">{{ $hint }}</p> @endif
    @error($name) <p class="err">{{ $message }}</p> @enderror
</div>
