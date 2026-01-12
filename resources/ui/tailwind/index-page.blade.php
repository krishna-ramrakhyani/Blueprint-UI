<div class="p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-semibold">{{ $title }}</h1>
        <a href="{{ $createUrl }}">
            @include('vendor.ui-scaffold.tailwind.button', ['slot' => 'Create'])
        </a>
    </div>

    {{ $datatable }}
</div>
