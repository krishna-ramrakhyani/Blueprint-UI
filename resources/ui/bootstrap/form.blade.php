<form method="{{ $method }}" action="{{ $action }}">
    @csrf
    {!! $content !!}
</form>
