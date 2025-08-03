@extends('admin.layouts.app')

@section('title', 'Editar Testimonios')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Editar Testimonios</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.testimonials') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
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

        <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <!-- row -->
            <div class="row">
                <div class="col-lg-12 col-12">
                    <!-- card -->
                    <div class="card mb-4">
                        <!-- card body -->
                        <div class="card-body">
                            <div>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="name" class="form-control" placeholder="Ingrese Nombre"
                                        value="{{ old('name', $testimonial->name) }}">
                                    @error('name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Ciudad</label>
                                    <input type="text" name="city" class="form-control"
                                        placeholder="Ingrese el nombre de la ciudad"
                                        value="{{ old('city', $testimonial->city) }}">
                                    @error('city')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Mensaje</label>
                                    <textarea name="message" class="form-control" id="message" class="d-none"> {{ old('message', $testimonial->message) }}
                                    </textarea>
                                    @error('message')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Message (English)</label>
                                    <textarea name="en_message" class="form-control" id="en_message" class="d-none"> {{ old('en_message', $testimonial->en_message) }}
                                    </textarea>
                                    @error('en_message')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <div class="mb-3">
                                        <label class="form-label">Imagen</label>
                                        <input type="file" class="form-control image" id="image" name="image"
                                            accept="image/*" value="{{ old('image') }}">
                                        <small class="text-muted">Tamaño recomendado: 160px x 160px</small>
                                        @error('image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        @if ($testimonial->image)
                                            <div id="imagePreviewContainer" class="mt-3">
                                                <img src="{{ $testimonial->image }}" alt="Imagen"
                                                    style="max-width: 200px; max-height: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 d-grid">
                    <button type="submit" class="btn btn-primary">Actualizar Testimonio</button>
                </div>

            </div>
        </form>
    </div>

    <!-- Modal for Cropping Image  -->
    <div class="modal" id="modal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crop Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="img-container">
                                <img id="cropperModalImage">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="preview"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="undoCrop">Cancel</button>
                    <button type="button" class="btn btn-primary" id="crop">Crop</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for Cropping Image -->

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.getElementById('image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                const previewContainer = document.getElementById('imagePreviewContainer');
                previewContainer.innerHTML = '';

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const imgElement = document.createElement('img');
                        imgElement.src = event.target.result;
                        imgElement.alt = file.name;
                        imgElement.style.maxWidth = '200px';
                        imgElement.style.maxHeight = '200px';
                        previewContainer.appendChild(imgElement);
                    };
                    reader.readAsDataURL(file);
                }
            });

        });


        // Modal for Cropping Image

        var bs_modal = $('#modal');
        var image = document.getElementById('cropperModalImage');
        var cropper, reader, file;
        $("body").on("change", ".image", function(e) {
            var files = e.target.files;
            var done = function(url) {
                image.src = url;
                bs_modal.modal('show');
            };
            if (files && files.length > 0) {
                file = files[0];
                if (URL) {
                    done(URL.createObjectURL(file));
                } else if (FileReader) {
                    reader = new FileReader();
                    reader.onload = function(e) {
                        done(reader.result);
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
        bs_modal.on('shown.bs.modal', function() {
            cropper = new Cropper(image, {
                aspectRatio: 2 / 2,
                viewMode: 1,
                preview: '.preview',
                autoCropArea: 1,
            });

        }).on('hidden.bs.modal', function() {
            cropper.destroy();
            cropper = null;
        });

        $("#crop").click(function() {
            canvas = cropper.getCroppedCanvas({
                width: 160,
                height: 160,
            });
            canvas.toBlob(function(blob) {
                url = URL.createObjectURL(blob);
                var inputImage = document.getElementById("image");
                let data = blob;
                let file = new File([data], "cropped.jpeg", {
                    type: "image/jpeg",
                    lastModified: new Date().getTime()
                });
                let container = new DataTransfer();
                container.items.add(file);
                inputImage.files = container.files;
                bs_modal.modal('hide');

                let previewContainer = document.getElementById("imagePreviewContainer");
                previewContainer.innerHTML = '';
                let imgElement = document.createElement('img');
                imgElement.src = url;
                imgElement.style.maxWidth = '200px';
                imgElement.style.maxHeight = '200px';
                imgElement.alt = "Cropped Image";
                previewContainer.appendChild(imgElement);
            }, "image/jpeg", 0.7);
        });
        $("#undoCrop").click(function() {
            document.getElementById("image").setAttribute('value', null);
        });
        // End Modal for Cropping Image
    </script>
@endpush
