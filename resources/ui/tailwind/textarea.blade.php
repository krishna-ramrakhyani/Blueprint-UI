<textarea
        name="{{ $name }}"
        rows="{{ $rows ?? 4 }}"
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
>{{ old($name, $value ?? '') }}</textarea>
