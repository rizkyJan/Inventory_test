<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">
            Log Out
        </button>
    </form>
    <h1>Inventory List</h1>
    <a href="{{ route('admin.inventory.create') }}">Create New Inventory Item</a>
    <ul>
        <ul class="list-group">
            @forelse ($inventories as $inventory)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $inventory->name }}</strong>
                    <span class="text-muted">(SKU: {{ $inventory->sku }}, Quantity: {{ $inventory->quantity }})</span>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.inventory.show', $inventory->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                    <a href="{{ route('admin.inventory.edit', $inventory->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.inventory.destroy', $inventory->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $inventory->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </li>
            @empty
            <li class="list-group-item text-center text-muted py-3">Belum ada data barang.</li>
            @endforelse
        </ul>
    </ul>


</body>

</html>