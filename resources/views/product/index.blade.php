@extends('layouts.app')
@section('main')

<div class="col-lg-12">
    <div class="card shadow">
        <div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Product List</h2>
    <a href="{{ route('addproduct') }}" class="btn btn-primary">+ Add Product</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <!-- Example Static Data -->
        <tr>
            <td>1</td>
            <td>Sample Product 1</td>
            <td>$100</td>
            <td>
                <button class="btn btn-sm btn-warning">Edit</button>
                <button class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>

        <tr>
            <td>2</td>
            <td>Sample Product 2</td>
            <td>$200</td>
            <td>
                <button class="btn btn-sm btn-warning">Edit</button>
                <button class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>
    </tbody>

</table>
</div>
</div>
</div>
@endsection