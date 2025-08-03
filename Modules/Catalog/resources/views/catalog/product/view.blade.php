@extends('admin.layouts.app')

@section('title', 'Ver Producto')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Ver Producto</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('catalog.admin.product') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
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

        <div class="row">
            <div class="col-lg-8 col-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Título del Producto</label>
                            <input type="text" name="title" class="form-control" value="{{ $product->title }}"
                                readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción Corta del Producto</label>
                            <input type="text" name="short_description" class="form-control"
                                value="{{ $product->short_description }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="category_id" class="form-select" disabled>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $category->id == old('category_id', $product->category_id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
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
                                    <label class="form-label">Imagen en miniatura</label>
                                    @if ($product->thumbnail)
                                        <div id="thumbnailPreviewContainer" class="mt-3">
                                            <img src="{{ $product->thumbnail }}" alt="Thumbnail"
                                                style="max-width: 200px; max-height: 200px;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <p>Agregar Imágenes a la Galería del Producto</p>
                                <div id="imagePreviewContainer" class="mt-3">
                                    @foreach ($product->gallery as $image)
                                        <div class="image-wrapper"
                                            style="position: relative; display: inline-block; margin-right: 10px;">
                                            <img src="{{ $image->image }}" alt="Imagen de la Galería"
                                                style="max-width: 100px; margin-bottom: 10px;">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @if ($product->pdf_file)
                                <div class="mb-3">
                                    <label class="form-label">Archivo PDF</label>
                                    <div>
                                        <p><a href="{{ $product->pdf_file }}" target="_blank">Descargar/Ver PDF</a>
                                        </p>
                                        <embed src="{{ $product->pdf_file }}" type="application/pdf" width="100%"
                                            height="400px">
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4 col-12">

                {{-- youtube video link --}}
                <!-- card -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Uploaded Video</label>
                            @if ($product->video)
                                <video controls width="100%">
                                    <source src="{{ asset($product->video) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <p>No video uploaded.</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- end  youtube video link --}}

                <div class="card mb-4">
                    <div class="card-body">

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_featured"
                                name="is_featured" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                disabled>
                            <label class="form-check-label" for="is_featured">Featured</label>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchStock"
                                name="in_stock" {{ $product->in_stock ? 'checked' : '' }} disabled>
                            <label class="form-check-label" for="flexSwitchStock">En Stock</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">SKU del Producto</label>
                            <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" disabled>
                        </div>

                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Información SEO</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Meta Título</label>
                            <input type="text" name="meta_title" class="form-control"
                                value="{{ $product->meta_title }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Descripción</label>
                            <textarea name="meta_description" disabled class="form-control">{{ $product->meta_description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meta Palabras Clave</label>
                            <input type="text" name="meta_keywords" class="form-control"
                                value="{{ $product->meta_keywords }}" disabled>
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

                        <!--en_video-->
                        <div class="mb-3">
                            <label class="form-label">Uploaded Video</label>
                            @if ($product->en_video)
                                <video controls width="100%">
                                    <source src="{{ asset($product->en_video) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <p>No video uploaded.</p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Information SEO</h5>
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

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script>
        var quill = new Quill('#product-description', {
            theme: 'snow',
        });

        quill.enable(false);

        document.querySelector('#description').value = quill.root.innerHTML;

        var quill = new Quill('#en-product-description', {
            theme: 'snow',
        });

        quill.enable(false);

        document.querySelector('#en_description').value = quill.root.innerHTML;
    </script>
@endpush
