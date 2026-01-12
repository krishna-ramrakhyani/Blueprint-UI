<input
        type="{{ $type ?? 'text' }}"
        name="{{ $name }}"
        value="{{ old($name, $value ?? '') }}"
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400"
/>
