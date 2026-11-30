@props(['name', 'label', 'options' => [], 'selected' => null])
@php($current = (string) old($name, $selected))
<label for="{{ $name }}" class="form-label">{{ $label }}</label>
<select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
    <option value="" disabled @selected($current === '')>Pilih…</option>
    @foreach ($options as $value => $text)
        <option value="{{ $value }}" @selected($current === (string) $value)>{{ $text }}</option>
    @endforeach
</select>
@error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
