@section('title', 'Quiz')
@extends('admin.layouts.app')

@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Quiz List</h3>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">All Quizzes</h5>
                </div>
                <div class="card-body">
                    <table id="quiz-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Zipcode</th>
                                <th>Question 1</th>
                                <th>Answer 1</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#quiz-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.quiz.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'zipcode',
                        name: 'zipcode'
                    },
                    {
                        data: 'question_1',
                        name: 'question_1'
                    },
                    {
                        data: 'answer_1',
                        name: 'answer_1'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        $(document).on('click', '.delete-quiz', function() {
            const quizId = $(this).data('id');

            Swal.fire({
                title: "Are you sure?",
                text: "Once deleted, this quiz cannot be recovered!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = '{{ route('admin.quiz.delete', ':id') }}';
                    url = url.replace(':id', quizId);

                    $.ajax({
                        type: "GET",
                        url: url,
                        success: function(response) {
                            Swal.fire(response.message, '', 'success');
                            $('#quiz-table').DataTable().ajax.reload();
                        },
                        error: function(response) {
                            Swal.fire("Error", response.responseJSON.message, "error");
                        }
                    });
                }
            });
        });
    </script>
@endpush
