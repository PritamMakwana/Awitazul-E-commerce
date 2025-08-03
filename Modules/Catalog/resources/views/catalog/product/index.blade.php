@section('title', 'Productos')
@extends('admin.layouts.app')
@push('styles')
    <style>
        .visible-priority-no {
            width: 90px;
            padding: 5px;
        }
    </style>
@endpush
@section('content')

    <!-- Modal Importar Productos -->
    <div class="modal fade" id="importProductModal" tabindex="-1" role="dialog" aria-labelledby="importProductModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="importProductForm" action="{{ route('catalog.admin.product.import') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importProductModalLabel">Importar Productos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="file">Seleccionar archivo (CSV, Excel)</label>
                            <input type="file" class="form-control" id="file" name="file">
                            <span id="fileError" class="text-danger"></span>
                        </div>
                        <div class="form-group">
                            <p>Descarga un archivo de demostración para ver el formato esperado:</p>
                            <a href="{{ route('catalog.admin.product.demo.download') }}" class="btn btn-info">
                                <i class="fas fa-download"></i> Descargar archivo de demostración
                            </a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-upload me-2"
                                aria-hidden="true"></i>Importar Productos</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Productos</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('catalog.admin.product.create') }}" class="btn btn-primary"><i class="fa fa-plus"
                    aria-hidden="true"></i> Agregar Producto</a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importProductModal">
                <i class="fa fa-upload me-2" aria-hidden="true"></i>Importar Productos
            </button>
        </div>
    </div>

    <!-- Category Filter Dropdown -->
    <div class="row mb-3">
        <div class="col-md-4">
            <select id="category-filter" class="form-control">
                <option value="">-- Todas las Categorías --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ strtoupper(substr($category->name, 0, 1)) . substr($category->name, 1) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select id="priority-sort" class="form-control">
                <option value="asc">Prioridad Ascendente</option>
                <option value="desc">Prioridad Descendente</option>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Lista de Productos</h5>
                </div>
                <div class="card-body">
                    <table id="products-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Imagen</th>
                                <th>Featured</th>
                                <th>Priority</th>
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
        // eliminar producto
        $(document).on('click', '.delete-product', function() {
            const productId = $(this).data('id');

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
                    var url = '{{ route('catalog.admin.product.destroy', ':id') }}';
                    url = url.replace(':id', productId);

                    $.ajax({
                        type: "DELETE",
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
        // fin eliminar producto


        // Importar Producto
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("importProductForm");

            form.addEventListener("submit", function(e) {
                e.preventDefault();

                const formData = new FormData(form);
                const submitButton = form.querySelector("button[type='submit']");
                submitButton.disabled = true;

                const errorSpan = document.getElementById("fileError");
                errorSpan.textContent = "";

                fetch(form.action, {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-Requested-With": "XMLHttpRequest",
                        },
                    })
                    .then(async (response) => {
                        submitButton.disabled = false;

                        if (response.status === 422) {
                            const errorData = await response.json();
                            if (errorData.errors && errorData.errors.file) {
                                errorSpan.textContent = errorData.errors.file[0];
                            }
                            Swal.fire("Error de validación", errorData.errors.file[0], "error");
                        } else if (response.ok) {
                            const data = await response.json();
                            if (data.success) {
                                Swal.fire("Éxito", data.message, "success").then(() => {
                                    $('#importProductModal').modal('hide');
                                    location.reload();
                                });
                            } else {
                                Swal.fire("Error", data.message, "error");
                            }
                        } else {
                            Swal.fire("Error inesperado", "Ocurrió un error inesperado.", "error");
                        }
                    })
                    .catch((error) => {
                        submitButton.disabled = false;
                        Swal.fire("Falló la solicitud", "No se pudo procesar la solicitud.", "error");
                        console.error(error);
                    });
            });
        });
        // Fin Importar Producto

        // table load
        $(document).ready(function() {
            loadProductsTable();

            // Filter products based on selected category
            $('#category-filter').change(function() {
                $('#products-table').DataTable().destroy(); // Destroy existing table
                loadProductsTable(); // Reload table with updated filter
            });

            $('#priority-sort').change(function() {
                $('#products-table').DataTable().destroy();
                loadProductsTable();
            });

            function loadProductsTable() {
                var categorySelected = $('#category-filter').val(); // Get selected category

                $('#products-table').DataTable({
                    processing: true,
                    serverSide: true,
                    destroy: true,
                    stateSave: true,
                    order: [
                        [4, 'asc']
                    ], // Default sorting by visible_priority_no (ascending)
                    pageLength: categorySelected ? 1000 : 10, // Show more products when filtering
                    ajax: {
                        url: "{{ route('catalog.admin.product') }}",
                        data: function(d) {
                            d.category_id = $('#category-filter').val(); // Send selected category
                            d.order_by = $('#priority-sort').val(); // Fetch sorting order
                        }
                    },
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'thumbnail',
                            name: 'thumbnail',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'is_featured',
                            name: 'is_featured',
                            orderable: true,
                            searchable: false,
                            render: function(data, type, row) {
                                return `
                        <div class="form-check form-switch">
                            <input class="form-check-input toggle-featured" type="checkbox" role="switch"
                                data-id="${row.id}" ${data == '1' ? 'checked' : ''}>
                        </div>`;
                            }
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
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    lengthMenu: [
                        [10, 25, 50, 1000],
                        [10, 25, 50, "All"]
                    ],
                });
            }
        });
        // end table load

        // Visible Priority No
        $(document).on('input', '.priority-input', function() {
            var productId = $(this).data('id'); // Get product ID
            var priorityValue = $(this).val(); // Get new priority value

            $.ajax({
                url: "{{ route('catalog.admin.product.updatePriority') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: productId,
                    visible_priority_no: priorityValue
                },
                success: function(response) {
                    // if (response.success) {
                    //     toastr.success("Priority updated successfully!");
                    // } else {
                    //     toastr.error("Failed to update priority.");
                    // }
                },
                error: function() {
                    // toastr.error("Something went wrong.");
                }
            });
        });
        //end Visible Priority No

        // toggle product featured status
        $(document).on('change', '.toggle-featured', function() {
            var productId = $(this).data('id');
            var isFeatured = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('catalog.admin.product.toggleFeatured') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: productId,
                    is_featured: isFeatured
                },
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(xhr) {
                    toastr.error("Error updating featured status.");
                }
            });
        });
        // end toggle product featured status
    </script>
@endpush
