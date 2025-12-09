<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Add Product</h2>
    <<form action="{{ route('produk.store') }}" method="POST">
    @csrf

    <input name="name" value="{{ old('name') }}"><br>
    <input name="price" value="{{ old('price') }}"><br>
    <input name="stock" value="{{ old('stock') }}"><br>
    <textarea name="description">{{ old('description') }}</textarea><br>

    <button type="submit">Add</button>
</form>


</body>

</html>
