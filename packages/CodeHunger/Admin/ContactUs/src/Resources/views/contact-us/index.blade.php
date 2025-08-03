@section('title', 'Contact Us')
@extends('admin.layouts.app')
@section('content')
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3>Contact Us</h3>
            <hr>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">List Of Contact</h5>
                </div>
                <div class="card-body">
                    <table id="contact-us-table" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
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
            $('#contact-us-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.contact-us.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'full_name',
                        name: 'full_name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'subject',
                        name: 'subject'
                    },
                    {
                        data: 'message',
                        name: 'message'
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

        $(document).on('click', '.delete-contact-us', function() {
            const contactId = $(this).data('id');

            Swal.fire({
                    title: "Are you sure?",
                    text: "Once deleted, we will not be able to recover your data...",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        var url = '{{ route('admin.contact-us.delete', ':id') }}';
                        url = url.replace(':id', contactId);

                        $.ajax({
                            type: "GET",
                            url: url,
                            data: {
                                _token: $('meta[name="csrf_token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire(response.message, {
                                    icon: "success",
                                });
                                location.reload();
                            },
                            error: function(response) {
                                Swal.fire(response.responseJSON.message, {
                                    icon: "error",
                                });
                            }
                        });
                    } else {
                        Swal.fire("Operation Cancelled");
                    }
                });
        });
    </script>
@endpush
