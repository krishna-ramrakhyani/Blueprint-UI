<select
        name="{{ $name }}"
        class="w-full border rounded px-3 py-2"
>
    @foreach($options as $key => $label)
        <option value="{{ $key }}" @selected(old($name) == $key)>
            {{ $label }}
        </option>
    @endforeach
</select>
