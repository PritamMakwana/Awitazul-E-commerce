@extends('admin.layouts.app')
@section('title', getConfig('config_app_name') ?? '')
@section('auth')
    <section class="vh-100">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card br-1">
                        <div class="row g-0">
                            <div class="col-md-6 col-lg-5 d-none d-md-block">

                                <img src="{!! !empty(getConfig('config_login_image')) ? getConfig('config_login_image') : url('images/login/login.jpg') !!}" alt="Formulario de inicio de sesión"
                                    class="img-fluid br-all" />

                            </div>
                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <div class="d-flex align-items-center mb-3 pb-1">
                                        <i class="fas fa-cubes fa-2x me-3 cube-color"></i>

                                        <span class="h1 fw-bold mb-0">Abanicoytu Admin</span>

                                    </div>
                                    <h5 class="fw-normal mb-3 pb-3 ls-1">
                                        Inicie sesión en su cuenta
                                    </h5>
                                    <div class="form-outline mb-4">
                                        <label class="form-label" for="form2Example17">Dirección de correo
                                            electrónico</label>
                                        <input type="email" placeholder="Ingrese la dirección de correo electrónico"
                                            id="email" type="email" class="form-control form-control-lg emailBox"
                                            name="email" required autocomplete="email" autofocus />
                                        <small id="emailHelp" class="form-text text-muted">Nota: El OTP tarda de 50 a 60
                                            segundos en llegar</small>
                                        @error('errorMessage')
                                            <span class="invalid-feedback-login" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="pt-1 mb-4">

                                        <button disabled class="btn btn-primary btn-lg btn-block send-otp" type="button">
                                            Enviar OTP
                                        </button>
                                    </div>
                                    <div id="otpForm" class="otpForm" style="display: none">
                                        <div class="form-outline mb-4">
                                            <label class="form-label" for="form2Example27">OTP</label>
                                            <input class="form-control form-control-lg @error('otp') is-invalid @enderror"
                                                type="text" placeholder="Ingrese el OTP enviado a su correo electrónico"
                                                name="otp" id="otp" required />
                                            @error('otp')
                                                <span class="invalid-feedback-login" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="pt-1 mb-4">
                                            <button class="btn btn-primary btn-lg btn-block verify-otp" type="button">
                                                Iniciar sesión
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        localStorage.clear();
        $("body").on("change", ".emailBox", function(e) {
            $('.send-otp').attr('disabled', false);
        });
        $(document).on("click", ".send-otp", function() {
            $('.send-otp').attr('disabled', true);
            var email = document.getElementById("email").value;
            var url = "{{ route('sendOtp') }}";
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                },
                success: function(data) {
                    window.notyf.open({
                        type: "default",
                        message: data,
                        duration: 10000,
                        ripple: true,
                        dismissible: false,
                        position: {
                            x: "right",
                            y: "top",
                        },
                    });
                    $('#otpForm').css('display', 'block');
                    $('.send-otp').attr('disabled', false);
                },
                error: function(data) {
                    console.log(data);
                    window.notyf.open({
                        type: "danger",
                        message: data.responseText,
                        duration: 10000,
                        ripple: true,
                        dismissible: false,
                        position: {
                            x: "right",
                            y: "top",
                        },
                    });
                    $('.send-otp').attr('disabled', false);
                },
            });
        });
        $(document).on("click", ".verify-otp", function() {
            $('.verify-otp').attr('disabled', true);
            var email = document.getElementById("email").value;
            var otp = document.getElementById("otp").value;
            var url = "{{ route('verifyOtp') }}";
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    otp: otp,
                },
                success: function(data) {
                    window.notyf.open({
                        type: "default",
                        message: 'Inicio de sesión exitoso',
                        duration: 10000,
                        ripple: true,
                        dismissible: false,
                        position: {
                            x: "right",
                            y: "top",
                        },
                    });
                    window.location.replace(data.redirection);
                    $('.verify-otp').attr('disabled', false);
                },
                error: function(data) {
                    console.log(data);
                    window.notyf.open({
                        type: "danger",
                        message: data.responseText,
                        duration: 10000,
                        ripple: true,
                        dismissible: false,
                        position: {
                            x: "right",
                            y: "top",
                        },
                    });
                    $('.verify-otp').attr('disabled', false);
                },
            });
        });
    </script>
@endpush
