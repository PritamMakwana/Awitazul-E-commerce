@extends('admin.layouts.app')
@section('title', 'configurations')
@section('content')
    <div class="app-main__inner">
        <div class="row mb-2 mb-xl-3">
            <div class="col-auto d-none d-sm-block">
                <h3>Configurations - Contact Details </h3>
                <hr>
            </div>
        </div>
        <form action="{{ route('configurations.seo.set') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">

                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <h4 class="card-title">
                                Contact Details
                            </h4>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="contact_email">Contact Email</label>
                                        <input type="text" name="contact_email" class="form-control"
                                            placeholder="Enter Contact Email"
                                            value="{{ getConfig('contact_email') ?? old('contact_email') }}">
                                    </div>
                                    @if ($errors->has('contact_email'))
                                        <span class="text-danger">{{ $errors->first('contact_email') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="contact_phone_number">Contact Phone Number</label>
                                        <input type="text" name="contact_phone_number" class="form-control"
                                            placeholder="Enter Contact Phone Number"
                                            value="{{ getConfig('contact_phone_number') ?? old('contact_phone_number') }}">
                                    </div>
                                    @if ($errors->has('contact_phone_number'))
                                        <span class="text-danger">{{ $errors->first('contact_phone_number') }}</span>
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mt-3">
                                        <label for="whatsapp_number">Whatsapp Number</label>
                                        <input type="number" name="whatsapp_number" class="form-control"
                                            placeholder="Enter Whatsapp Number"
                                            value="{{ getConfig('whatsapp_number') ?? old('whatsapp_number') }}">
                                    </div>
                                    @if ($errors->has('whatsapp_number'))
                                        <span class="text-danger">{{ $errors->first('whatsapp_number') }}</span>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="card main-card mb-3">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary my-2 col-md-1">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
