<select name="{{ $name }}" class="form-select {{ $class }}">
        @foreach($options as $k => $v)
                <option value="{{ $k }}" {{ $k == $value ? 'selected' : '' }}>{{ $v }}</option>
        @endforeach
</select>
