<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Explorar Contenido de Alimentos
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="browse_food_sub_heading">Subtítulo de Explorar Alimentos</label>
                    <input type="text" name="browse_food_sub_heading" class="form-control"
                        placeholder="Ingrese el Subtítulo"
                        value="{{ getConfig('browse_food_sub_heading') ?? old('browse_food_sub_heading') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label>Tamaño de Fuente del Subtítulo</label>
                    <input type="number" name="browse_sub_heading_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('browse_sub_heading_font_size') ?? old('browse_sub_heading_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label>Familia de Fuente del Subtítulo</label>
                    <input type="text" name="browse_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('browse_sub_heading_font_family') ?? old('browse_sub_heading_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label>Color del Subtítulo</label>
                    <input type="color" name="browse_sub_heading_color" class="form-control"
                        value="{{ getConfig('browse_sub_heading_color') ?? old('browse_sub_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="browse_food_heading">Título de Explorar Alimentos</label>
                    <input type="text" name="browse_food_heading" class="form-control"
                        placeholder="Ingrese el Título"
                        value="{{ getConfig('browse_food_heading') ?? old('browse_food_heading') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label>Tamaño de Fuente del Título</label>
                    <input type="number" name="browse_heading_font_size" class="form-control" placeholder="Ejemplo: 16"
                        value="{{ getConfig('browse_heading_font_size') ?? old('browse_heading_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label>Familia de Fuente del Título</label>
                    <input type="text" name="browse_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('browse_heading_font_family') ?? old('browse_heading_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label>Color del Título</label>
                    <input type="color" name="browse_heading_color" class="form-control"
                        value="{{ getConfig('browse_heading_color') ?? old('browse_heading_color') }}">
                </div>
            </div>

            {{-- 1 --}}
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_icon_1">Icono del Servicio de Alimentos 1</label>
                    <input type="text" name="browse_food_service_icon_1" class="form-control"
                        placeholder="las la-brush"
                        value="{{ getConfig('browse_food_service_icon_1') ?? old('browse_food_service_icon_1') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_number_1">Número del Servicio de Alimentos 1</label>
                    <input type="number" name="browse_food_service_number_1" class="form-control"
                        placeholder="Ingrese el Número de Usuarios del Servicio"
                        value="{{ getConfig('browse_food_service_number_1') ?? old('browse_food_service_number_1') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_name_1">Nombre del Servicio de Alimentos 1</label>
                    <input type="text" name="browse_food_service_name_1" class="form-control"
                        placeholder="Ingrese el Nombre del Servicio"
                        value="{{ getConfig('browse_food_service_name_1') ?? old('browse_food_service_name_1') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Tamaño de Fuente del Nombre del Servicio 1</label>
                    <input type="number" name="browse_food_service_name_1_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('browse_food_service_name_1_font_size') ?? old('browse_food_service_name_1_font_size') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Familia de Fuente del Nombre del Servicio 1</label>
                    <input type="text" name="browse_food_service_name_1_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('browse_food_service_name_1_font_family') ?? old('browse_food_service_name_1_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Color del Nombre del Servicio 1</label>
                    <input type="color" name="browse_food_service_name_1_color" class="form-control"
                        value="{{ getConfig('browse_food_service_name_1_color') ?? old('browse_food_service_name_1_color') }}">
                </div>
            </div>

            {{-- 2 --}}
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_icon_2">Icono del Servicio de Alimentos 2</label>
                    <input type="text" name="browse_food_service_icon_2" class="form-control"
                        placeholder="las la-pizza-slice"
                        value="{{ getConfig('browse_food_service_icon_2') ?? old('browse_food_service_icon_2') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_number_2">Número del Servicio de Alimentos 2</label>
                    <input type="number" name="browse_food_service_number_2" class="form-control"
                        placeholder="Ingrese el Número de Usuarios del Servicio"
                        value="{{ getConfig('browse_food_service_number_2') ?? old('browse_food_service_number_2') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_name_2">Nombre del Servicio de Alimentos 2</label>
                    <input type="text" name="browse_food_service_name_2" class="form-control"
                        placeholder="Ingrese el Nombre del Servicio"
                        value="{{ getConfig('browse_food_service_name_2') ?? old('browse_food_service_name_2') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Tamaño de Fuente del Nombre del Servicio 2</label>
                    <input type="number" name="browse_food_service_name_2_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('browse_food_service_name_2_font_size') ?? old('browse_food_service_name_2_font_size') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Familia de Fuente del Nombre del Servicio 2</label>
                    <input type="text" name="browse_food_service_name_2_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('browse_food_service_name_2_font_family') ?? old('browse_food_service_name_2_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Color del Nombre del Servicio 2</label>
                    <input type="color" name="browse_food_service_name_2_color" class="form-control"
                        value="{{ getConfig('browse_food_service_name_2_color') ?? old('browse_food_service_name_2_color') }}">
                </div>
            </div>


            {{-- 3 --}}
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_icon_3">Icono del Servicio de Alimentos 3</label>
                    <input type="text" name="browse_food_service_icon_3" class="form-control"
                        placeholder="las la-mug-hot"
                        value="{{ getConfig('browse_food_service_icon_3') ?? old('browse_food_service_icon_3') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_number_3">Número del Servicio de Alimentos 3</label>
                    <input type="number" name="browse_food_service_number_3" class="form-control"
                        placeholder="Ingrese el Número de Usuarios del Servicio"
                        value="{{ getConfig('browse_food_service_number_3') ?? old('browse_food_service_number_3') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="browse_food_service_name_3">Nombre del Servicio de Alimentos 3</label>
                    <input type="text" name="browse_food_service_name_3" class="form-control"
                        placeholder="Ingrese el Nombre del Servicio"
                        value="{{ getConfig('browse_food_service_name_3') ?? old('browse_food_service_name_3') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Tamaño de Fuente del Nombre del Servicio 3</label>
                    <input type="number" name="browse_food_service_name_3_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('browse_food_service_name_3_font_size') ?? old('browse_food_service_name_3_font_size') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Familia de Fuente del Nombre del Servicio 3</label>
                    <input type="text" name="browse_food_service_name_3_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('browse_food_service_name_3_font_family') ?? old('browse_food_service_name_3_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Color del Nombre del Servicio 3</label>
                    <input type="color" name="browse_food_service_name_3_color" class="form-control"
                        value="{{ getConfig('browse_food_service_name_3_color') ?? old('browse_food_service_name_3_color') }}">
                </div>
            </div>


        </div>
    </div>
</div>
