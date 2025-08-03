<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Información SEO de la Página de Inicio
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="home_meta_title">Meta Título de la Página de Inicio</label>
                    <input type="text" name="home_meta_title" class="form-control" placeholder="Ingrese el Meta Título"
                        value="{{ getConfig('home_meta_title') ?? old('home_meta_title') }}">
                </div>
                @if ($errors->has('home_meta_title'))
                    <span class="text-danger">{{ $errors->first('home_meta_title') }}</span>
                @endif
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="home_meta_keywords">Meta Palabras Clave de la Página de Inicio</label>
                    <input type="text" name="home_meta_keywords" class="form-control"
                        placeholder="Ingrese las palabras clave, separadas por comas"
                        value="{{ getConfig('home_meta_keywords') ?? old('home_meta_keywords') }}">
                </div>
                @if ($errors->has('home_meta_keywords'))
                    <span class="text-danger">{{ $errors->first('home_meta_keywords') }}</span>
                @endif
            </div>

            <div class="col-md-12">
                <div class="form-group mt-3">
                    <label for="home_meta_description">Meta Descripción de la Página de Inicio</label>
                    <textarea name="home_meta_description" class="form-control" placeholder="Ingrese la Meta Descripción">{{ getConfig('home_meta_description') ?? old('home_meta_description') }}</textarea>
                </div>
                @if ($errors->has('home_meta_description'))
                    <span class="text-danger">{{ $errors->first('home_meta_description') }}</span>
                @endif
            </div>

        </div>
    </div>
</div>
