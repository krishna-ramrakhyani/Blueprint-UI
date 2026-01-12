<form method="POST" action="{{ $action }}">
    @csrf
    {{ $slot }}

    <div class="mt-4">
        @include('vendor.ui-scaffold.tailwind.button', ['slot' => 'Save'])
    </div>
</form>
