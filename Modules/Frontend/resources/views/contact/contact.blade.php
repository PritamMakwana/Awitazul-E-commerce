@extends('frontend::layouts.master')
@push('styles')
    <style>
        .contect-icon,
        .contect-text {
            font-size: 20px !important;
        }
    </style>
@endpush
@section('content')
    <!-- Contact Us Start -->
    <section class="contact-sec" id="contact-sec">

        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-6 contact-description wow slideInLeft" data-wow-delay=".8s">
                    <div class="contact-detail wow fadeInLeft">
                        <div class="ex-detail">
                            <span class="fly-text">{{ __('frontend.contact_us') }}</span>
                            <h4 class="large-heading">
                                <!-- <span class="heading-1">{{ __('frontend.get_in_touch') }}</span> -->
                                <!-- <span class="heading-2">En Contacto</span> -->
                            </h4>
                        </div>
                        <p class="small-text text-center text-md-left">
                            {{-- Lorem ipsum es simplemente texto ficticio de la industria de la impresión y la composición
                            tipográfica. Lorem Ipsum ha sido el estándar de la industria. --}}
                        </p>
                        <div class="row location-details text-center text-md-left">
                            <div class="col-12 col-md-12 country-1">
                                {{-- <h4 class="heading-text text-left">United States</h4> --}}
                                <ul class="mt-5">
                                    <li class="mb-4"><i class="fas fa-mobile-alt contect-icon "></i>
                                        <a class="contect-text" href="tel:{{ getConfig('contact_phone_number') }}"
                                            target="_blank">{{ getConfig('contact_phone_number') }}</a>
                                    </li>
                                    <li class="mb-4">
                                        <i class="fas fa-envelope contect-icon "></i>
                                        <a class="contect-text" href="mailto:{{ getConfig('contact_email') }}"
                                            target="_blank">{{ getConfig('contact_email') }}</a>
                                    </li>
                                    @if (filled(getConfig('whatsapp_number')))
                                        <li class="mb-4">
                                            <i class="fab fa-whatsapp contect-icon "></i>
                                            <a class="contect-text" href="https://wa.me/{{ getConfig('whatsapp_number') }}"
                                                target="_blank">
                                                WhatsApp
                                            </a>
                                        </li>
                                    @endif
                                    <li class="mb-4"><i class="fas fa-map-marker contect-icon "></i>
                                        <a class="contect-text" href="#">3552 Broadway Avenue, New York,
                                            NY 10031</a>
                                    </li>
                                </ul>
                            </div>
                            {{-- <div class="col-12 col-md-6 couuntry-1">
                                <h4 class="heading-text text-left">Australia</h4>
                                <ul>
                                    <li><i class="fas fa-mobile-alt"></i><a href="#">+(34) 609 33 17 54</a></li>
                                    <li><i class="fas fa-envelope"></i><a href="#">email@website.com</a></li>
                                    <li><i class="fas fa-map-marker"></i><a href="#">201 Oak Street 27 Manchester,
                                            USA</a></li>
                                </ul>
                            </div> --}}
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 contact-box text-center text-md-left wow slideInRight" data-wow-delay=".8s">
                    <div class="c-box wow fadeInRight">
                        <h4 class="small-heading">{{ __('frontend.leave_message') }}</h4>

                        <form id="contactForm" class="contact-form" data-submit-url="{{ route('contact.store') }}">
                            @csrf
                            <div class="row my-form">
                                <div class="col-md-12">
                                    <div id="formResult"></div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" id="candidate_fname" name="first_name"
                                        placeholder="{{ __('frontend.first_name') }}" required>
                                    <span class="text-danger error-text first_name_error"></span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" id="candidate_lname" name="last_name"
                                        placeholder="{{ __('frontend.last_name') }}" required>
                                    <span class="text-danger error-text last_name_error"></span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="email" class="form-control" id="user_email" name="email"
                                        placeholder="{{ __('frontend.email') }}" required>
                                    <span class="text-danger error-text email_error"></span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" id="user_subject" name="subject"
                                        placeholder="{{ __('frontend.subject') }}" required>
                                    <span class="text-danger error-text subject_error"></span>
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control" id="user_message" name="message" placeholder="{{ __('frontend.message') }}"
                                        rows="7" required></textarea>
                                    <span class="text-danger error-text message_error"></span>
                                </div>
                                <div class="col-12">
                                    <button id="submitBtn"
                                        class="btn green-color-yellow-gradient-btn user-contact contact_btn" type="submit">
                                        <span id="btnText">{{ __('frontend.send') }}</span>
                                        <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Us End -->
    <!-- 3552 Broadway Avenue, New York, NY 10031 -->
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3019.053918628885!2d-73.95244732430362!3d40.82677933058147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2f6631d23f40d%3A0xb8426965aea5e49a!2s3552%20Broadway%2C%20New%20York%2C%20NY%2010031%2C%20USA!5e0!3m2!1sen!2sin!4v1743077924372!5m2!1sen!2sin"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    <!--Slider Start-->
    <!-- <div class="map-load">
                                                            <div id="map"></div>
                                                        </div> -->
    <!--Slider End-->
@endsection

@push('scripts')
    <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAhrdEzlfpnsnfq4MgU1e1CCsrvVx2d59s"></script> -->
    {{-- <!-- <script src="{{ url('frontend/js/map.js') }}"></script> --> --}}
    <script src="{{ url('frontend/vendor/js/contact_us.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#contactForm").on("submit", function(e) {
                e.preventDefault();

                let form = $(this);
                let submitUrl = form.data("submit-url");
                let submitBtn = $("#submitBtn");
                let btnText = $("#btnText");
                let loadingSpinner = $("#loadingSpinner");

                submitBtn.prop("disabled", true);
                btnText.text("{{ __('frontend.sending') }}");
                loadingSpinner.removeClass("d-none");

                $.ajax({
                    url: submitUrl,
                    method: "POST",
                    data: form.serialize(),
                    beforeSend: function() {
                        $(".error-text").text("");
                    },
                    success: function(response) {
                        if (response.success) {
                            $("#formResult").html(
                                '<div class="alert alert-success">' + response.success +
                                "</div>"
                            );
                            form[0].reset();
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $("." + key + "_error").text(value[0]);
                            });
                        } else {
                            $("#formResult").html(
                                '<div class="alert alert-danger">{{ __('frontend.form_error') }}</div>'
                            );
                        }
                    },
                    complete: function() {
                        submitBtn.prop("disabled", false);
                        btnText.text("{{ __('frontend.send') }}");
                        loadingSpinner.addClass("d-none");
                    }
                });
            });
        });
    </script>
@endpush
