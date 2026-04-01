@props(['value','required'=>false])
<label class="form-label">
    {{ $value ?? $slot }}
    <span
    class="text-danger">{{ $required ? '*' : ''  }}</span>
</label>