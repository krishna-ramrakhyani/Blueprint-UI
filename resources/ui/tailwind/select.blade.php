<select name="{{ $name }}" class="border rounded px-3 py-2 {{ $class }}">
        @foreach($options as $k => $v)
                <option value="{{ $k }}" {{ $k == $value ? 'selected' : '' }}>{{ $v }}</option>
        @endforeach
</select>
