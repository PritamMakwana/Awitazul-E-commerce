@extends('admin.layouts.app')

@section('title', 'Categoría de Blog | Editar')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Editar Categoría de Blog</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.blogs.categories.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                    aria-hidden="true"></i> Volver</a>
        </div>
    </div>

    <div>
        <div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <form action="{{ route('admin.blogs.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="card mb-4">
                        <div class="card-body">

                            <!-- Category Name -->
                            <div class="mb-3">
                                <label class="form-label">Nombre de la Categoría</label>
                                <input type="text" id="name" name="name" class="form-control"
                                    placeholder="Ingrese el Nombre de la Categoría"
                                    value="{{ old('name', $category->name) }}" required />
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category Name -->
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" id="en_name" name="en_name" class="form-control"
                                    placeholder="Enter the Category Name" value="{{ old('en_name', $category->en_name) }}"
                                    required />
                                @error('en_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-lg-4 d-grid">
                    <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                </div>

            </div>
        </form>
    </div>
@endsection
