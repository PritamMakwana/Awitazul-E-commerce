@extends('admin.layouts.app')

@section('title', 'Blogs')

@section('content')


    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="padding: 15px;">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Blogs</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.blogs.create') }}"class="btn btn-primary"><i class="fa fa-plus"
                    aria-hidden="true"></i>Añadir Blog</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Blogs</h5>
                </div>
                <div class="card-body">
                    <table id="blogs-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagen Destacada</th>
                                <th>Título</th>
                                <th>Publicado</th>
                                <th>Fecha de Publicación</th>
                                <th>Fecha de Creación</th>
                                <th>Acción</th>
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
            $('#blogs-table').DataTable({
                processing: true,
                serverSide: true,
                destroy: true,
                stateSave: true,
                ajax: "{{ route('admin.blogs.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'featured_image',
                        name: 'featured_image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'is_published',
                        name: 'is_published',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'publish_date',
                        name: 'publish_date'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        $(document).on('click', '.delete-blog', function() {
            const Id = $(this).data('id');
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Una vez eliminado, no podremos recuperar tus datos...",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = '{{ route('admin.blogs.delete', ':id') }}';
                    url = url.replace(':id', Id);

                    $.ajax({
                        type: "GET",
                        url: url,
                        data: {
                            _token: $('meta[name="csrf_token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Eliminado",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "Aceptar"
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(response) {
                            const message = xhr.responseJSON?.message ||
                                "Ocurrió un error inesperado.";
                            Swal.fire({
                                title: "Error",
                                text: message,
                                icon: "error",
                                confirmButtonText: "Aceptar"
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Cancelado",
                        text: "La operación fue cancelada por el usuario.",
                        icon: "info",
                        confirmButtonText: "Aceptar"
                    });
                }
            });
        });
    </script>
@endpush
