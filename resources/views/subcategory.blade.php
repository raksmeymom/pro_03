@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">

        <!-- LEFT: Subcategory List -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <strong>Subcategories</strong>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subcategories as $sub)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $sub->name }}</td>
                                    <td>{{ $sub->category->name ?? '-' }}</td>
                                    <td>
                                        <!-- Edit -->
                                        <button class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editSubcategory-{{ $sub->id }}">
                                            Edit
                                        </button>

                                        <!-- Delete -->
                                        <a href="{{ route('subcategory.delete', $sub->id) }}"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Are you sure?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade"
                                     id="editSubcategory-{{ $sub->id }}"
                                     tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Subcategory</h5>
                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <form action="{{ route('subcategory.update', $sub->id) }}"
                                                  method="POST">
                                                @csrf

                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label class="form-label">Category</label>
                                                        <select name="category_id"
                                                                class="form-control"
                                                                required>
                                                            @foreach($categories as $cat)
                                                                <option value="{{ $cat->id }}"
                                                                    {{ $cat->id == $sub->category_id ? 'selected' : '' }}>
                                                                    {{ $cat->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Subcategory Name</label>
                                                        <input type="text"
                                                               name="name"
                                                               class="form-control"
                                                               value="{{ $sub->name }}"
                                                               required>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-success w-100">
                                                        Update
                                                    </button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>
                                <!-- End Modal -->

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No subcategories found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT: Add Subcategory -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <strong>Add Subcategory</strong>
                </div>

                <div class="card-body">
                    <form action="{{ route('subcategory.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value=""></option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subcategory Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Enter subcategory name"
                                   required>
                        </div>

                        <button class="btn btn-primary w-100">
                            Save
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
