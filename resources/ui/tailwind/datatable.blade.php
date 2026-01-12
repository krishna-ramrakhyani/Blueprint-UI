<div class="p-6">
    <h1 class="text-2xl font-semibold mb-6 text-gray-800">
        {{ $title }}
    </h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table id="{{ $tableId }}" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                @foreach($columns as $col)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        {{ ucfirst(str_replace('_',' ', $col)) }}
                    </th>
                @endforeach
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200"></tbody>
        </table>
    </div>
</div>
