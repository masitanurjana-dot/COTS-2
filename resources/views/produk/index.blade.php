<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>List Product</h2>
<a href="{{ route('produk.create') }}">add produk</a>

<table border="1">
    <tr>
        <th>Name</th><th>Price</th><th>Stock</th><th>Action</th>
    </tr>
    @foreach($data as $b)
    <tr>
        <td>{{ $b->name }}</td>
        <td>{{ $b->price }}</td>
        <td>{{ $b->stock }}</td>
        <td>
            <a href="{{ route('produk.edit', $b->id) }}">Edit</a>
            <form action="{{ route('produk.destroy', $b->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit">delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>