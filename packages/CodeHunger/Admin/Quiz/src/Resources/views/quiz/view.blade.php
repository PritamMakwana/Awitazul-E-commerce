@extends('admin.layouts.app')

@section('title', 'View Quiz')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto">
            <h3>View Quiz</h3>
            <hr>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.quiz.index') }}" class="btn btn-primary">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Zipcode : {{ $quiz->zipcode }}</label>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Q1 . {{ $quiz->question_1 }}</label>
                </div>
                <div class="col-md-12">
                    <label class="form-label">-> {{ $quiz->answer_1 }}</label>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Q2 . {{ $quiz->question_2 }}</label>
                </div>
                <div class="col-md-12">
                    <label class="form-label">-> {{ $quiz->answer_2 }}</label>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Q3 . {{ $quiz->question_3 }}</label>
                </div>
                <div class="col-md-12">
                    <label class="form-label">-> {{ $quiz->answer_3 }}</label>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Recommended Product  : <a href="{{ $quiz->link }}">{{ $quiz->link }}</a></label>
                </div>

            </div>
        </div>
    </div>
@endsection
