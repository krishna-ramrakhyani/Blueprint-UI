<form method="POST" action="{{ $action }}">
    @csrf
    {{ $slot }}
    <button class="btn btn-primary mt-3">Save</button>
</form>
