@extends('admin.layouts.app')
@section('title', 'configurations')
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Configurations - Name And Logo</h3>
                <hr>
            </div>
        </div>
        <form action="{{ route('configurations.website.name.logo.set') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Website Name And Logo
                            </h4>
                            <div class="row">
                                <!-- Application Name -->
                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="config_app_name">{{ __('configurations::lang.app-name') }}</label>

                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="{{ __('configurations::lang.title-company-name') }}">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <input type="text" name="config_app_name" class="form-control"
                                            placeholder="{{ __('configurations::lang.enter-company-name') }}"
                                            value="{{ getConfig('config_app_name') ?? old('config_app_name') }}" required>
                                    </div>
                                </div>


                                {{-- <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="config_app_lang">{{ __('configurations::lang.app-lang') }}</label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="{{ __('configurations::lang.title-application-language') }}">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <select class="form-control" name="config_app_lang">
                                            <option disabled value="">
                                                {{ __('configurations::lang.application-language') }}</option>
                                            <option value="{{ __('configurations::lang.en') }}"
                                                {{ getConfig('config_app_lang') == 'en' ? 'selected' : '' }}>
                                                {{ __('configurations::lang.en') }}</option>
                                            <option value="{{ __('configurations::lang.fr') }}"
                                                {{ getConfig('config_app_lang') == 'fr' ? 'selected' : '' }}>
                                                {{ __('configurations::lang.fr') }}</option>
                                        </select>
                                    </div>
                                </div> --}}

                                <!-- Application TimeStamp -->
                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label
                                            for="config_app_timestamp">{{ __('configurations::lang.app-timestamp') }}</label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="{{ __('configurations::lang.title-application-timestamp') }}">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <select class="form-control search-dropdown" name="config_app_timestamp" required>
                                            <option disabled value="">
                                                {{ __('configurations::lang.application-timestamp') }}</option>
                                            @foreach ($timezones as $ts)
                                                <option value="{{ $ts->name }}"
                                                    {{ getConfig('config_app_timestamp') == $ts->name ? 'selected' : '' }}>
                                                    {{ $ts->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <!-- Application Favicon -->
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label
                                            for="config_app_favicon_icon ">{{ __('configurations::lang.app-favicon-icon') }}
                                            <br><small class="text-muted">Tamaño recomendado para cada imagen: 60px x
                                                60px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="{{ __('configurations::lang.title-favicon-icon') }}">
                                            &#63;
                                        </span>
                                        <input type="file" name="config_app_favicon_icon" class="form-control mb-3"
                                            accept=".png, .jpg, .jpeg" >
                                    </div>

                                    <div class="valid-feedback">
                                        {{ __('global-lang.looks-good') }}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('config_app_favicon_icon') != '')
                                            <img src="{{ getConfig('config_app_favicon_icon') }}" class="mt-4"
                                                height="50" width="50" />
                                        @endif
                                        @if ($errors->has('config_app_favicon_icon'))
                                            <span
                                                class="text-danger">{{ $errors->first('config_app_favicon_icon') }}</span>
                                        @endif
                                    </div>
                                </div>


                                <!-- Application Login Page Image -->
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="config_login_image ">{{ __('configurations::lang.app-login-image') }}
                                            <br><small class="text-muted">Tamaño recomendado para cada imagen: 400px x
                                                250px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="{{ __('configurations::lang.title-login-image') }}">
                                            &#63;
                                        </span>
                                        <input type="file"  accept=".png, .jpg, .jpeg" name="config_login_image" class="form-control mb-3" >
                                    </div>

                                    <div class="valid-feedback">
                                        {{ __('global-lang.looks-good') }}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('config_login_image') != '')
                                            <img src="{{ getConfig('config_login_image') }}" class="mt-4" height="50"
                                                width="50" />
                                        @endif
                                        @if ($errors->has('config_login_image'))
                                            <span class="text-danger">{{ $errors->first('config_login_image') }}</span>
                                        @endif
                                    </div>
                                </div>


                                <!-- Website Front Logo -->
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="website_front_logo ">Website Front Logo
                                            <br><small class="text-muted">Tamaño recomendado para cada imagen: 165px x
                                                100px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="This logo will show in the website front end">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <input type="file"  accept=".png, .jpg, .jpeg" name="website_front_logo" class="form-control mb-3" >
                                    </div>
                                    <div class="valid-feedback">
                                        {{ __('global-lang.looks-good') }}
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('website_front_logo') != '')
                                            <img src="{{ getConfig('website_front_logo') }}" class="mt-4" height="50"
                                                width="50" />
                                        @endif
                                        @if ($errors->has('website_front_logo'))
                                            <span class="text-danger">{{ $errors->first('website_front_logo') }}</span>
                                        @endif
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
