<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Segundo Banner
        </h4>
        <div class="row">

            <!--sub titie -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="banner_2_sub_title">Subtítulo del Banner</label>
                    <input type="text" name="banner_2_sub_title" class="form-control"
                        placeholder="Ingrese el subtítulo del banner"
                        value="{{ getConfig('banner_2_sub_title') ?? old('banner_2_sub_title') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_sub_title_font_size">Seleccione el Tamaño de Fuente del Subtítulo</label>
                    <select name="banner_2_sub_title_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('banner_2_sub_title_font_size') == $size || (!getConfig('banner_2_sub_title_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_sub_title_color">Color del Subtítulo</label>
                    <input type="color" name="banner_2_sub_title_color" class="form-control"
                        value="{{ getConfig('banner_2_sub_title_color') ?? old('banner_2_sub_title_color') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_sub_title_font_family">Familia de Fuente del Subtítulo</label>
                    <input type="text" name="banner_2_sub_title_font_family" class="form-control"
                        placeholder="Ej.: Arial"
                        value="{{ getConfig('banner_2_sub_title_font_family') ?? old('banner_2_sub_title_font_family') }}">
                </div>
            </div>

            <!-- titie -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="banner_2_title">Título del Banner</label>
                    <input type="text" name="banner_2_title" class="form-control" placeholder="Ingrese el título del banner"
                        value="{{ getConfig('banner_2_title') ?? old('banner_2_title') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_title_font_size">Tamaño de Fuente del Título</label>
                    <select name="banner_2_title_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('banner_2_title_font_size') == $size || (!getConfig('banner_2_title_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_title_color">Color del Título</label>
                    <input type="color" name="banner_2_title_color" class="form-control"
                        value="{{ getConfig('banner_2_title_color') ?? old('banner_2_title_color') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_title_font_family">Familia de Fuente del Título</label>
                    <input type="text" name="banner_2_title_font_family" class="form-control"
                        placeholder="Ej.: Times New Roman"
                        value="{{ getConfig('banner_2_title_font_family') ?? old('banner_2_title_font_family') }}">
                </div>
            </div>



            <!--description -->
            <div class="col-md-12">
                <div class="form-group mt-3">
                    <label for="banner_2_description">Descripción del Banner</label>
                    <textarea name="banner_2_description" class="form-control" placeholder="Ingrese la descripción del banner">{{ getConfig('banner_2_description') ?? old('banner_2_description') }}</textarea>
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_description_font_size">Tamaño de Fuente de la Descripción</label>
                    <select name="banner_2_description_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('banner_2_description_font_size') == $size || (!getConfig('banner_2_description_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_description_color">Color de la Descripción</label>
                    <input type="color" name="banner_2_description_color" class="form-control"
                        value="{{ getConfig('banner_2_description_color') ?? old('banner_2_description_color') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="banner_2_description_font_family">Familia de Fuente de la Descripción</label>
                    <input type="text" name="banner_2_description_font_family" class="form-control"
                        placeholder="Ej.: Verdana"
                        value="{{ getConfig('banner_2_description_font_family') ?? old('banner_2_description_font_family') }}">
                </div>
            </div>

            <!-- Background Images-->
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="banner_2_image">Imágenes de Fondo del Banner<br>
                        <small class="text-muted">Tamaño recomendado para cada imagen: 1920px x 1280px</small></label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="Imágenes de Fondo del Banner">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <input type="file" name="banner_2_image" class="form-control mb-3">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mt-3">
                    @if (getConfig('banner_2_image') != '')
                        <img src="{{ getConfig('banner_2_image') }}" class="mt-4" height="50" width="50" />
                    @endif
                    @if ($errors->has('banner_2_image'))
                        <span class="text-danger">{{ $errors->first('banner_2_image') }}</span>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
