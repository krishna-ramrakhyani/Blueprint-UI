<form method="{{ $method }}" action="{{ $action }}" class="space-y-4">
    @csrf
    {!! $content !!}
</form>
