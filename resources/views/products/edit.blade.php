<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Product</h3>

</div>

<div class="card-body">

<form
action="{{ route('products.update',$product->id) }}"
method="POST">

@csrf
@method('PUT')

<input
type="text"
name="name"
class="form-control mb-3"
value="{{ $product->name }}">

<select
name="category_id"
class="form-select mb-3">

@foreach($categories as $category)

<option
value="{{ $category->id }}"
{{ $product->category_id==$category->id?'selected':'' }}>

{{ $category->name }}

</option>

@endforeach

</select>

<input
type="number"
name="price"
class="form-control mb-3"
value="{{ $product->price }}">

<input
type="number"
name="stock"
class="form-control mb-3"
value="{{ $product->stock }}">

<button class="btn btn-warning">

Update

</button>

<a
href="{{ route('products.index') }}"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>
</html>