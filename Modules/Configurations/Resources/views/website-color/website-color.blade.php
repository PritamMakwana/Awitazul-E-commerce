<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Color del Sitio Web
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="website_color">Color del Sitio Web</label>
                    <input type="color" name="website_color" class="form-control"
                        value="{{ getConfig('website_color') ?? old('website_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="website_color_text">Texto del Color del Sitio Web</label>
                    <input type="color" name="website_color_text" class="form-control"
                        value="{{ getConfig('website_color_text') ?? old('website_color_text') }}">
                </div>
            </div>

        </div>
    </div>
</div>
