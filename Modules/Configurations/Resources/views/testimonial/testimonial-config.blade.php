<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Testimonio
        </h4>
        <div class="row">

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="testimonial_background_image">Imagen de Fondo del Testimonio 
                    <br>
                    <small class="text-muted">Tamaño recomendado para cada imagen: 1500px x 500px</small></label>
                    <span class="font-weight-bold" data-toggle="tooltip" data-placement="top"
                        title="Esta imagen se mostrará como imagen de fondo del testimonio">
                        <i class="fas fa-question-circle"></i>
                    </span>
                    <input type="file" name="testimonial_background_image" class="form-control mb-3">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    @if (getConfig('testimonial_background_image') != '')
                        <img src="{{ getConfig('testimonial_background_image') }}" class="mt-4" height="50"
                            width="50" />
                    @endif
                    @if ($errors->has('testimonial_background_image'))
                        <span class="text-danger">{{ $errors->first('testimonial_background_image') }}</span>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
