@extends('admin.layouts.app')

@section('title', 'Editar Producto')

@section('content')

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


    <form action="{{ route('catalog.admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data"
        id="productForm">
        @csrf
        @method('PUT')
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Editar Producto</h3>
                <hr>
            </div>
            <div class="col-auto ms-auto text-end mt-n1">
                <button type="submit" class="btn btn-primary submit">
                    <i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto
                </button>
                <a href="{{ route('catalog.admin.product') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                        aria-hidden="true"></i>
                    Regresar</a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Título del Producto</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $product->title) }}" placeholder="Ingrese el título del producto"
                                required>
                            @error('title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción Corta del Producto</label>
                            <input type="text" name="short_description" class="form-control"
                                placeholder="Ingrese la descripción corta del producto"
                                value="{{ old('short_description', $product->short_description) }}" required>
                            @error('short_description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="category_id" class="form-select" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $category->id == old('category_id', $product->category_id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción del Producto</label>
                            <div id="product-description">{!! old('description', $product->description) !!}</div>
                            <textarea name="description" id="description" class="d-none"></textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div>
                            <div class="mb-4">
                                <div class="mb-3">
                                    <label class="form-label">Imagen de Miniatura</label>
                                    <input type="file" class="form-control thumbnail" id="thumbnail" name="thumbnail"
                                        accept="image/*">
                                    <small class="text-muted">Tamaño recomendado: 350px x 350px</small>
                                    @error('thumbnail')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    @if ($product->thumbnail)
                                        <div id="thumbnailPreviewContainer" class="mt-3">
                                            <img src="{{ $product->thumbnail }}" alt="Miniatura"
                                                style="max-width: 200px; max-height: 200px;">
                                        </div>
                                    @endif
                                </div>

                            </div>
                            <div>
                                <p>Agregar Imágenes de Galería del Producto</p>
                                <input type="file" name="gallery_images[]" accept="image/*" id="galleryImages"
                                    class="form-control" multiple>
                                <small class="text-muted">Tamaño recomendado para cada imagen: 350px x 350px</small>
                                <div id="imagePreviewContainer" class="mt-3">

                                    @foreach ($product->gallery as $image)
                                        <div class="image-wrapper"
                                            style="position: relative; display: inline-block; margin-right: 10px;">
                                            <img src="{{ $image->image }}" alt="Imagen de Galería"
                                                style="max-width: 100px; margin-bottom: 10px;">

                                            <a href="{{ route('catalog.admin.product.delete.gallery.image', ['product' => $product->id, 'image' => $image->id]) }}"
                                                class="close-btn"
                                                style="position: absolute; top: 5px; right: 5px; background-color: black; color: white; border: none; border-radius: 100%; padding: 5px; cursor: pointer; text-decoration: none;">
                                                X
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="imagePreviewContainerEdit" class="mt-3">
                                </div>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Archivo PDF</label>
                                <input type="file" class="form-control" id="productPdf" name="pdf_file" accept=".pdf">
                                @error('pdf_file')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                @if ($product->pdf_file)
                                    @if ($product->pdf_file)
                                        <div class="mb-3">
                                            <label class="form-label">Archivo PDF</label>
                                            <div>
                                                <p><a href="{{ $product->pdf_file }}" target="_blank">Descargar/Ver
                                                        PDF</a>
                                                </p>
                                                <embed src="{{ $product->pdf_file }}" type="application/pdf" width="100%"
                                                    height="400px">
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>


                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4 col-12">

                <!-- youtube video link -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Replace Video (Upload)</label>
                            <input type="file" name="video" class="form-control input-video" accept="video/*">

                            @php
                                $videoExists = false;
                                if ($product->video) {
                                    $baseUrl = url('/') . '/';
                                    $relativePath = str_replace($baseUrl, '', $product->video);
                                    $videoExists = file_exists(public_path($relativePath));
                                }
                            @endphp
                            @if ($videoExists)
                                <div class="mt-2">
                                    <video controls width="100%">
                                        <source src="{{ asset($product->video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
                <!-- end  youtube video link -->

                <div class="card mb-4">
                    <div class="card-body">

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_featured"
                                name="is_featured" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured</label>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchStock"
                                name="in_stock" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
                            <label class="form-check-label" for="flexSwitchStock">En Stock</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">SKU del Producto</label>
                            <input type="text" name="sku" class="form-control"
                                value="{{ old('sku', $product->sku) }}" placeholder="Ingrese el SKU del producto">
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Information SEO</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Meta Título</label>
                            <input type="text" name="meta_title" class="form-control"
                                placeholder="Ingrese el Meta Título"
                                value="{{ old('meta_title', $product->meta_title) }}" required>
                            @error('meta_title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Descripción</label>
                            <textarea name="meta_description" class="form-control" placeholder="Ingrese la Meta Descripción" required>{{ old('meta_description', $product->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Palabras Clave</label>
                            <input type="text" name="meta_keywords" class="form-control"
                                placeholder="Ingrese las Meta Palabras Clave, separadas por comas"
                                value="{{ old('meta_keywords', $product->meta_keywords) }}" required>
                            @error('meta_keywords')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- English -->
        <h3 class="ms-2 my-1">English</h3>
        <hr>
        <!-- row -->
        <div class="row">
            <div class="col-lg-8 col-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <!--en_title-->
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="en_title" class="form-control" placeholder="Enter Product Title"
                                value="{{ old('en_title', $product->en_title) }}" required>
                            @error('en_title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!--en_short_description-->
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <input type="text" name="en_short_description" class="form-control"
                                placeholder="Enter Short Description"
                                value="{{ old('en_short_description', $product->en_short_description) }}" required>
                            @error('en_short_description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!--en_description-->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <div id="en-product-description">{!! old('en_description', $product->en_description) !!}</div>
                            <textarea name="en_description" id="en_description" class="d-none">{{ old('en_description', $product->en_description) }}</textarea>
                        </div>

                        <!--en_pdf_file-->
                        <div class="mb-3">
                            <label class="form-label">Pdf File</label>
                            <input type="file" class="form-control" id="enProductPdf" name="en_pdf_file"
                                accept=".pdf">
                            <small class="text-muted">Upload a PDF file related to the product.</small>
                            @error('en_pdf_file')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror


                            @if ($product->en_pdf_file)
                                <div class="mb-3">
                                    <label class="form-label">PDF File</label>
                                    <div>
                                        <p><a href="{{ $product->en_pdf_file }}" target="_blank">Download/View
                                                PDF</a>
                                        </p>
                                        <embed src="{{ $product->en_pdf_file }}" type="application/pdf" width="100%"
                                            height="400px">
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!--en_video-->
                        <div class="mb-3">
                            <label class="form-label">Video (Upload)</label>
                            <input type="file" name="en_video" class="form-control input-video-en" accept="video/*">

                            @php
                                $videoExists = false;
                                if ($product->en_video) {
                                    $baseUrl = url('/') . '/';
                                    $relativePath = str_replace($baseUrl, '', $product->en_video);
                                    $videoExists = file_exists(public_path($relativePath));
                                }
                            @endphp
                            @if ($videoExists)
                                <div class="mt-2">
                                    <video controls width="100%">
                                        <source src="{{ asset($product->en_video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Información SEO</h5>
                    </div>
                    <div class="card-body">
                        <!--meta_title-->
                        <div class="mb-3">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="en_meta_title" class="form-control"
                                placeholder="Enter the Meta Title"
                                value="{{ old('en_meta_title', $product->en_meta_title) }}" required>
                            @error('en_meta_title')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!--en_meta_description-->
                        <div class="mb-3">
                            <label class="form-label">Meta Description</label>
                            <textarea name="en_meta_description" class="form-control" placeholder="Enter the Meta Description" required>{{ old('en_meta_description', $product->en_meta_description) }}</textarea>
                            @error('en_meta_description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <!--en_meta_keywords -->
                        <div class="mb-3">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" name="en_meta_keywords" class="form-control"
                                placeholder="Enter Meta Keywords, separated by commas"
                                value="{{ old('en_meta_keywords', $product->en_meta_keywords) }}" required>
                            @error('en_meta_keywords')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <button type="submit" class="btn btn-primary submit-bottom">
            <i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto
        </button>

    </form>

    <!-- Modal for Cropping Image Thumbnail -->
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        id="undoCrop">Cancel</button>
                    <button type="button" class="btn btn-primary" id="crop">Crop</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal for Cropping Image Thumbnail-->

    <!-- Modal for Cropping Gallery Images -->
    <div class="modal" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recortar Imagen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="img-container">
                                <img id="galleryCropperImage">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="preview"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="galleryCrop">Recortar</button>
                </div>
            </div>
        </div>
    </div>
    <!--  END Modal for Cropping Gallery Images -->

@endsection

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        const quillEs = new Quill('#product-description', {
            theme: 'snow',
        });

        const quillEn = new Quill('#en-product-description', {
            theme: 'snow',
        });

        // Sync Quill content on form submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const esHtml = quillEs.root.innerHTML.trim();
            const enHtml = quillEn.root.innerHTML.trim();

            // Set textarea values
            document.getElementById('description').value = esHtml;
            document.getElementById('en_description').value = enHtml;

            // Optional: client-side validation
            if (quillEs.getText().trim().length === 0 || quillEn.getText().trim().length === 0) {
                alert('Please fill out both descriptions.');
                e.preventDefault(); // prevent form submit
            }
        });


        document.addEventListener('DOMContentLoaded', function() {

            document.getElementById('thumbnail').addEventListener('change', function(e) {
                const file = e.target.files[0];
                const previewContainer = document.getElementById('thumbnailPreviewContainer');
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

        // Modal for Cropping Image Thumbnail

        var bs_modal = $('#modal');
        var image = document.getElementById('cropperModalImage');
        var cropper, reader, file;
        $("body").on("change", ".thumbnail", function(e) {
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
                // aspectRatio: 2 / 2,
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
                width: 0,
                height: 0,
            });
            canvas.toBlob(function(blob) {
                url = URL.createObjectURL(blob);
                var inputImage = document.getElementById("thumbnail");
                let data = blob;
                let file = new File([data], "cropped.jpeg", {
                    type: "image/jpeg",
                    lastModified: new Date().getTime()
                });
                let container = new DataTransfer();
                container.items.add(file);
                inputImage.files = container.files;
                bs_modal.modal('hide');

                let previewContainer = document.getElementById("thumbnailPreviewContainer");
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
            document.getElementById("thumbnail").setAttribute('value', null);
        });
        // End Modal for Cropping Image Thumbnail


        //  Modal for Cropping Gallery Images
        let galleryModal = $('#galleryModal');
        let galleryImage = document.getElementById('galleryCropperImage');
        let galleryCropper;
        let selectedFileIndex;
        let galleryFiles = [];

        document.getElementById('galleryImages').addEventListener('change', function(e) {
            const files = e.target.files;
            const previewContainer = document.getElementById('imagePreviewContainerEdit');
            previewContainer.innerHTML = '';

            galleryFiles = [...files];

            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    addImageToPreview(event.target.result, file.name, index);
                };
                reader.readAsDataURL(file);
            });
        });

        function addImageToPreview(imageSrc, imageName, index) {
            let previewContainer = document.getElementById('imagePreviewContainerEdit');
            let imageWrapper = document.createElement('div');
            imageWrapper.style.position = 'relative';
            imageWrapper.style.display = 'inline-block';
            imageWrapper.style.marginRight = '10px';
            imageWrapper.setAttribute('data-index', index);

            let imgElement = document.createElement('img');
            imgElement.src = imageSrc;
            imgElement.alt = imageName;
            imgElement.style.maxWidth = '100px';
            imgElement.style.marginBottom = '10px';

            let editButton = document.createElement('button');
            editButton.classList.add('btn', 'btn-primary', 'btn-sm');
            editButton.innerHTML = `<i class="fas fa-edit fa-fw"></i>`;
            editButton.style.position = 'absolute';
            editButton.style.top = '5px';
            editButton.style.left = '5px';
            editButton.style.cursor = 'pointer';
            editButton.setAttribute('data-index', index);
            editButton.setAttribute('type', 'button');

            editButton.addEventListener('click', function(event) {
                event.preventDefault();
                selectedFileIndex = parseInt(editButton.getAttribute('data-index'));
                let reader = new FileReader();
                reader.onload = function(event) {
                    galleryImage.src = event.target.result;
                    galleryModal.modal('show');
                };
                reader.readAsDataURL(galleryFiles[selectedFileIndex]);
            });

            imageWrapper.appendChild(imgElement);
            imageWrapper.appendChild(editButton);
            previewContainer.appendChild(imageWrapper);
        }

        galleryModal.on('shown.bs.modal', function() {
            galleryCropper = new Cropper(galleryImage, {
                // aspectRatio: 3 / 2,
                viewMode: 1,
                preview: '.preview',
                autoCropArea: 1,
            });
        }).on('hidden.bs.modal', function() {
            galleryCropper.destroy();
            galleryCropper = null;
        });

        $("#galleryCrop").click(function() {
            let canvas = galleryCropper.getCroppedCanvas({
                width: 0,
                height: 0,
            });
            canvas.toBlob(function(blob) {
                let url = URL.createObjectURL(blob);
                let file = new File([blob], "cropped_" + galleryFiles[selectedFileIndex].name, {
                    type: "image/jpeg",
                    lastModified: new Date().getTime()
                });

                galleryFiles[selectedFileIndex] = file;

                let dataTransfer = new DataTransfer();
                galleryFiles.forEach(file => dataTransfer.items.add(file));
                document.getElementById("galleryImages").files = dataTransfer.files;

                updateImagePreview(selectedFileIndex, url);

                galleryModal.modal("hide");
            }, "image/jpeg", 0.7);
        });


        function updateImagePreview(index, imageSrc) {
            let previewContainer = document.getElementById('imagePreviewContainerEdit');
            let imageWrappers = previewContainer.querySelectorAll('div[data-index]');

            imageWrappers.forEach(wrapper => {
                if (parseInt(wrapper.getAttribute('data-index')) === index) {
                    let imgElement = wrapper.querySelector('img');
                    imgElement.src = imageSrc;
                }
            });
        }

        // END Modal for Cropping Gallery Images
    </script>
    <!-- product pdf -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        document.getElementById('productPdf').addEventListener('change', async function(e) {
            const file = this.files[0];
            const submitBtn = document.querySelector('.submit');
            const submitBtnBottom = document.querySelector('.submit-bottom');

            if (file && file.type === 'application/pdf') {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Optimizing PDF...';
                submitBtnBottom.disabled = true;
                submitBtnBottom.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Optimizing PDF...';

                try {
                    // Load PDF.js
                    const loadingTask = pdfjsLib.getDocument(URL.createObjectURL(file));
                    const pdf = await loadingTask.promise;
                    const scale = 0.8; // Reduce resolution by 20%

                    // Create a new PDF with jsPDF
                    const {
                        jsPDF
                    } = window.jspdf;
                    const doc = new jsPDF();

                    // Process each page
                    for (let i = 1; i <= pdf.numPages; i++) {
                        const page = await pdf.getPage(i);
                        const viewport = page.getViewport({
                            scale
                        });

                        // Create canvas
                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        // Render PDF page to canvas
                        await page.render({
                            canvasContext: context,
                            viewport: viewport
                        }).promise;

                        // Add page to jsPDF
                        if (i > 1) doc.addPage();
                        doc.addImage(canvas, 'JPEG', 0, 0,
                            doc.internal.pageSize.getWidth(),
                            doc.internal.pageSize.getHeight());
                    }

                    // Create optimized PDF blob
                    const optimizedPdfBytes = doc.output('arraybuffer');
                    const optimizedBlob = new Blob([optimizedPdfBytes], {
                        type: 'application/pdf'
                    });

                    // Create a new File object with the original name
                    const optimizedFile = new File([optimizedBlob], file.name, {
                        type: 'application/pdf'
                    });

                    // Create a new DataTransfer to replace the file input
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(optimizedFile);
                    this.files = dataTransfer.files;

                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    submitBtnBottom.disabled = false;
                    submitBtnBottom.innerHTML =
                        '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';

                    // alert('PDF optimized successfully!');

                } catch (error) {
                    console.error('Error processing PDF:', error);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    submitBtnBottom.disabled = false;
                    submitBtnBottom.innerHTML =
                        '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    alert('Error optimizing PDF - using original file');
                }
            }
        });

        document.getElementById('enProductPdf').addEventListener('change', async function(e) {
            const file = this.files[0];
            const submitBtn = document.querySelector('.submit');
            const submitBtnBottom = document.querySelector('.submit-bottom');

            if (file && file.type === 'application/pdf') {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Optimizing PDF...';
                submitBtnBottom.disabled = true;
                submitBtnBottom.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Optimizing PDF...';

                try {
                    // Load PDF.js
                    const loadingTask = pdfjsLib.getDocument(URL.createObjectURL(file));
                    const pdf = await loadingTask.promise;
                    const scale = 0.8; // Reduce resolution by 20%

                    // Create a new PDF with jsPDF
                    const {
                        jsPDF
                    } = window.jspdf;
                    const doc = new jsPDF();

                    // Process each page
                    for (let i = 1; i <= pdf.numPages; i++) {
                        const page = await pdf.getPage(i);
                        const viewport = page.getViewport({
                            scale
                        });

                        // Create canvas
                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        // Render PDF page to canvas
                        await page.render({
                            canvasContext: context,
                            viewport: viewport
                        }).promise;

                        // Add page to jsPDF
                        if (i > 1) doc.addPage();
                        doc.addImage(canvas, 'JPEG', 0, 0,
                            doc.internal.pageSize.getWidth(),
                            doc.internal.pageSize.getHeight());
                    }

                    // Create optimized PDF blob
                    const optimizedPdfBytes = doc.output('arraybuffer');
                    const optimizedBlob = new Blob([optimizedPdfBytes], {
                        type: 'application/pdf'
                    });

                    // Create a new File object with the original name
                    const optimizedFile = new File([optimizedBlob], file.name, {
                        type: 'application/pdf'
                    });

                    // Create a new DataTransfer to replace the file input
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(optimizedFile);
                    this.files = dataTransfer.files;

                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    submitBtnBottom.disabled = false;
                    submitBtnBottom.innerHTML =
                        '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    // alert('PDF optimized successfully!');

                } catch (error) {
                    console.error('Error processing PDF:', error);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    submitBtnBottom.disabled = false;
                    submitBtnBottom.innerHTML =
                        '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    alert('Error optimizing PDF - using original file');
                }
            }
        });
        // end product pdf




        // video upload
        document.querySelectorAll('.input-video, .input-video-en').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                const submitBtn = document.querySelector('.submit');
                const submitBtnBottom = document.querySelector('.submit-bottom');

                if (file && file.type.startsWith('video/')) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Procesando Video...';

                    submitBtnBottom.disabled = true;
                    submitBtnBottom.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Procesando Video...';

                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML =
                            '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';

                        submitBtnBottom.disabled = false;
                        submitBtnBottom.innerHTML =
                            '<i class="fa fa-edit" aria-hidden="true"></i> Actualizar Producto';
                    }, 10000);
                }
            });
        });
        // end video upload
    </script>
@endpush
