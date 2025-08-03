<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Contact Details
        </h4>
        <div class="row">

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="contact_email">Contact Email</label>
                    <input type="text" name="contact_email" class="form-control" placeholder="Enter Contact Email"
                        value="{{ getConfig('contact_email') ?? old('contact_email') }}">
                </div>
                @if ($errors->has('contact_email'))
                    <span class="text-danger">{{ $errors->first('contact_email') }}</span>
                @endif
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="contact_phone_number">Contact Phone Number</label>
                    <input type="number" name="contact_phone_number" class="form-control"
                        placeholder="Enter Contact Phone Number"
                        value="{{ getConfig('contact_phone_number') ?? old('contact_phone_number') }}">
                </div>
                @if ($errors->has('contact_phone_number'))
                    <span class="text-danger">{{ $errors->first('contact_phone_number') }}</span>
                @endif
            </div>

        </div>
    </div>
</div>
