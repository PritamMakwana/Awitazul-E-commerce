<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Servicios del Pie de Página
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_service_icon_1">Ícono del Servicio 1 del Pie de Página</label>
                    <input type="text" name="footer_service_icon_1" class="form-control" placeholder="lni lni-bulb"
                        value="{{ getConfig('footer_service_icon_1') ?? old('footer_service_icon_1') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_service_description_1">Descripción del Servicio 1 del Pie de Página</label>
                    <textarea name="footer_service_description_1" class="form-control"
                        placeholder="Ingrese la descripción del servicio del pie de página">{{ getConfig('footer_service_description_1') ?? old('footer_service_description_1') }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Tamaño de fuente de la descripción del servicio 1</label>
                    <input type="number" name="footer_service_description_1_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('footer_service_description_1_font_size') ?? old('footer_service_description_1_font_size') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Familia de fuente de la descripción del servicio 1</label>
                    <input type="text" name="footer_service_description_1_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('footer_service_description_1_font_family') ?? old('footer_service_description_1_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Color de la descripción del servicio 1</label>
                    <input type="color" name="footer_service_description_1_color" class="form-control"
                        value="{{ getConfig('footer_service_description_1_color') ?? old('footer_service_description_1_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_service_icon_2">Ícono del Servicio 2 del Pie de Página</label>
                    <input type="text" name="footer_service_icon_2" class="form-control" placeholder="las la-bicycle"
                        value="{{ getConfig('footer_service_icon_2') ?? old('footer_service_icon_2') }}">
                </div>
            </div>


            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_service_description_2">Descripción del Servicio 2 del Pie de Página</label>
                    <textarea name="footer_service_description_2" class="form-control"
                        placeholder="Ingrese la descripción del servicio del pie de página">{{ getConfig('footer_service_description_2') ?? old('footer_service_description_2') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Tamaño de fuente de la descripción del servicio 2</label>
                    <input type="number" name="footer_service_description_2_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('footer_service_description_2_font_size') ?? old('footer_service_description_2_font_size') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Familia de fuente de la descripción del servicio 2</label>
                    <input type="text" name="footer_service_description_2_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('footer_service_description_2_font_family') ?? old('footer_service_description_2_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Color de la descripción del servicio 2</label>
                    <input type="color" name="footer_service_description_2_color" class="form-control"
                        value="{{ getConfig('footer_service_description_2_color') ?? old('footer_service_description_2_color') }}">
                </div>
            </div>


            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_service_icon_3">Ícono del Servicio 3 del Pie de Página</label>
                    <input type="text" name="footer_service_icon_3" class="form-control" placeholder="lni lni-heart"
                        value="{{ getConfig('footer_service_icon_3') ?? old('footer_service_icon_3') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_service_description_3">Descripción del Servicio 3 del Pie de Página</label>
                    <textarea name="footer_service_description_3" class="form-control"
                        placeholder="Ingrese la descripción del servicio del pie de página">{{ getConfig('footer_service_description_3') ?? old('footer_service_description_3') }}</textarea>
                </div>
            </div>


            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Tamaño de fuente de la descripción del servicio 3</label>
                    <input type="number" name="footer_service_description_3_font_size" class="form-control"
                        placeholder="Ejemplo: 16"
                        value="{{ getConfig('footer_service_description_3_font_size') ?? old('footer_service_description_3_font_size') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Familia de fuente de la descripción del servicio 3</label>
                    <input type="text" name="footer_service_description_3_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('footer_service_description_3_font_family') ?? old('footer_service_description_3_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>Color de la descripción del servicio 3</label>
                    <input type="color" name="footer_service_description_3_color" class="form-control"
                        value="{{ getConfig('footer_service_description_3_color') ?? old('footer_service_description_3_color') }}">
                </div>
            </div>

        </div>
    </div>
</div>
