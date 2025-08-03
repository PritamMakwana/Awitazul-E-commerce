@extends('admin.layouts.app')
@section('title', 'configurations')
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Configurations - Banner </h3>
                <hr>
            </div>
        </div>
        <form action="{{ route('configurations.website.banner.set') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Banner Sub Title
                            </h4>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title">Subtítulo del Banner</label>
                                                <input type="text" name="banner_sub_title" class="form-control"
                                                    placeholder="Ingrese el subtítulo del banner"
                                                    value="{{ getConfig('banner_sub_title') ?? old('banner_sub_title') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_en_sub_title">Subtítulo del Banner (English)</label>
                                                <input type="text" name="banner_en_sub_title" class="form-control"
                                                    placeholder="Ingrese el subtítulo del banner"
                                                    value="{{ getConfig('banner_en_sub_title') ?? old('banner_en_sub_title') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title">Banner Sub Title Position</label>
                                                <select name="banner_sub_title_position" class="form-control">
                                                    <option value="text-left"
                                                        {{ getConfig('banner_sub_title_position') == 'text-left' ? 'selected' : '' }}>
                                                        Left
                                                    </option>
                                                    <option value="text-center"
                                                        {{ getConfig('banner_sub_title_position') == 'text-center' ? 'selected' : '' }}>
                                                        Center</option>
                                                    <option value="text-right"
                                                        {{ getConfig('banner_sub_title_position') == 'text-right' ? 'selected' : '' }}>
                                                        Right
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title_font_size">Seleccionar Tamaño de Fuente del
                                                    Subtítulo</label>
                                                <select name="banner_sub_title_font_size" class="form-control">
                                                    <option value="default"
                                                        {{ getConfig('banner_sub_title_font_size') == 'default' || !getConfig('banner_sub_title_font_size') ? 'selected' : '' }}>
                                                        default</option>
                                                    <option value="h1"
                                                        {{ getConfig('banner_sub_title_font_size') == 'h1' ? 'selected' : '' }}>
                                                        h1</option>
                                                    <option value="h2"
                                                        {{ getConfig('banner_sub_title_font_size') == 'h2' ? 'selected' : '' }}>
                                                        h2</option>
                                                    <option value="h3"
                                                        {{ getConfig('banner_sub_title_font_size') == 'h3' ? 'selected' : '' }}>
                                                        h3</option>
                                                    <option value="h4"
                                                        {{ getConfig('banner_sub_title_font_size') == 'h4' ? 'selected' : '' }}>
                                                        h4</option>
                                                    <option value="h5"
                                                        {{ getConfig('banner_sub_title_font_size') == 'h5' ? 'selected' : '' }}>
                                                        h5</option>
                                                    <option value="h6"
                                                        {{ getConfig('banner_sub_title_font_size') == 'h6' ? 'selected' : '' }}>
                                                        h6</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title_color">Color del Subtítulo</label>
                                                <input type="color" name="banner_sub_title_color" class="form-control"
                                                    value="{{ getConfig('banner_sub_title_color') ?? old('banner_sub_title_color') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title_bg_color">Aplicar color de fondo Sí/No</label>
                                                <select name="banner_sub_title_bg_color_apply" class="form-control">
                                                    <option value="YES"
                                                        {{ getConfig('banner_sub_title_bg_color_apply') == 'YES' ? 'selected' : '' }}>
                                                        YES
                                                    </option>
                                                    <option value="NO"
                                                        {{ getConfig('banner_sub_title_bg_color_apply') == 'NO' ? 'selected' : '' }}>
                                                        NO
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title_bg_color">Color de Fondo del Subtítulo del
                                                    Banner</label>
                                                <input type="color" name="banner_sub_title_bg_color" class="form-control"
                                                    value="{{ getConfig('banner_sub_title_bg_color') ?? old('banner_sub_title_bg_color') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_sub_title_font_family">Familia de Fuente del
                                                    Subtítulo</label>
                                                <input type="text" name="banner_sub_title_font_family"
                                                    class="form-control" placeholder="Ej: Arial"
                                                    value="{{ getConfig('banner_sub_title_font_family') ?? old('banner_sub_title_font_family') }}">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <hr class="my-3">
                                <h4 class="card-title">
                                    Banner Title
                                </h4>

                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_title">Título del Banner</label>
                                                <input type="text" name="banner_title" class="form-control"
                                                    placeholder="Ingrese el título del banner"
                                                    value="{{ getConfig('banner_title') ?? old('banner_title') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_en_title">Título del Banner (English) </label>
                                                <input type="text" name="banner_en_title" class="form-control"
                                                    placeholder="Ingrese el título del banner"
                                                    value="{{ getConfig('banner_en_title') ?? old('banner_en_title') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_title">Título del Banner Position</label>
                                                <select name="banner_title_position" class="form-control">
                                                    <option value="text-left"
                                                        {{ getConfig('banner_title_position') == 'text-left' ? 'selected' : '' }}>
                                                        Left
                                                    </option>
                                                    <option value="text-center"
                                                        {{ getConfig('banner_title_position') == 'text-center' ? 'selected' : '' }}>
                                                        Center
                                                    </option>
                                                    <option value="text-right"
                                                        {{ getConfig('banner_title_position') == 'text-right' ? 'selected' : '' }}>
                                                        Right
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_title_font_size">Tamaño de Fuente del Título</label>
                                                <select name="banner_title_font_size" class="form-control">
                                                    <option value="default"
                                                        {{ getConfig('banner_title_font_size') == 'default' || !getConfig('banner_title_font_size') ? 'selected' : '' }}>
                                                        default</option>
                                                    <option value="h1"
                                                        {{ getConfig('banner_title_font_size') == 'h1' ? 'selected' : '' }}>
                                                        h1
                                                    </option>
                                                    <option value="h2"
                                                        {{ getConfig('banner_title_font_size') == 'h2' ? 'selected' : '' }}>
                                                        h2
                                                    </option>
                                                    <option value="h3"
                                                        {{ getConfig('banner_title_font_size') == 'h3' ? 'selected' : '' }}>
                                                        h3
                                                    </option>
                                                    <option value="h4"
                                                        {{ getConfig('banner_title_font_size') == 'h4' ? 'selected' : '' }}>
                                                        h4
                                                    </option>
                                                    <option value="h5"
                                                        {{ getConfig('banner_title_font_size') == 'h5' ? 'selected' : '' }}>
                                                        h5
                                                    </option>
                                                    <option value="h6"
                                                        {{ getConfig('banner_title_font_size') == 'h6' ? 'selected' : '' }}>
                                                        h6
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_title_color">Color del Título</label>
                                                <input type="color" name="banner_title_color" class="form-control"
                                                    value="{{ getConfig('banner_title_color') ?? old('banner_title_color') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_title_font_family">Familia de Fuente del Título</label>
                                                <input type="text" name="banner_title_font_family"
                                                    class="form-control" placeholder="Ej: Times New Roman"
                                                    value="{{ getConfig('banner_title_font_family') ?? old('banner_title_font_family') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-3">
                                <h4 class="card-title">
                                    Banner Description
                                </h4>


                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group mt-3">
                                                <label for="banner_description">Descripción del Banner</label>
                                                <textarea name="banner_description" class="form-control" placeholder="Ingrese la descripción del banner">{{ getConfig('banner_description') ?? old('banner_description') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group mt-3">
                                                <label for="banner_en_description">Descripción del Banner (English)</label>
                                                <textarea name="banner_en_description" class="form-control" placeholder="Ingrese la descripción del banner">{{ getConfig('banner_en_description') ?? old('banner_en_description') }}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_title">Descripción del Banner Position</label>
                                                <select name="banner_position" class="form-control">
                                                    <option value="text-left"
                                                        {{ getConfig('banner_position') == 'text-left' ? 'selected' : '' }}>
                                                        Left</option>
                                                    <option value="text-center"
                                                        {{ getConfig('banner_position') == 'text-center' ? 'selected' : '' }}>
                                                        Center</option>
                                                    <option value="text-right"
                                                        {{ getConfig('banner_position') == 'text-right' ? 'selected' : '' }}>
                                                        Right
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_description_font_size">Tamaño de Fuente de la
                                                    Descripción</label>
                                                <select name="banner_description_font_size" class="form-control">
                                                    <option value="default"
                                                        {{ getConfig('banner_description_font_size') == 'default' || !getConfig('banner_description_font_size') ? 'selected' : '' }}>
                                                        default</option>
                                                    <option value="h1"
                                                        {{ getConfig('banner_description_font_size') == 'h1' ? 'selected' : '' }}>
                                                        h1
                                                    </option>
                                                    <option value="h2"
                                                        {{ getConfig('banner_description_font_size') == 'h2' ? 'selected' : '' }}>
                                                        h2
                                                    </option>
                                                    <option value="h3"
                                                        {{ getConfig('banner_description_font_size') == 'h3' ? 'selected' : '' }}>
                                                        h3
                                                    </option>
                                                    <option value="h4"
                                                        {{ getConfig('banner_description_font_size') == 'h4' ? 'selected' : '' }}>
                                                        h4
                                                    </option>
                                                    <option value="h5"
                                                        {{ getConfig('banner_description_font_size') == 'h5' ? 'selected' : '' }}>
                                                        h5
                                                    </option>
                                                    <option value="h6"
                                                        {{ getConfig('banner_description_font_size') == 'h6' ? 'selected' : '' }}>
                                                        h6
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_description_color">Color de la Descripción</label>
                                                <input type="color" name="banner_description_color"
                                                    class="form-control"
                                                    value="{{ getConfig('banner_description_color') ?? old('banner_description_color') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_description_font_family">Familia de Fuente de la
                                                    Descripción</label>
                                                <input type="text" name="banner_description_font_family"
                                                    class="form-control" placeholder="Ej: Verdana"
                                                    value="{{ getConfig('banner_description_font_family') ?? old('banner_description_font_family') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <hr class="my-3">
                                <h4 class="card-title">
                                    Banner Button
                                </h4>

                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_button">Texto del Botón del Banner</label>
                                                <input type="text" name="banner_button" class="form-control"
                                                    placeholder="Ingrese el texto del botón del banner"
                                                    value="{{ getConfig('banner_button') ?? old('banner_button') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_en_button">Texto del Botón del Banner (English)</label>
                                                <input type="text" name="banner_en_button" class="form-control"
                                                    placeholder="Ingrese el texto del botón del banner"
                                                    value="{{ getConfig('banner_en_button') ?? old('banner_en_button') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_button_font_size">Tamaño de Fuente del Botón del
                                                    Banner</label>
                                                <select name="banner_button_font_size" class="form-control">
                                                    <option value="default"
                                                        {{ getConfig('banner_button_font_size') == 'default' || !getConfig('banner_button_font_size') ? 'selected' : '' }}>
                                                        default</option>
                                                    <option value="h1"
                                                        {{ getConfig('banner_button_font_size') == 'h1' ? 'selected' : '' }}>
                                                        h1</option>
                                                    <option value="h2"
                                                        {{ getConfig('banner_button_font_size') == 'h2' ? 'selected' : '' }}>
                                                        h2</option>
                                                    <option value="h3"
                                                        {{ getConfig('banner_button_font_size') == 'h3' ? 'selected' : '' }}>
                                                        h3</option>
                                                    <option value="h4"
                                                        {{ getConfig('banner_button_font_size') == 'h4' ? 'selected' : '' }}>
                                                        h4</option>
                                                    <option value="h5"
                                                        {{ getConfig('banner_button_font_size') == 'h5' ? 'selected' : '' }}>
                                                        h5</option>
                                                    <option value="h6"
                                                        {{ getConfig('banner_button_font_size') == 'h6' ? 'selected' : '' }}>
                                                        h6</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_button_color">Color del Botón del Banner</label>
                                                <input type="color" name="banner_button_color" class="form-control"
                                                    value="{{ getConfig('banner_button_color') ?? old('banner_button_color') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_button_font_family">Familia de Fuente del Botón del
                                                    Banner</label>
                                                <input type="text" name="banner_button_font_family"
                                                    class="form-control" placeholder="Ej: Arial"
                                                    value="{{ getConfig('banner_button_font_family') ?? old('banner_button_font_family') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_button_position">Banner Button Position</label>
                                                <select name="banner_button_position" class="form-control">
                                                    <option value="justify-content: flex-start"
                                                        {{ getConfig('banner_button_position') == 'justify-content: flex-start' ? 'selected' : '' }}>
                                                        Left</option>
                                                    <option value="justify-content: center"
                                                        {{ getConfig('banner_button_position') == 'justify-content: center' ? 'selected' : '' }}>
                                                        Center
                                                    </option>
                                                    <option value="justify-content: flex-end"
                                                        {{ getConfig('banner_button_position') == 'justify-content: flex-end' ? 'selected' : '' }}>
                                                        Right</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <label for="banner_button_link">Enlace de Redirección del Botón del
                                                    Banner</label>
                                                <input type="text" name="banner_button_link" class="form-control"
                                                    value="{{ getConfig('banner_button_link') ?? old('banner_button_link') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-3">
                                <h4 class="card-title">
                                    Banner Image
                                </h4>

                                <!-- Desktop Banner -->
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="banner_image">Banner - Versión Escritorio<br>
                                            <small class="text-muted">Tamaño recomendado para cada imagen: 1920px x
                                                1280px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="Banner - Versión Escritorio">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <input type="file" name="banner_image" class="form-control mb-3"
                                            accept="image/png, image/jpeg">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('banner_image') != '')
                                            <img src="{{ getConfig('banner_image') }}" class="mt-4" height="50"
                                                width="50" />
                                        @endif
                                        @if ($errors->has('banner_image'))
                                            <span class="text-danger">{{ $errors->first('banner_image') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Tablet Banner -->
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="banner_image_tablet">Banner - Versión Tablet<br>
                                            <small class="text-muted">Tamaño recomendado para cada imagen: 1024px x
                                                768px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="Banner - Versión Tablet">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <input type="file" name="banner_image_tablet" class="form-control mb-3"
                                            accept="image/png, image/jpeg">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('banner_image_tablet') != '')
                                            <img src="{{ getConfig('banner_image_tablet') }}" class="mt-4"
                                                height="50" width="50" />
                                        @endif
                                        @if ($errors->has('banner_image_tablet'))
                                            <span class="text-danger">{{ $errors->first('banner_image_tablet') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Mobile Banner -->
                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="banner_image_mobile">Banner - Versión Móvil<br>
                                            <small class="text-muted">Tamaño recomendado para cada imagen: 768px x
                                                1024px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="Banner - Versión Móvil">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <input type="file" name="banner_image_mobile" class="form-control mb-3"
                                            accept="image/png, image/jpeg">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('banner_image_mobile') != '')
                                            <img src="{{ getConfig('banner_image_mobile') }}" class="mt-4"
                                                height="50" width="50" />
                                        @endif
                                        @if ($errors->has('banner_image_mobile'))
                                            <span class="text-danger">{{ $errors->first('banner_image_mobile') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mt-3">
                                        <label for="secondary_banner_image">Banner Secundario<br>
                                            <small class="text-muted">Tamaño recomendado para cada imagen: 1920px x
                                                1280px</small></label>
                                        <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                                            title="Imágenes de Fondo del Banner">
                                            <i class="fas fa-question-circle"></i>
                                        </span>
                                        <input type="file" name="secondary_banner_image" class="form-control mb-3"
                                            accept="image/png, image/jpeg">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group mt-3">
                                        @if (getConfig('secondary_banner_image') != '')
                                            <img src="{{ getConfig('secondary_banner_image') }}" class="mt-4"
                                                height="50" width="50" />
                                        @endif
                                        @if ($errors->has('secondary_banner_image'))
                                            <span
                                                class="text-danger">{{ $errors->first('secondary_banner_image') }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="banner_content_alignment_choose">Elegir Alineación del Contenido del Banner</label>
                                        <select name="banner_content_alignment_choose" class="form-control">
                                            <option value="default"
                                                {{ getConfig('banner_content_alignment_choose') == 'default' || !getConfig('banner_content_alignment_choose') ? 'selected' : '' }}>
                                                default</option>
                                            <option value="start"
                                                {{ getConfig('banner_content_alignment_choose') == 'start' ? 'selected' : '' }}>Left
                                            </option>
                                            <option value="center"
                                                {{ getConfig('banner_content_alignment_choose') == 'center' ? 'selected' : '' }}>Center
                                            </option>
                                            <option value="end"
                                                {{ getConfig('banner_content_alignment_choose') == 'end' ? 'selected' : '' }}>Right
                                            </option>
                                        </select>
                                    </div>
                                </div> --}}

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
