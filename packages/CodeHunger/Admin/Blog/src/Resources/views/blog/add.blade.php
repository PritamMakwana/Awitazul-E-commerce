@extends('admin.layouts.app')
@section('title', 'Blog | Añadir')

@section('content')
    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Añadir Nuevo Blog</h3>
                <hr>
            </div>

            <div class="col-auto ms-auto text-end mt-n1">

                <!-- Botón de Enviar -->
                <button type="submit" class="btn btn-primary">Añadir Blog</button>

                <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                        aria-hidden="true"></i>
                    Volver</a>
            </div>
        </div>


        <div class="row">
            <div class="col-md-12">
                <div class="row">

                    <div class="col-md-8">
                        <!-- Detalles del Blog -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Detalles del Blog</h5>
                            </div>
                            <div class="card-body">
                                <!-- Título del Blog -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">Título del Blog</label>
                                    <input type="text" id="title" name="title" class="form-control"
                                        value="{{ old('title') }}" placeholder="Ingrese el título del blog" required>
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Contenido -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">Contenido</label>
                                    <div id="quill-editor" style="height: 500px;"></div>
                                    <textarea id="content" name="content" style="display: none;">{{ old('content') }}</textarea>
                                    @error('content')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Imagen Destacada -->
                                <div class="mb-3">
                                    <label for="featured_image" class="form-label">Imagen Destacada</label>
                                    <input type="file" id="featured_image" name="featured_image" class="form-control"
                                        accept="image/png, image/jpeg" required>
                                    <small class="text-muted">Tamaño recomendado: 350px x 350px</small>
                                    @error('featured_image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Configuraciones Adicionales -->
                        <div class="col-md-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Configuraciones Adicionales</h5>
                                </div>
                                <div class="card-body row">
                                    <!-- Selección de Categoría -->
                                    <div class="col-md-12 mb-3">
                                        <label for="category_id" class="form-label">Categorías</label>
                                        <select id="category_id" name="category_id[]" class="form-select" multiple required>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ is_array(old('category_id')) && in_array($category->id, old('category_id')) ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Publicado -->
                                    <div class="col-md-12 mb-3">
                                        <label for="is_published" class="form-label">Publicado</label>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" id="is_published" name="is_published"
                                                class="form-check-input" value="true"
                                                {{ old('is_published', 'false') === 'true' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_published">Sí</label>
                                        </div>
                                        @error('is_published')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Fecha de Publicación -->
                                    <div class="col-md-12 mb-3">
                                        <label for="publish_date" class="form-label">Fecha de Publicación</label>
                                        <input type="date" id="publish_date" name="publish_date" class="form-control"
                                            value="{{ old('publish_date') }}" required>
                                        @error('publish_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Detalles de SEO -->
                        <div class="col-md-12">

                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Detalles de SEO</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Título de SEO -->
                                    <div class="mb-3">
                                        <label for="seo_title" class="form-label">Título de SEO</label>
                                        <input type="text" id="seo_title" name="seo_title" class="form-control"
                                            value="{{ old('seo_title') }}" required>
                                        @error('seo_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Descripción de SEO -->
                                    <div class="mb-3">
                                        <label for="seo_description" class="form-label">Descripción de SEO</label>
                                        <textarea id="seo_description" name="seo_description" class="form-control" required>{{ old('seo_description') }}</textarea>
                                        @error('seo_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Palabras Clave de SEO -->
                                    <div class="mb-3">
                                        <label for="seo_keywords" class="form-label">Palabras Clave de SEO</label>
                                        <textarea id="seo_keywords" name="seo_keywords" class="form-control" required>{{ old('seo_keywords') }}</textarea>
                                        @error('seo_keywords')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- English -->
        <h3 class="ms-2 my-1">English</h3>
        <hr>

        <div class="row">
            <div class="col-md-12">
                <div class="row">

                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Blog Details</h5>
                            </div>
                            <div class="card-body">

                                <!-- Blog Title -->
                                <div class="mb-3">
                                    <label for="en_title" class="form-label">Blog Title</label>
                                    <input type="text" id="en_title" name="en_title" class="form-control"
                                        value="{{ old('en_title') }}" placeholder="Enter the blog title" required>
                                    @error('en_title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Content -->
                                <div class="mb-3">
                                    <label for="en_content" class="form-label">Content</label>
                                    <div id="en-quill-editor" style="height: 500px;"></div>
                                    <textarea id="en_content" name="en_content" style="display: none;">{{ old('en_content') }}</textarea>
                                    @error('en_content')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">SEO Details</h5>
                            </div>
                            <div class="card-body">
                                <!-- SEO Title -->
                                <div class="mb-3">
                                    <label for="en_seo_title" class="form-label">SEO Title</label>
                                    <input type="text" id="en_seo_title" name="en_seo_title" class="form-control"
                                        value="{{ old('en_seo_title') }}" required>
                                    @error('en_seo_title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- SEO Description -->
                                <div class="mb-3">
                                    <label for="en_seo_description" class="form-label">SEO Description</label>
                                    <textarea id="en_seo_description" name="en_seo_description" class="form-control" required>{{ old('en_seo_description') }}</textarea>
                                    @error('en_seo_description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- SEO Keywords -->
                                <div class="mb-3">
                                    <label for="en_seo_keywords" class="form-label">SEO Keywords</label>
                                    <textarea id="en_seo_keywords" name="en_seo_keywords" class="form-control" required>{{ old('en_seo_keywords') }}</textarea>
                                    @error('en_seo_keywords')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>


    </form>

@endsection

@push('styles')
    <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/katex@0.10.0/dist/katex.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/katex@0.10.0/dist/katex.min.js"></script>
    <script>
        const toolbarOptions = [
            // Inline
            ['bold', 'italic', 'underline', 'strike', 'code'], // Bold, Italic, Underline, Strikethrough, Inline code
            [{
                'color': []
            }, {
                'background': []
            }], // Text Color, Background Color
            [{
                'script': 'sub'
            }, {
                'script': 'super'
            }], // Subscript/Superscript
            ['link'], // Link
            [{
                'font': []
            }], // Font family
            [{
                'size': ['small', false, 'large', 'huge']
            }], // Font size

            // Block
            [{
                'header': [1, 2, 3, 4, 5, 6, false]
            }], // Header levels
            ['blockquote', 'code-block'], // Blockquote, Code Block
            [{
                'list': 'ordered'
            }, {
                'list': 'bullet'
            }], // Ordered and Bullet list
            [{
                'indent': '-1'
            }, {
                'indent': '+1'
            }], // Indent
            [{
                'align': []
            }], // Text Alignment
            [{
                'direction': 'rtl'
            }], // Text Direction (Right-to-Left)

            // Embeds
            ['formula', 'image', 'video'], // Formula (math), Image, Video

            // Clean
            ['clean'] // Remove formatting
        ];
        //Editor Quill
        document.addEventListener('DOMContentLoaded', function() {
            const editors = [{
                    id: 'quill-editor',
                    inputId: 'content'
                },
                {
                    id: 'en-quill-editor',
                    inputId: 'en_content'
                }
            ];

            const quillInstances = {};

            editors.forEach(editor => {
                const quill = new Quill(`#${editor.id}`, {
                    theme: 'snow',
                    modules: {
                        toolbar: toolbarOptions,
                    }
                });

                // image copy paste
                quill.root.addEventListener('paste', function(e) {
                    const clipboard = e.clipboardData || window.clipboardData;
                    if (clipboard && clipboard.items) {
                        for (let i = 0; i < clipboard.items.length; i++) {
                            const item = clipboard.items[i];
                            if (item.type.indexOf('image') !== -1) {
                                const file = item.getAsFile();
                                if (file) {
                                    e.preventDefault(); // Prevent default paste

                                    const formData = new FormData();
                                    formData.append('image', file);
                                    formData.append('_token', '{{ csrf_token() }}');

                                    fetch("{{ route('admin.blogs.image.upload') }}", {
                                            method: 'POST',
                                            body: formData
                                        })
                                        .then(response => response.json())
                                        .then(result => {
                                            if (result.url) {
                                                const range = quill.getSelection();
                                                quill.insertEmbed(range.index, 'image', result
                                                    .url);
                                            } else {
                                                alert('La carga de la imagen falló.');
                                            }
                                        })
                                        .catch(() => {
                                            alert('La carga de la imagen falló.');
                                        });
                                }
                            }
                        }
                    }
                });
                // end image copy paste

                // Load old content (if any)
                const contentInput = document.getElementById(editor.inputId);
                quill.root.innerHTML = contentInput.value;

                // Store instance
                quillInstances[editor.id] = quill;

                // Image upload handler
                quill.getModule('toolbar').addHandler('image', function() {
                    const input = document.createElement('input');
                    input.setAttribute('type', 'file');
                    input.setAttribute('accept', 'image/jpeg, image/png');

                    input.onchange = function() {
                        const file = input.files[0];
                        if (file) {
                            const formData = new FormData();
                            formData.append('image', file);
                            formData.append('_token', '{{ csrf_token() }}');

                            fetch("{{ route('admin.blogs.image.upload') }}", {
                                    method: 'POST',
                                    body: formData
                                })
                                .then(response => response.json())
                                .then(result => {
                                    if (result.url) {
                                        const range = quill.getSelection();
                                        quill.insertEmbed(range.index, 'image', result.url);
                                    } else {
                                        alert('La carga de la imagen falló.');
                                    }
                                })
                                .catch(() => {
                                    alert('La carga de la imagen falló.');
                                });
                        }
                    };

                    input.click();
                });
            });

            // Sync all editors with their hidden textarea on form submit
            document.querySelector('form').onsubmit = function() {
                editors.forEach(editor => {
                    const quill = quillInstances[editor.id];
                    document.getElementById(editor.inputId).value = quill.root.innerHTML;
                });
            };
        });
        //Fin del editor Quill
    </script>
@endpush
