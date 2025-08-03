@extends('frontend::layouts.master')
@section('content')
    <section class="contact-sec" id="contact-sec">
        <div class="container">
            <div class="p-4" id="quizCard" style="max-width: 600px; margin: 0 auto; border-radius: 15px;">
                <div class="text-center">
                    <h4 id="quizTitle" class="mb-4 font-weight-bold"></h4>
                    <div id="quizContent">
                    </div>
                    <div class="progress mt-4" style="height: 8px; display: none;" id="quizProgress">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let quizData = {
                answer_1: '',
                answer_2: '',
                answer_3: '',
                link: '',
            };

            function updateProgress(percent) {
                $('#quizProgress').show();
                $('.progress-bar').css('width', percent + '%');
            }

            renderQuestion1();

            function renderQuestion1() {
                updateProgress(25);
                $('#quizTitle').html("1. {{ __('frontend.quiz_page_2_ques_1') }}");
                $('#quizContent').html(`
                <div class="quiz-options">
                    <button class="btn option-btn-color btn-block mb-3 p-3" data-answer="Comprada">
                        <i class="fas fa-arrow-right" style="margin-right:3%;"></i> {{ __('frontend.quiz_page_2_ques_1_ans_1') }}
                    </button>
                    <button class="btn option-btn-color btn-block mb-3 p-3" data-answer="Filtrada o del grifo">
                        <i class="fas fa-arrow-right" style="margin-right:3%;"></i> {{ __('frontend.quiz_page_2_ques_1_ans_2') }}
                    </button>
                </div>
            `);
            }

            function renderQuestion2() {
                updateProgress(50);
                $('#quizTitle').html(
                    "2. {{ __('frontend.quiz_page_2_ques_2') }}");
                $('#quizContent').html(`
                    <div class="quiz-options">
                        <button class="btn option-btn-color btn-block mb-3 p-3 option-btn" data-answer="Mal sabor">
                            <i class="fas fa-arrow-right" style="margin-right:3%;"></i> {{ __('frontend.quiz_page_2_ques_2_ans_1') }}
                        </button>
                        <button class="btn option-btn-color btn-block mb-3 p-3 option-btn" data-answer="Mal olor">
                            <i class="fas fa-arrow-right" style="margin-right:3%;"></i> {{ __('frontend.quiz_page_2_ques_2_ans_2') }}
                        </button>
                        <button class="btn option-btn-color btn-block p-3 option-btn" data-answer="Color turbio">
                            <i class="fas fa-arrow-right" style="margin-right:3%;"></i> {{ __('frontend.quiz_page_2_ques_2_ans_3') }}
                        </button>
                    </div>
                    <button class="btn back-option-btn-color mt-3" id="backToQ1"><i class="fas fa-arrow-left mr-2"></i> {{ __('frontend.quiz_back') }}</button>
                `);
            }

            function renderQuestion3() {
                updateProgress(75);
                $('#quizTitle').html("3.{{ __('frontend.quiz_page_3_ques_3') }}");
                $('#quizContent').html(`
                 <p class="mb-3">{{ __('frontend.quiz_page_3_ques_3_mess') }}</p>
                    <div class="form-group">
                         <textarea class="form-control mb-4 " id="cityInput" placeholder="{{ __('frontend.quiz_page_3_ans_place') }}" style="height: 100px; font-size: 18px;" ></textarea>
                    </div>
                    <button class="btn back-option-btn-color mb-1" style="height: 46px;" id="backToPrev"><i class="fas fa-arrow-left mr-2"></i> {{ __('frontend.quiz_back') }}</button>
                    <button class="btn-lg px-5 btn green-color-yellow-gradient-btn mb-1" style="font-size: 17px;" id="submitQuizBtn">
                    <span><span id="btnText">{{ __('frontend.quiz_page_3_ques_3_btn') }} <i class="fas fa-check ml-2"></i> </span></span>
                    <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none"></span>
                    </button>
                `);
            }

            function renderThankYou() {
                updateProgress(100);
                $('#quizTitle').html(" {{ __('frontend.quiz_page_4_title') }}");
                $('#quizContent').html(`
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle mr-2"></i> {{ __('frontend.quiz_page_4_success_alert') }}
        </div>
        <div class="mb-4">
            <h5 class="font-weight-bold">{{ __('frontend.quiz_page_4_subtitle') }}</h5>
            <a href="${quizData.link}" target="_blank" class="btn-lg px-5 btn green-color-yellow-gradient-btn mt-3">{{ __('frontend.quiz_page_4_link_btn') }} <i class="fas fa-external-link-alt ml-2"></i></a>
        </div>
        <p class="text-muted">{{ __('frontend.quiz_page_4_message') }}</p>
    `);
            }


            // Handle Question 1
            $('#quizContent').on('click', '[data-answer]', function() {
                const answer1 = $(this).data('answer');
                quizData.answer_1 = answer1;

                if (answer1 === 'Comprada') {
                    quizData.link =
                        'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico';
                    renderQuestion3();
                } else {
                    renderQuestion2();
                }
            });

            // Handle Question 2
            $('#quizContent').on('click',
                '[data-answer="Mal sabor"], [data-answer="Mal olor"], [data-answer="Color turbio"]',
                function() {
                    const answer2 = $(this).data('answer');
                    quizData.answer_2 = answer2;

                    if (answer2 == 'Mal sabor') {
                        quizData.link = 'https://awitazul.com/category/sistemas-de-purificacion-de-agua';
                    } else if (answer2 == 'Mal olor') {
                        quizData.link =
                            'https://awitazul.com/product/filtro-sobre-el-fregadero-para-uso-domestico';
                    } else if (answer2 == 'Color turbio') {
                        quizData.link = 'https://awitazul.com/product/filtro-debajo-del-fregadero-uc45';
                    }
                    renderQuestion3();
                });

            // Handle Question 3 submission
            $('#quizContent').on('click', '#submitQuizBtn', function() {
                const answer3 = $('#cityInput').val().trim();
                if (answer3 === '') {
                    $('#cityInput').addClass('is-invalid');
                    return;
                }

                quizData.answer_3 = answer3;

                let submitBtn = $("#submitQuizBtn");
                let btnText = $("#btnText");
                let loadingSpinner = $("#loadingSpinner");

                submitBtn.prop("disabled", true);
                btnText.text("{{ __('frontend.quiz_page_3_ques_3_loading') }}");
                loadingSpinner.removeClass("d-none");

                $.ajax({
                    url: '{{ route('quiz.store') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        answer_1: quizData.answer_1,
                        answer_2: quizData.answer_2,
                        answer_3: quizData.answer_3,
                        link: quizData.link,
                    },
                    success: function() {
                        renderThankYou();
                    },
                    error: function() {
                        alert('Something went wrong. Please try again.');
                    },
                    complete: function() {
                        submitBtn.prop("disabled", false);
                        btnText.text(`{{ __('frontend.quiz_page_3_ques_3_btn') }}`);
                        loadingSpinner.addClass("d-none");
                    }
                });
            });

            // Back button handlers
            $('#quizContent').on('click', '#backToZip', function() {
                updateProgress(0);
                $('#quizTitle').text("Enter your ZIP code");
                $('#quizContent').html(`
                    <input type="text" class="form-control mb-4 text-center" id="zipcodeInput" placeholder="e.g. 12345" style="height: 50px; font-size: 18px;">
                    <button class="btn btn-primary btn-lg px-5" id="startQuizBtn">Continue <i class="fas fa-arrow-right ml-2"></i></button>
                `);
                $('#zipcodeInput').val(quizData.zipcode);
            });

            $('#quizContent').on('click', '#backToQ1', function() {
                renderQuestion1();
            });

            $('#quizContent').on('click', '#backToPrev', function() {
                if (quizData.answer_1 === 'Comprada') {
                    renderQuestion1();
                } else {
                    renderQuestion2();
                }
            });

            // Remove invalid class when typing
            $('#quizContent').on('input', '#zipcodeInput, #cityInput', function() {
                $(this).removeClass('is-invalid');
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        .quiz-options .option-quiz {
            transition: all 0.3s ease;
            text-align: left;
            border-radius: 8px;
            font-size: 16px;
        }

        .quiz-options .option-quiz:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        #quizCard {
            transition: all 0.3s ease;
        }

        .option-btn-color {
            color: {{ getConfig('website_color', '#0339AD') }};
            background-color: {{ getConfig('website_color_text', 'white') }};
        }

        .option-btn-color:hover {
            background-color: {{ getConfig('website_color', '#0339AD') }};
            color: {{ getConfig('website_color_text', 'white') }};
        }

        .back-option-btn-color {
            background-color: {{ getConfig('website_color', '#0339AD') }};
            color: {{ getConfig('website_color_text', 'white') }};
            border: 1px solid {{ getConfig('website_color_text', '#0339AD') }};
            border-radius: 0px;
        }

        .back-option-btn-color:hover {
            color: {{ getConfig('website_color', '#0339AD') }};
            background-color: {{ getConfig('website_color_text', 'white') }};
            border: 1px solid {{ getConfig('website_color', '#0339AD') }};
            border-radius: 0px;
        }
    </style>
@endpush
