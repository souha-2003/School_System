@props([
    'name',
    'label',
    'options' => [],
    'selected' => ''
])

<label for="{{ $name }}">{{ $label }}</label>

<select
    class="form-control @error($name) is-invalid @enderror"
    name="{{ $name }}"
    id="{{ $name }}"
>
    @foreach ($options as $value => $text)
        <option
            value="{{ $value }}"
            @selected($value == old($name, $selected))
        >
            {{ $text }}
        </option>
    @endforeach
</select>

@error($name)
    <p class="text-danger">{{ $message }}</p>
@enderror
