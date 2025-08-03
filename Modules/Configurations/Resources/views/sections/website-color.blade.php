@extends('admin.layouts.app')
@section('title', 'configurations')
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Configurations - Website Color </h3>
                <hr>
            </div>
        </div>
        <form action="{{ route('configurations.seo.set') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Color del Menú
                            </h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="menu_background_color">Color de Fondo del Menú</label>
                                        <input type="color" name="menu_background_color" class="form-control"
                                            value="{{ getConfig('menu_background_color') ?? old('menu_background_color') }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="menu_text_color">Color del Texto del Menú</label>
                                        <input type="color" name="menu_text_color" class="form-control"
                                            value="{{ getConfig('menu_text_color') ?? old('menu_text_color') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Color del Sitio Web
                            </h4>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="website_color">Color del Sitio Web</label>
                                        <input type="color" name="website_color" class="form-control"
                                            value="{{ getConfig('website_color') ?? old('website_color') }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="website_color_text">Texto del Color del Sitio Web</label>
                                        <input type="color" name="website_color_text" class="form-control"
                                            value="{{ getConfig('website_color_text') ?? old('website_color_text') }}">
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
