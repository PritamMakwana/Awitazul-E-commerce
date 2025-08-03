<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Registro
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="register_sub_heading">Subtítulo de registro</label>
                    <input type="text" name="register_sub_heading" class="form-control"
                        placeholder="Ingrese el subtítulo de registro"
                        value="{{ getConfig('register_sub_heading') ?? old('register_sub_heading') }}">
                </div>
            </div>

            <!-- Add font-size, font-family, color options for the subtitle -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="register_sub_heading_font_size">Tamaño de fuente (Subtítulo)</label>
                    <input type="number" name="register_sub_heading_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('register_sub_heading_font_size') ?? old('register_sub_heading_font_size') }}">
                </div>

                <div class="form-group mt-3">
                    <label for="register_sub_heading_font_family">Familia de fuente (Subtítulo)</label>
                    <input type="text" name="register_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('register_sub_heading_font_family') ?? old('register_sub_heading_font_family') }}">
                </div>

                <div class="form-group mt-3">
                    <label for="register_sub_heading_color">Color (Subtítulo)</label>
                    <input type="color" name="register_sub_heading_color" class="form-control"
                        value="{{ getConfig('register_sub_heading_color') ?? old('register_sub_heading_color') }}">
                </div>
            </div>

            <!-- Repeat the same for Heading and Description -->

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="register_heading">Encabezado de registro</label>
                    <input type="text" name="register_heading" class="form-control"
                        placeholder="Ingrese el encabezado de registro"
                        value="{{ getConfig('register_heading') ?? old('register_heading') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="register_heading_font_size">Tamaño de fuente (Encabezado)</label>
                    <input type="number" name="register_heading_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('register_heading_font_size') ?? old('register_heading_font_size') }}">
                </div>

                <div class="form-group mt-3">
                    <label for="register_heading_font_family">Familia de fuente (Encabezado)</label>
                    <input type="text" name="register_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('register_heading_font_family') ?? old('register_heading_font_family') }}">
                </div>

                <div class="form-group mt-3">
                    <label for="register_heading_color">Color (Encabezado)</label>
                    <input type="color" name="register_heading_color" class="form-control"
                        value="{{ getConfig('register_heading_color') ?? old('register_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="register_description">Descripción de registro</label>
                    <textarea name="register_description" class="form-control" placeholder="Ingrese la descripción de registro">{{ getConfig('register_description') ?? old('register_description') }}</textarea>
                </div>
            </div>

            <!-- Add font-size, font-family, color options for the description -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="register_description_font_size">Tamaño de fuente (Descripción)</label>
                    <input type="number" name="register_description_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('register_description_font_size') ?? old('register_description_font_size') }}">
                </div>

                <div class="form-group mt-3">
                    <label for="register_description_font_family">Familia de fuente (Descripción)</label>
                    <input type="text" name="register_description_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('register_description_font_family') ?? old('register_description_font_family') }}">
                </div>

                <div class="form-group mt-3">
                    <label for="register_description_color">Color (Descripción)</label>
                    <input type="color" name="register_description_color" class="form-control"
                        value="{{ getConfig('register_description_color') ?? old('register_description_color') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="register_page_side_image ">Imagen lateral de la página de registro <br>
                        <small class="text-muted">Tamaño recomendado para cada imagen: 961px x 956px</small></label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="Esta imagen se mostrará en la página de registro como imagen lateral">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <input type="file" name="register_page_side_image" class="form-control mb-3">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    @if (getConfig('register_page_side_image') != '')
                        <img src="{{ getConfig('register_page_side_image') }}" class="mt-4" height="50"
                            width="50" />
                    @endif
                    @if ($errors->has('register_page_side_image'))
                        <span class="text-danger">{{ $errors->first('register_page_side_image') }}</span>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
