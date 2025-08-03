@extends('admin.layouts.app')

@section('title', 'Vista de Comentarios')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Vista de Comentarios</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.comments.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                    aria-hidden="true"></i> Volver</a>
        </div>
    </div>
    <div>
        <form action="{{ route('admin.comments.update', $comment->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre del Producto</label>
                                        <input type="text" name="product" class="form-control"
                                            value="{{ $comment->product->title ?? '' }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ $comment->name }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Correo Electrónico</label>
                                        <input type="text" name="email" class="form-control"
                                            value="{{ $comment->email }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Asunto</label>
                                        <input type="text" name="subject" class="form-control"
                                            value="{{ ucfirst($comment->subject) }}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Estado Actual</label>
                                        <input type="text" name="current_status" class="form-control"
                                            value="{{ ucfirst($comment->status) }}" disabled>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Mensaje</label>
                                    <textarea name="message" class="form-control" class="d-none" disabled> {{ $comment->message }}
                                    </textarea>
                                </div>

                                <!-- Botones de Cambio de Estado -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Cambiar Estado</label>
                                        <div>

                                            <button type="submit" name="status" value="approved"
                                                class="btn btn-success {{ $comment->status == 'approved' ? 'active' : '' }}">
                                                <i class="fas fa-check-circle"></i> Aprobado
                                            </button>


                                            <button type="submit" name="status" value="pending"
                                                class="btn btn-warning {{ $comment->status == 'pending' ? 'active' : '' }}">
                                                <i class="fas fa-hourglass-half"></i> Pendiente
                                            </button>



                                            <button type="submit" name="status" value="rejected"
                                                class="btn btn-danger {{ $comment->status == 'rejected' ? 'active text-dark' : '' }}">
                                                <i class="fas fa-times-circle"></i> Rechazado
                                            </button>

                                            @if ($comment->status === 'approved')
                                                @php
                                                    $isAlreadyTestimonial = CodeHunger\Admin\Testimonials\Models\Testimonial::where(
                                                        'name',
                                                        $comment->name,
                                                    )
                                                        ->where('message', $comment->message)
                                                        ->exists();
                                                @endphp

                                                @if (!$isAlreadyTestimonial)
                                                    @if ($comment->status == 'approved')
                                                        <button type="button" id="convertToTestimonial"
                                                            class="btn btn-info {{ $comment->status != 'approved' ? 'disabled' : '' }}"
                                                            {{ $comment->status != 'approved' ? 'disabled' : '' }}>
                                                            <i class="fas fa-share-square"></i> Convertir a Testimonio
                                                        </button>
                                                    @endif
                                                @else
                                                    <span class="btn btn-success disabled"><i class="fas fa-check-circle"></i>
                                                        Testimonio agregado</span>
                                                @endif
                                            @endif

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection


@push('scripts')
    <script>
        // convert To Testimonial
        $(document).ready(function() {
            $('#convertToTestimonial').click(function() {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¿Quieres convertir este comentario en un testimonio?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, convertir',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('admin.comments.convert-to-testimonial', $comment->id) }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                comment_id: '{{ $comment->id }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Convertido',
                                    text: response.message,
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.message ||
                                        'Ocurrió un error inesperado'
                                });
                            }
                        });
                    }
                });
            });
        });
        // end convert To Testimonial
    </script>
@endpush
