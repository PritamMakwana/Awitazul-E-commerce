<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Pie de Página
        </h4>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_sub_title">Subtítulo del Pie de Página</label>
                    <input type="text" name="footer_sub_title" class="form-control"
                        placeholder="Ingrese el subtítulo del pie de página"
                        value="{{ getConfig('footer_sub_title') ?? old('footer_sub_title') }}">
                </div>
            </div>

            <!-- Add font-size, font-family, and color options for footer_sub_title -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_sub_title_font_size">Tamaño de Fuente del Subtítulo</label>
                    <input type="number" name="footer_sub_title_font_size" class="form-control"
                        placeholder="Ej: 18"
                        value="{{ getConfig('footer_sub_title_font_size') ?? old('footer_sub_title_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="footer_sub_title_font_family">Familia de Fuente del Subtítulo</label>
                    <input type="text" name="footer_sub_title_font_family" class="form-control"
                       placeholder="Ej: Arial"
                        value="{{ getConfig('footer_sub_title_font_family') ?? old('footer_sub_title_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="footer_sub_title_color">Color del Subtítulo</label>
                    <input type="color" name="footer_sub_title_color" class="form-control"
                        value="{{ getConfig('footer_sub_title_color') ?? old('footer_sub_title_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_title">Título del Pie de Página</label>
                    <input type="text" name="footer_title" class="form-control"
                        placeholder="Ingrese el título del pie de página"
                        value="{{ getConfig('footer_title') ?? old('footer_title') }}">
                </div>
            </div>

            <!-- Add font-size, font-family, and color options for footer_title -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_title_font_size">Tamaño de Fuente del Título</label>
                    <input type="number" name="footer_title_font_size" class="form-control"
                        placeholder="Ej: 18"
                        value="{{ getConfig('footer_title_font_size') ?? old('footer_title_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="footer_title_font_family">Familia de Fuente del Título</label>
                    <input type="text" name="footer_title_font_family" class="form-control"
                        placeholder="Ej: Arial"
                        value="{{ getConfig('footer_title_font_family') ?? old('footer_title_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="footer_title_color">Color del Título</label>
                    <input type="color" name="footer_title_color" class="form-control"
                        value="{{ getConfig('footer_title_color') ?? old('footer_title_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_description">Descripción del Pie de Página</label>
                    <textarea name="footer_description" class="form-control" placeholder="Ingrese la descripción del pie de página">{{ getConfig('footer_description') ?? old('footer_description') }}</textarea>
                </div>
            </div>

            <!-- Add font-size, font-family, and color options for footer_description -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="footer_description_font_size">Tamaño de Fuente de la Descripción</label>
                    <input type="number" name="footer_description_font_size" class="form-control"
                        placeholder="Ej: 18"
                        value="{{ getConfig('footer_description_font_size') ?? old('footer_description_font_size') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="footer_description_font_family">Familia de Fuente de la Descripción</label>
                    <input type="text" name="footer_description_font_family" class="form-control"
                        placeholder="Ej: Arial"
                        value="{{ getConfig('footer_description_font_family') ?? old('footer_description_font_family') }}">
                </div>
                <div class="form-group mt-3">
                    <label for="footer_description_color">Color de la Descripción</label>
                    <input type="color" name="footer_description_color" class="form-control"
                        value="{{ getConfig('footer_description_color') ?? old('footer_description_color') }}">
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group mt-3">
                    <label for="footer_text">Texto del Pie de Página</label>
                    <input type="text" name="footer_text" class="form-control"
                        placeholder="© 2024 MegaOne. Hecho con amor por Themesindustry"
                        value="{{ getConfig('footer_text') ?? old('footer_text') }}">
                </div>
            </div>

        </div>
    </div>
</div>
