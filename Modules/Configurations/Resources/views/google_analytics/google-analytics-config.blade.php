<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Google Analytics
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="google_analytics_id">ID de Google Analytics</label>
                    <input type="text" name="google_analytics_id" class="form-control" placeholder="Ingrese el ID de Google Analytics"
                        value="{{ getConfig('google_analytics_id') ?? old('google_analytics_id') }}">
                </div>
                @if ($errors->has('google_analytics_id'))
                    <span class="text-danger">{{ $errors->first('google_analytics_id') }}</span>
                @endif
            </div>

        </div>
    </div>
</div>
