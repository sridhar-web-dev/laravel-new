@extends('layouts.app')
@section('main')
<div class="col-lg-8">
<div class="card shadow">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Update Product</h2>
            <a href="{{ route('productlist') }}" class="btn btn-info">Manage Product</a>
        </div>
        <form>
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" class="form-control" placeholder="Enter product name">
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select class="form-select">
                    <option selected disabled>Select Category</option>
                    <option>Electronics</option>
                    <option>Fashion</option>
                    <option>Home Appliances</option>
                    <option>Books</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" class="form-control" placeholder="Enter price">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" rows="3"></textarea>
            </div>
            <div class="float-end">
                <button class="btn btn-success">Update Record</button>
            <a href="{{ route('productlist') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection