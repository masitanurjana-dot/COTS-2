<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<h2>Edit Buku</h2>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h2>Edit Product</h2>
    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
        @csrf @method('PUT')
        <input name="name" value="{{ $produk->name }}"><br>
        <input name="price" value="{{ $produk->price }}"><br>
        <input name="stock" value="{{ $produk->stock }}"><br>
        <textarea name="description">{{ $produk->description }}</textarea><br>
        <button type="submit">Update</button>
    </form>

</body>

</html>
