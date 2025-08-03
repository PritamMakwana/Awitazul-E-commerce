@section('title', 'Comentarios')
@extends('admin.layouts.app')
@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Comentarios</h3>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Comentarios</h5>
                </div>
                <div class="card-body">
                    <table id="comments-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre del Producto</th>
                                <th>Nombre</th>
                                <th>Correo Electrónico</th>
                                <th>Asunto</th>
                                <th>Estado</th>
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
            $('#comments-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.comments.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'product_name',
                        name: 'product.title'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'subject',
                        name: 'subject'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        $(document).on('click', '.delete-comment', function() {
            const commentId = $(this).data('id');

            Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Una vez eliminado, no podremos recuperar tus datos...",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        var url = '{{ route('admin.comments.delete', ':id') }}';
                        url = url.replace(':id', commentId);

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
