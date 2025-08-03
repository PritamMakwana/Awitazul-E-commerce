@extends('admin.layouts.app')
@push('styles')
    <style>
        .visible-priority-no {
            width: 90px;
            padding: 5px;
        }
    </style>
@endpush
@section('title', 'Categorías')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Categorías</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="#" data-bs-toggle="modal" data-bs-target="#addCategory" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Agregar Categoría
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Categoría</h5>
                </div>
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                @endif
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <select id="priority-sort" class="form-control">
                                <option value="asc">Prioridad Ascendente</option>
                                <option value="desc">Prioridad Descendente</option>
                            </select>
                        </div>
                    </div>
                    <table id="categories-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Priority</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Crear Modal Categoría -->
    <div class="modal fade" id="addCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Agregar Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form action="{{ route('catalog.admin.category.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Categoría</label>
                            <input type="text" class="form-control" id="category" name="category"
                                placeholder="Ingresar Nombre de Categoría" required>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Category (English)</label>
                            <input type="text" class="form-control" id="en_category" name="en_category"
                                placeholder="Enter Category Name" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Fin Crear Modal Categoría -->

    <!-- Modal Actualizar Categoría -->
    <div class="modal fade" id="updateCategory" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Actualizar Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <form method="POST" id="update-form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" id="edit-id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="update-category" class="form-label">Categoría</label>
                            <input type="text" class="form-control" id="update-category" name="category"
                                placeholder="Ingresar Nombre de Categoría" required>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Category (English)</label>
                            <input type="text" class="form-control" id="update-en_category" name="en_category"
                                placeholder="Enter Category Name" required>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Fin Modal Actualizar Categoría -->

@endsection

@push('scripts')
    <script>
        // table load
        $(document).ready(function() {
            loadCategoriesTable();

            $('#priority-sort').change(function() {
                $('#categories-table').DataTable().destroy();
                loadCategoriesTable();
            });

            function loadCategoriesTable() {
                $('#categories-table').DataTable({
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    stateSave: true,
                    order: [
                        [2, 'asc']
                    ], // Default sorting by visible_priority_no (ascending)
                    ajax: {
                        url: "{{ route('catalog.admin.category') }}",
                        data: function(d) {
                            d.order_by = $('#priority-sort').val(); // Sorting order
                        }
                    },
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'visible_priority_no',
                            name: 'visible_priority_no',
                            orderable: true,
                            searchable: false,
                            render: function(data, type, row) {
                                return `<input type="number" class="form-control form-control-sm priority-input visible-priority-no" data-id="${row.id}" value="${data}">`;
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            }
        });
        // end table load
        $(document).on('click', '.edit-category', function() {
            let id = $(this).data('id');
            let url = '{{ route('catalog.admin.category.edit', ':id') }}';
            url = url.replace(':id', id);
            $.ajax({
                type: "get",
                url: url,
                data: {
                    '_token': $('input[name="csrf-token"]').val()
                },
                success: function(data) {
                    $('#edit-id').val(data.id);
                    $('#update-category').val(data.name);
                    $('#update-en_category').val(data.en_name);

                    let updateUrl = '{{ route('catalog.admin.category.update') }}';
                    // updateUrl = updateUrl.replace(':id', data.id);
                    $('#update-form').attr('action', updateUrl);
                    $('#updateCategory').modal('show');
                },
                error: function(data) {
                    Swal.fire("Algo salió mal", {
                        icon: "warning",
                    });
                },
            });
        });

        $(document).on('click', '.delete-record', function() {
            let id = $(this).data('id');
            let url = '{{ route('catalog.admin.category.delete', ':id') }}';
            url = url.replace(':id', id);

            Swal.fire({
                title: "¿Estás seguro?",
                text: "¡Una vez eliminados, no podrás recuperar estos datos!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        data: {
                            '_token': $('input[name="_token"]').val()
                        },
                        success: function(result) {
                            location.reload();
                            Swal.fire("¡Poof! ¡Los datos han sido eliminados!", {
                                icon: "success",
                            });
                        },
                        error: function(result) {
                            Swal.fire("Algo salió mal", {
                                icon: "warning",
                            });
                        }
                    });
                }
            });
        });

        // priority inputs
        $(document).on('input', '.priority-input', function() {
            var id = $(this).data('id');
            var priority_no = $(this).val();

            $.ajax({
                url: "{{ route('catalog.admin.category.update-priority') }}",
                type: "POST",
                data: {
                    id: id,
                    priority_no: priority_no,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        // alert('Priority updated successfully');
                    } else {
                        alert('Error: ' + response.message);
                    }
                }
            });
        });
        // end priority inputs
    </script>
@endpush
