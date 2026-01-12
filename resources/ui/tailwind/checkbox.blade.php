<label class="inline-flex items-center space-x-2">
    <input
            type="checkbox"
            name="{{ $name }}"
            value="1"
            @checked(old($name, $checked ?? false))
            class="rounded border-gray-300"
    >
    <span>{{ $label }}</span>
</label>
