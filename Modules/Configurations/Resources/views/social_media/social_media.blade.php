<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Redes Sociales
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="facebook_link">Enlace de Facebook</label>
                    <input type="text" name="facebook_link" class="form-control"
                        placeholder="Ingrese el enlace de Facebook"
                        value="{{ getConfig('facebook_link') ?? old('facebook_link') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="twitter_link">Enlace de Twitter</label>
                    <input type="text" name="twitter_link" class="form-control"
                        placeholder="Ingrese el enlace de Twitter"
                        value="{{ getConfig('twitter_link') ?? old('twitter_link') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="linkedin_link">Enlace de Linkedin</label>
                    <input type="text" name="linkedin_link" class="form-control"
                        placeholder="Ingrese el enlace de Linkedin"
                        value="{{ getConfig('linkedin_link') ?? old('linkedin_link') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="instagram_link">Enlace de Instagram</label>
                    <input type="text" name="instagram_link" class="form-control"
                        placeholder="Ingrese el enlace de Instagram"
                        value="{{ getConfig('instagram_link') ?? old('instagram_link') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="google_plus_gmail">Gmail de Google Plus</label>
                    <input type="text" name="google_plus_gmail" class="form-control"
                        placeholder="Ingrese el enlace de Gmail de Google Plus"
                        value="{{ getConfig('google_plus_gmail') ?? old('google_plus_gmail') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="whatsapp_number">Número de Whatsapp</label>
                    <input type="text" name="whatsapp_number" class="form-control"
                        placeholder="Ingrese el número de Whatsapp"
                        value="{{ getConfig('whatsapp_number') ?? old('whatsapp_number') }}">
                </div>
            </div>

        </div>
    </div>
</div>
