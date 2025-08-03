@extends('admin.layouts.app')

@section('title', 'Blogs | Ver Detalles')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Vista del Blog</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary"><i class="fa fa-arrow-left"
                    aria-hidden="true"></i>
                Volver</a>
        </div>
    </div>

    <!-- Blog View -->
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Vista del Blog</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Blog Title -->
                        <div class="col-12 mb-1">
                            <p class="form-control-plaintext"><b>Título :</b> {{ $blog->title }}</p>
                        </div>

                        <!-- Category -->
                        <div class="col-12 mb-1">
                            <p class="form-control-plaintext">
                                <b>Categoría :</b>
                                @foreach ($blog->categories as $category)
                                    <span class="badge bg-primary">{{ $category->name }}</span>
                                @endforeach
                            </p>
                        </div>

                        <!-- Publish Date -->
                        <div class="col-12 mb-1">
                            <p class="form-control-plaintext"><b>Fecha de Publicación : </b>{{ $blog->publish_date }}</p>
                        </div>

                        <!-- Published -->
                        <div class="col-6 mb-1">
                            <p class="form-control-plaintext"><b>Publicado : </b>
                                @if ($blog->is_published == 'true')
                                    <i class="fas fa-solid fa-check" style="color: green;"></i>
                                @else
                                    <i class="fas fa-times fa-fw" style="color: red;"></i>
                                @endif
                            </p>
                        </div>

                        <!-- Featured Image -->
                        @if ($blog->featured_image)
                            <div class="col-12 mb-3">
                                <p class="form-control-plaintext"><b>Imagen Destacada :</b></p>
                                <img src="{{ $blog->featured_image }}" class="img-fluid" alt="Imagen Destacada">
                            </div>
                        @endif

                        <!-- Content -->
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>Contenido : </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">
                                    {!! $blog->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Información SEO</h5>
                </div>
                <div class="card-body">
                    <div class="row">

                        <!-- SEO Information -->
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>Título SEO: </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">{{ $blog->seo->title ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>Descripción SEO: </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">{{ $blog->seo->description ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>Palabras Clave SEO: </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">{{ $blog->seo->keywords ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog View -->

    <!-- English -->
    <h3 class="ms-2 my-1">English</h3>
    <hr>

    <!-- Blog View -->
    <div class="row">
        <div class="col-md-8">

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <!-- Blog Title -->
                        <div class="col-12 mb-1">
                            <p class="form-control-plaintext"><b>Title :</b> {{ $blog->en_title }}</p>
                        </div>

                        <!-- Content -->
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>Content : </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">
                                    {!! $blog->en_content !!}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">SEO Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- SEO Information -->
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>SEO Title: </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">{{ $blog->seo->en_title ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>SEO Description: </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">{{ $blog->seo->en_description ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-12 col-form-label"><b>SEO Keywords: </b></label>
                            <div class="col-sm-12">
                                <div class="form-control-plaintext">{{ $blog->seo->en_keywords ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
