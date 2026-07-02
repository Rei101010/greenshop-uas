<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenShop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-lg border-0 rounded-4">

        <div class="card-header bg-success text-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h2 class="mb-1">
                        🌿 GreenShop Product Catalog
                    </h2>

                    <small>
                        Manage your products efficiently
                    </small>

                </div>

                <a href="{{ route('products.create') }}"
                   class="btn btn-light fw-bold">

                    ➕ Add Product

                </a>

            </div>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">

                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">

                    </button>

                </div>

            @endif

            <table class="table table-hover align-middle">

                <thead class="table-success">

                <tr>

                    <th>No</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th width="170">Action</th>

                </tr>

                </thead>

                <tbody>

                @foreach($products as $product)

                    <tr>

                        <td>

                            {{ ($products->currentPage()-1)*$products->perPage()+$loop->iteration }}

                        </td>

                        <td>

                            {{ $product->name }}

                        </td>

                        <td>

                            {{ $product->category->name }}

                        </td>

                        <td class="text-success fw-bold">

                            Rp {{ number_format($product->price,0,',','.') }}

                        </td>

                        <td>

                            @if($product->stock > 50)

                                <span class="badge bg-success">

                                    {{ $product->stock }}

                                </span>

                            @elseif($product->stock > 20)

                                <span class="badge bg-warning text-dark">

                                    {{ $product->stock }}

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    {{ $product->stock }}

                                </span>

                            @endif

                        </td>

                        <td>

                            <a
                                href="{{ route('products.edit',$product->id) }}"
                                class="btn btn-warning btn-sm">

                                ✏️ Edit

                            </a>

                            <form
                                action="{{ route('products.destroy',$product->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this product?')">

                                    🗑 Delete

                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

            <div class="d-flex justify-content-center mt-4">

                {{ $products->links() }}

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>