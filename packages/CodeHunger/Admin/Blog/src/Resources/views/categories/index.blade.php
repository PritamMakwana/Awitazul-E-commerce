@extends('admin.layouts.app')

@section('title', 'Categorías de Blog')

@section('content')

    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="padding: 15px;">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Categorías de Blog</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.blogs.categories.create') }}" class="btn btn-primary"><i class="fa fa-plus"
                    aria-hidden="true"></i>Añadir Categoría</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Categorías de Blog</h5>
                </div>
                <div class="card-body">
                    <table id="categories-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Fecha de Creación</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#categories-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.blogs.categories.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'edit',
                        name: 'edit',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'delete',
                        name: 'delete',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
        $(document).on('click', '.delete-category', function() {
            const Id = $(this).data('id');

            Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Una vez eliminado, no podremos recuperar tus datos...",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        var url = '{{ route('admin.blogs.categories.delete', ':id') }}';
                        url = url.replace(':id', Id);

                        $.ajax({
                            type: "GET",
                            url: url,
                            data: {
                                _token: $('meta[name="csrf_token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire(response.message, {
                                    icon: "success",
                                });
                                location.reload();
                            },
                            error: function(response) {
                                Swal.fire(response.responseJSON.message, {
                                    icon: "error",
                                });
                            }
                        });
                    } else {
                        Swal.fire("Operación Cancelada");
                    }
                });
        });
    </script>
@endpush
