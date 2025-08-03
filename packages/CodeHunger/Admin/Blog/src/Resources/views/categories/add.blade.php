@extends('admin.layouts.app')
@section('title', 'Categoría de Blog | Añadir')
@section('content')

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Añadir Categoría de Blog</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.blogs.categories.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                    aria-hidden="true"></i>Volver</a>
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
        <form action="{{ route('admin.blogs.categories.store') }}" method="POST">
            @csrf
            <!-- fila -->
            <div class="row">
                <div class="col-lg-12 col-12">
                    <!-- tarjeta -->
                    <div class="card mb-4">
                        <!-- cuerpo de la tarjeta -->
                        <div class="card-body">
                            <div>

                                <div class="mb-3">
                                    <label class="form-label">Nombre de la Categoría</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Ingrese el Nombre de la Categoría" value="{{ old('name') }}"
                                        required>
                                    @error('name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category Name (English)</label>
                                    <input type="text" name="en_name" class="form-control"
                                        placeholder="Enter the Category Name" value="{{ old('en_name') }}" required>
                                    @error('en_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        Añadir Categoría
                    </button>
                </div>

            </div>
        </form>
    </div>
@endsection
