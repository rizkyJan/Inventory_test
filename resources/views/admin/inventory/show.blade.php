<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Inventory Item Details</h1>
    <h1>{{ $inventory->name }}</h1>
    <p>SKU: {{ $inventory->sku }}</p>
    <p>Quantity: {{ $inventory->quantity }}</p>

    back to <a href="{{ route('admin.inventory.index') }}">Inventory List</a>
</body>

</html>