@section('title', 'Testimonios')
@extends('admin.layouts.app')
@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Testimonios</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary"><i class="fa fa-plus"
                    aria-hidden="true"></i>Agregar Testimonio</a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Lista de Testimonios</h5>
                </div>
                <div class="card-body">
                    <table id="testimonials-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Ciudad</th>
                                <th>Mensaje</th>
                                <th>Acciones</th>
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
            $('#testimonials-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.testimonials') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'image',
                        name: 'image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'city',
                        name: 'city'
                    },
                    {
                        data: 'message',
                        name: 'message'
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

        $(document).on('click', '.delete-testimonial', function() {
            const testimonialId = $(this).data('id');

            Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Una vez eliminado, no podremos recuperar tus datos...",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        var url = '{{ route('admin.testimonials.delete', ':id') }}';
                        url = url.replace(':id', testimonialId);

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
