<div class="container-fluid py-4">
    <h2 class="mb-4">
        {{ $title }}
    </h2>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table id="{{ $tableId }}" class="table table-striped table-bordered mb-0">
                <thead class="table-light">
                <tr>
                    @foreach($columns as $col)
                        <th>
                            {{ ucfirst(str_replace('_',' ', $col)) }}
                        </th>
                    @endforeach
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

