@extends('admin.layouts.app')
@section('title', 'configurations')
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Configurations - SEO </h3>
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
                                Información SEO de la Página de Inicio
                            </h4>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="home_meta_title">Meta Título de la Página de Inicio</label>
                                        <input type="text" name="home_meta_title" class="form-control"
                                            placeholder="Ingrese el Meta Título"
                                            value="{{ getConfig('home_meta_title') ?? old('home_meta_title') }}">
                                    </div>
                                    @if ($errors->has('home_meta_title'))
                                        <span class="text-danger">{{ $errors->first('home_meta_title') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="home_meta_keywords">Meta Palabras Clave de la Página de Inicio</label>
                                        <input type="text" name="home_meta_keywords" class="form-control"
                                            placeholder="Ingrese las palabras clave, separadas por comas"
                                            value="{{ getConfig('home_meta_keywords') ?? old('home_meta_keywords') }}">
                                    </div>
                                    @if ($errors->has('home_meta_keywords'))
                                        <span class="text-danger">{{ $errors->first('home_meta_keywords') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mt-3">
                                        <label for="home_meta_description">Meta Descripción de la Página de Inicio</label>
                                        <textarea name="home_meta_description" class="form-control" placeholder="Ingrese la Meta Descripción">{{ getConfig('home_meta_description') ?? old('home_meta_description') }}</textarea>
                                    </div>
                                    @if ($errors->has('home_meta_description'))
                                        <span class="text-danger">{{ $errors->first('home_meta_description') }}</span>
                                    @endif
                                </div>

                                <hr class="my-3">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="en_home_meta_title">Meta Título de la Página de Inicio (English)</label>
                                        <input type="text" name="en_home_meta_title" class="form-control"
                                            placeholder="Ingrese el Meta Título"
                                            value="{{ getConfig('en_home_meta_title') ?? old('en_home_meta_title') }}">
                                    </div>
                                    @if ($errors->has('en_home_meta_title'))
                                        <span class="text-danger">{{ $errors->first('en_home_meta_title') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="en_home_meta_keywords">Meta Palabras Clave de la Página de Inicio
                                            (English)</label>
                                        <input type="text" name="en_home_meta_keywords" class="form-control"
                                            placeholder="Ingrese las palabras clave, separadas por comas"
                                            value="{{ getConfig('en_home_meta_keywords') ?? old('en_home_meta_keywords') }}">
                                    </div>
                                    @if ($errors->has('en_home_meta_keywords'))
                                        <span class="text-danger">{{ $errors->first('en_home_meta_keywords') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mt-3">
                                        <label for="en_home_meta_description">Meta Descripción de la Página de Inicio
                                            (English)</label>
                                        <textarea name="en_home_meta_description" class="form-control" placeholder="Ingrese la Meta Descripción">{{ getConfig('en_home_meta_description') ?? old('en_home_meta_description') }}</textarea>
                                    </div>
                                    @if ($errors->has('en_home_meta_description'))
                                        <span class="text-danger">{{ $errors->first('en_home_meta_description') }}</span>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Google Analytics
                            </h4>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="google_analytics_id">ID de Google Analytics</label>
                                        <input type="text" name="google_analytics_id" class="form-control"
                                            placeholder="Ingrese el ID de Google Analytics"
                                            value="{{ getConfig('google_analytics_id') ?? old('google_analytics_id') }}">
                                    </div>
                                    @if ($errors->has('google_analytics_id'))
                                        <span class="text-danger">{{ $errors->first('google_analytics_id') }}</span>
                                    @endif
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
