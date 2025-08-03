@extends('admin.layouts.app')

@section('title', 'Blog | Editar')

@section('content')
    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Editar Blog</h3>
                <hr>
            </div>
            <div class="col-auto ms-auto text-end mt-n1">
                <button type="submit" class="btn btn-primary">Actualizar Blog</button>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                        aria-hidden="true"></i>
                    Volver</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">

                <div class="row">
                    <!-- Blog Details -->
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Título del Blog</label>
                                    <input type="text" id="title" name="title" class="form-control"
                                        value="{{ old('title', $blog->title) }}" required>
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label">Contenido</label>
                                    <div id="quill-editor" style="height: 500px;"></div>
                                    <textarea id="content" name="content" style="display: none;">{{ old('content', $blog->content) }}</textarea>
                                    @error('content')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="featured_image" class="form-label">Imagen Destacada</label>
                                    <input type="file" id="featured_image" name="featured_image" class="form-control"
                                        accept="image/png, image/jpeg">
                                    <small class="text-muted">Tamaño recomendado: 350px x 350px</small><br>
                                    <img src="{{ $blog->featured_image }}" alt="Imagen Actual" width="100"
                                        style="margin-top: 10px;">
                                    @error('featured_image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Additional Settings -->
                        <div class="col-md-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Configuraciones Adicionales</h5>
                                </div>
                                <div class="card-body">

                                    <!-- Category Selection -->
                                    <div class="col-md-12 mb-3">
                                        <label for="category_id" class="form-label">Categorías</label>
                                        <select id="category_id" name="category_id[]" class="form-select" multiple required>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ in_array($category->id, $blog->categories->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="is_published" class="form-label">Publicado</label>
                                        <div class="form-check form-switch">
                                            <input type="checkbox" id="is_published" name="is_published"
                                                class="form-check-input" value="true"
                                                {{ old('is_published', $blog->is_published) === 'true' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_published">Sí</label>
                                        </div>
                                        @error('is_published')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="publish_date" class="form-label">Fecha de Publicación</label>
                                        <input type="date" id="publish_date" name="publish_date" class="form-control"
                                            value="{{ old('publish_date', $blog->publish_date) }}" required>
                                        @error('publish_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Details -->
                        <div class="col-md-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Detalles de SEO</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="seo_title" class="form-label">Título SEO</label>
                                        <input type="text" id="seo_title" name="seo_title" class="form-control"
                                            value="{{ old('seo_title', $blog->seo->title ?? '') }}" required>
                                        @error('seo_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="seo_description" class="form-label">Descripción SEO</label>
                                        <textarea id="seo_description" name="seo_description" class="form-control" required>{{ old('seo_description', $blog->seo->description ?? '') }}</textarea>
                                        @error('seo_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="seo_keywords" class="form-label">Palabras Clave SEO</label>
                                        <textarea id="seo_keywords" name="seo_keywords" class="form-control" required>{{ old('seo_keywords', $blog->seo->keywords ?? '') }}</textarea>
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
                                        value="{{ old('en_title', $blog->en_title) }}" placeholder="Enter the blog title"
                                        required>
                                    @error('en_title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Content -->
                                <div class="mb-3">
                                    <label for="en_content" class="form-label">Content</label>
                                    <div id="en-quill-editor" style="height: 500px;"></div>
                                    <textarea id="en_content" name="en_content" style="display: none;">{{ old('en_content', $blog->en_content) }}</textarea>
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
                                        value="{{ old('en_seo_title', $blog->seo->en_title ?? '') }}" required>
                                    @error('en_seo_title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- SEO Description -->
                                <div class="mb-3">
                                    <label for="en_seo_description" class="form-label">SEO Description</label>
                                    <textarea id="en_seo_description" name="en_seo_description" class="form-control" required>{{ old('en_seo_description', $blog->seo->en_description ?? '') }}</textarea>
                                    @error('en_seo_description')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- SEO Keywords -->
                                <div class="mb-3">
                                    <label for="en_seo_keywords" class="form-label">SEO Keywords</label>
                                    <textarea id="en_seo_keywords" name="en_seo_keywords" class="form-control" required>{{ old('en_seo_keywords', $blog->seo->en_keywords ?? '') }}</textarea>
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
        // Quill editor
        document.addEventListener('DOMContentLoaded', function() {
            const editors = [{
                    id: 'quill-editor',
                    inputId: 'content',
                    value: {!! json_encode($blog->content) !!}
                },
                {
                    id: 'en-quill-editor',
                    inputId: 'en_content',
                    value: {!! json_encode($blog->en_content) !!}
                }
            ];

            const quillInstances = {};

            const toolbarOptions = [
                // Inline
                ['bold', 'italic', 'underline', 'strike',
                    'code'
                ], // Bold, Italic, Underline, Strikethrough, Inline code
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

                // Load content
                quill.root.innerHTML = editor.value || '';

                // Store instance
                quillInstances[editor.id] = quill;

                // Handle image upload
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

            // Sync content with hidden textareas on submit
            document.querySelector('form').onsubmit = function() {
                editors.forEach(editor => {
                    const quill = quillInstances[editor.id];
                    document.getElementById(editor.inputId).value = quill.root.innerHTML;
                });
            };
        });
        // end Quill editor
    </script>
@endpush
