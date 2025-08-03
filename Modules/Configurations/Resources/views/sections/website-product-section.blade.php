@extends('admin.layouts.app')
@section('title', 'configurations')
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Configurations - Product Section </h3>
                <hr>
            </div>
        </div>
        <form action="{{ route('configurations.website.product.section.set') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Sección de Productos para la Página de Inicio
                            </h4>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="portfolio_title">título del portafolio</label>
                                        <textarea name="portfolio_title" class="form-control" placeholder="título del portafolio">{{ getConfig('portfolio_title') ?? old('portfolio_title') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="portfolio_en_title">título del portafolio (English)</label>
                                        <textarea name="portfolio_en_title" class="form-control" placeholder="título del portafolio">{{ getConfig('portfolio_en_title') ?? old('portfolio_en_title') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label>tamaño de fuente del título del portafolio</label>
                                        <select name="portfolio_title_font_size" class="form-control">
                                            @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                                                <option value="{{ $size }}"
                                                    {{ getConfig('portfolio_title_font_size') == $size || (!getConfig('portfolio_title_font_size') && $size == 'default') ? 'selected' : '' }}>
                                                    {{ $size }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label>familia de fuente del título del portafolio</label>
                                        <input type="text" name="portfolio_title_font_family" class="form-control"
                                            placeholder="Ejemplo: Arial"
                                            value="{{ getConfig('portfolio_title_font_family') ?? old('portfolio_title_font_family') }}">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label>color del título del portafolio</label>
                                        <input type="color" name="portfolio_title_color" class="form-control"
                                            value="{{ getConfig('portfolio_title_color') ?? old('portfolio_title_color') }}">
                                    </div>
                                </div>

                                <hr class="my-3">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="portfolio_desc">descripción del portafolio</label>
                                        <textarea name="portfolio_desc" class="form-control" placeholder="descripción del portafolio">{{ getConfig('portfolio_desc') ?? old('portfolio_desc') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="portfolio_en_desc">descripción del portafolio (English)</label>
                                        <textarea name="portfolio_en_desc" class="form-control" placeholder="descripción del portafolio">{{ getConfig('portfolio_en_desc') ?? old('portfolio_en_desc') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label>tamaño de fuente de la descripción del portafolio</label>
                                        <select name="portfolio_desc_font_size" class="form-control">
                                            @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                                                <option value="{{ $size }}"
                                                    {{ getConfig('portfolio_desc_font_size') == $size || (!getConfig('portfolio_desc_font_size') && $size == 'default') ? 'selected' : '' }}>
                                                    {{ $size }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label>familia de fuente de la descripción del portafolio</label>
                                        <input type="text" name="portfolio_desc_font_family" class="form-control"
                                            placeholder="Ejemplo: Arial"
                                            value="{{ getConfig('portfolio_desc_font_family') ?? old('portfolio_desc_font_family') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label>color de la descripción del portafolio</label>
                                        <input type="color" name="portfolio_desc_color" class="form-control"
                                            value="{{ getConfig('portfolio_desc_color') ?? old('portfolio_desc_color') }}">
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary my-2 col-md-1">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
