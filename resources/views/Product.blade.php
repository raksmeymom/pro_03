@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">

        <!-- Product Table -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Products</div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Category</th>
                                <th>Subcategory</th>
                                <th>User</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($item->image)
                                        <img src="{{ asset('products/'.$item->image) }}" width="50" class="rounded">
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>${{ $item->price }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ $item->subcategory->name ?? 'N/A' }}</td> 
                                <td>{{ $item->user->name }}</td>
                                <td>
                                    
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProduct-{{ $item->id }}">
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="{{ route('product.delete', $item->id) }}" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editProduct-{{ $item->id }}">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Product</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="{{ route('product.update', $item->id) }}" enctype="multipart/form-data">
                                                @csrf

                                                <div class="mb-3">
                                                    <label>Category</label>
                                                    <select name="category_id" id="category-edit-{{ $item->id }}" class="form-control">
                                                        @foreach($categories as $cat)
                                                            <option value="{{ $cat->id }}" {{ $cat->id == $item->category_id ? 'selected' : '' }}>
                                                                {{ $cat->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Subcategory</label>
                                                    <select name="subcategory_id" id="subcategory-edit-{{ $item->id }}" class="form-control">
                                                        @foreach($item->category->subcategories as $sub)
                                                            <option value="{{ $sub->id }}" {{ $sub->id == $item->subcategory_id ? 'selected' : '' }}>
                                                                {{ $sub->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Name</label>
                                                    <input type="text" name="name" value="{{ $item->name }}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label>Price</label>
                                                    <input type="number" step="0.01" name="price" value="{{ $item->price }}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label>Quantity</label>
                                                    <input type="number" name="qty" value="{{ $item->qty }}" class="form-control">
                                                </div>

                                                <div class="mb-3">
                                                    <label>Description</label>
                                                    <textarea name="description" class="form-control">{{ $item->description }}</textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label>Image</label>
                                                    <input type="file" name="image" class="form-control">
                                                    @if($item->image)
                                                        <img src="{{ asset('products/'.$item->image) }}" width="50" class="mt-2">
                                                    @endif
                                                </div>

                                                <button type="submit" class="btn btn-success w-100">Update Product</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add Product Form -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Add Product</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Category</label>
                            <select name="category_id" id="category" class="form-control">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                       
                        <div class="mb-3">
                            <label>Subcategory</label>
                            <select name="subcategory_id" id="subcategory" class="form-control">
                                <option value="">-- Select Subcategory --</option>
                            </select>
                        </div>

                       
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>

                       
                        <div class="mb-3">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price" class="form-control">
                        </div>

                       
                        <div class="mb-3">
                            <label>Quantity</label>
                            <input type="number" name="qty" class="form-control">
                        </div>

                        
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>

                        
                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Add Product</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
            document.getElementById('category').addEventListener('change', function () {
                let categoryId = this.value;
                let subcategory = document.getElementById('subcategory');

                subcategory.innerHTML = '<option>Loading...</option>';

                if (!categoryId) {
                    subcategory.innerHTML = '<option>-- Select Subcategory --</option>';
                    return;
                }

                fetch('/get-subcategories/' + categoryId)
                    .then(res => res.json())
                    .then(data => {
                        subcategory.innerHTML = '<option>-- Select Subcategory --</option>';
                        data.forEach(item => {
                            subcategory.innerHTML +=
                                `<option value="${item.id}">${item.name}</option>`;
                        });
                    });
            });

            // For Edit Modal - load subcategories when category changes
            @foreach($products as $item)
            document.getElementById('category-edit-{{ $item->id }}').addEventListener('change', function () {
                let categoryId = this.value;
                let subcategory = document.getElementById('subcategory-edit-{{ $item->id }}');

                subcategory.innerHTML = '<option>Loading...</option>';

                if (!categoryId) {
                    subcategory.innerHTML = '<option>-- Select Subcategory --</option>';
                    return;
                }

                fetch('/get-subcategories/' + categoryId)
                    .then(res => res.json())
                    .then(data => {
                        subcategory.innerHTML = '<option>-- Select Subcategory --</option>';
                        data.forEach(item => {
                            subcategory.innerHTML +=
                                `<option value="${item.id}">${item.name}</option>`;
                        });
                    });
            });
            @endforeach
</script>

@endsection
