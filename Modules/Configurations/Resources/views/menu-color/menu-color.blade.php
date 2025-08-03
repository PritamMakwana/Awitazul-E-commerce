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
