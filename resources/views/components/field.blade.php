@props(['name', 'label', 'type' => 'text', 'value' => null])
<label for="{{ $name }}" class="form-label">{{ $label }}</label>
<input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value ?? old($name) }}"
       {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>
@error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
