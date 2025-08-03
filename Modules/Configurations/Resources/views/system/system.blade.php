<div class="card main-card mb-3">
    <div class="card-body">
        {{-- <h4 class="card-title">
            Application Critical Settings
        </h4> --}}
        {{-- <div class="row">
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="attendance_year">Attendance Year</label>
                    <input type="text" name="attendance_year" class="form-control"
                        value="{{ getConfig('attendance_year') ?? old('attendance_year') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label for="certificate_default_year">Default Certificate Select Year</label>
                    <input type="text" name="certificate_default_year" class="form-control"
                        value="{{ getConfig('certificate_default_year') ?? old('certificate_default_year') }}">
                </div>
            </div>
        </div> --}}
        <button type="submit" class="btn btn-primary mb-2 mt-2 float-end">{{ __('global-lang.save') }}</button>
    </div>
</div>
