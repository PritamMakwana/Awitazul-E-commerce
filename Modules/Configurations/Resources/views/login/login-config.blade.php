<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Iniciar sesión
        </h4>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="login_sub_heading">Subtítulo de inicio de sesión</label>
                    <input type="text" name="login_sub_heading" class="form-control"
                        placeholder="Ingrese el subtítulo de inicio de sesión"
                        value="{{ getConfig('login_sub_heading') ?? old('login_sub_heading') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="login_sub_heading_font_size">Tamaño de fuente del subtítulo</label>
                    <input type="number" name="login_sub_heading_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('login_sub_heading_font_size') ?? old('login_sub_heading_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="login_sub_heading_font_family">Familia de fuente del subtítulo</label>
                    <input type="text" name="login_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('login_sub_heading_font_family') ?? old('login_sub_heading_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="login_sub_heading_color">Color del subtítulo</label>
                    <input type="color" name="login_sub_heading_color" class="form-control"
                        value="{{ getConfig('login_sub_heading_color') ?? old('login_sub_heading_color') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="login_heading">Encabezado de inicio de sesión</label>
                    <input type="text" name="login_heading" class="form-control"
                        placeholder="Ingrese el encabezado de inicio de sesión"
                        value="{{ getConfig('login_heading') ?? old('login_heading') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="login_heading_font_size">Tamaño de fuente del encabezado</label>
                    <input type="number" name="login_heading_font_size" class="form-control" placeholder="Ejemplo: 20"
                        value="{{ getConfig('login_heading_font_size') ?? old('login_heading_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="login_heading_font_family">Familia de fuente del encabezado</label>
                    <input type="text" name="login_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Helvetica"
                        value="{{ getConfig('login_heading_font_family') ?? old('login_heading_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="login_heading_color">Color del encabezado</label>
                    <input type="color" name="login_heading_color" class="form-control"
                        value="{{ getConfig('login_heading_color') ?? old('login_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="login_description">Descripción de inicio de sesión</label>
                    <textarea name="login_description" class="form-control" placeholder="Ingrese la descripción de inicio de sesión">{{ getConfig('login_description') ?? old('login_description') }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="login_description_font_size">Tamaño de fuente de la descripción</label>
                    <input type="number" name="login_description_font_size" class="form-control"
                        placeholder="Ejemplo: 14"
                        value="{{ getConfig('login_description_font_size') ?? old('login_description_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="login_description_font_family">Familia de fuente de la descripción</label>
                    <input type="text" name="login_description_font_family" class="form-control"
                        placeholder="Ejemplo: Times New Roman"
                        value="{{ getConfig('login_description_font_family') ?? old('login_description_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="login_description_color">Color de la descripción</label>
                    <input type="color" name="login_description_color" class="form-control"
                        value="{{ getConfig('login_description_color') ?? old('login_description_color') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="login_page_side_image ">Imagen lateral de la página de inicio de sesión <br>
                        <small class="text-muted">Tamaño recomendado para cada imagen: 961px x 956px</small></label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="Esta imagen se mostrará en la página de inicio de sesión como imagen lateral">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <input type="file" name="login_page_side_image" class="form-control mb-3">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    @if (getConfig('login_page_side_image') != '')
                        <img src="{{ getConfig('login_page_side_image') }}" class="mt-4" height="50"
                            width="50" />
                    @endif
                    @if ($errors->has('login_page_side_image'))
                        <span class="text-danger">{{ $errors->first('login_page_side_image') }}</span>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
