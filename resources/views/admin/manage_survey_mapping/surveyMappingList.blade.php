@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                <strong>Success!</strong> {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                <strong>Error!</strong> {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="card">
            <h5 class="card-header">Manage Payment UTR</h5>
            <div class="card-body">
                <form method="POST" action="{{ url('admin/mapsurveytouser') }}">
                    @csrf
                    <div class="row g-6">

                        <div class="col-md-3">
                            <input type="text" name="mobile_email" value="{{ old('mobile_email') }}" id="mobile_email"
                                placeholder="Search Mobile/Email" class="form-control" />
                            <span class="messages" id="mobile_email_error">
                            </span>
                        </div>

                        <div class="col-md-3 select2-primary">
                            <button type="button" id="mobile_email_search"
                                class="btn btn-sm btn-primary me-4">Search</button>
                            {{-- <input class="btn btn-sm btn-label-primary" type="button" id="mobile_email_search" value="Search"> --}}
                            <button type="button" id="btnFiterClear" class="btn btn-sm btn-label-secondary">Clear Search
                            </button>
                        </div>

                    </div>
                    <br>

                    <div class="row g-6">
                        <div class="col-md-6 select2-primary">

                            <select name="survey_id" id="survey_id" class="select2 form-select survey_id">
                                <option value="">Select Survey</option>
                                @foreach ($surveys as $survey)
                                    @if (old('survey_id') == $survey->survey_id)
                                        <option value="{{ $survey->survey_id }}" selected>{{ $survey->survey_name }}
                                        </option>
                                    @else
                                        <option value="{{ $survey->survey_id }}">{{ $survey->survey_name }}</option>
                                    @endif
                                @endforeach
                            </select>

                            @error('survey_id')
                                <span class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <br>

                    <div class="row g-6">

                        <div class="col-md-3">
                            <label class="form-label">Name<font color="red"> *</font></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="form-control" autocomplete="off" />
                            @error('name')
                                <span class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Amount<font color="red"> *</font></label>
                            <input type="text" name="amount" id="amount" value="{{ old('amount') }}"
                                class="form-control" autocomplete="off" />
                            @error('amount')
                                <span class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Password<font color="red"> *</font></label>
                            <input type="text" name="password" id="password" value="{{ old('password') }}"
                                class="form-control" autocomplete="off" />
                            @error('password')
                                <span class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="pt-6 col-12 text-center">
                            <button type="submit" class="btn btn-primary waves-effect waves-light"
                                value="Submit">Submit</button>
                        </div>
                    </div>
                </form>


                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="surveymap">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Doctor Name</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Survey Name</th>
                                <th>Survey Status</th>
                                <th>Amount</th>
                                <th>UTR</th>
                                <th>Payment Date</th>
                                <th>Payment Approval</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection

@section('custom_css')
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('backend/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet"
        href="{{ asset('backend/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
@endsection

@section('custom_js')
    <script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script type="text/javascript">
        function isNum(v) {
            //    return /\d/.test(v);
            return /^\d+$/.test(v);
        }

        $(function() {
            jQuery.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            var survey_list = $('#surveymap').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('dataTableData') }}",
                    data: function(d) {
                        d.keyword = $('input[type=search]').val();
                        if (isNum($('#mobile_email').val())) {
                            d.mobile = $('#mobile_email').val();
                        } else {
                            d.email = $('#mobile_email').val();
                        }
                    }
                },
                columns: [{
                        data: 'user_id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'user_id',
                        name: 'user_id'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'survey_id',
                        name: 'survey_id'
                    },
                    {
                        data: 'survey_status',
                        name: 'survey_status'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'utr',
                        name: 'utr'
                    },
                    {
                        data: 'payment_date',
                        name: 'payment_date'
                    },
                    {
                        data: 'payment_approved',
                        render: function(data, type, row, meta) {
                            return (data == 1) ? 'Yes' : 'No';
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            // var survey_list = jQuery('#surveymap').DataTable({
            //     "processing": true,
            //     "serverSide": true,
            //     "serverSide": true,
            //     ajax: {
            //         url: "{{ url('/admin/mapsurvey-datatable-data') }}",
            //         data: function(d) {
            //             d.keyword = jQuery('input[type=search]').val();
            //             if (isNum($('#mobile_email').val())) {
            //                 d.mobile = $('#mobile_email').val();
            //             } else {
            //                 d.email = $('#mobile_email').val();
            //             }
            //         }
            //     },
            //     columns: [{
            //             data: 'user_id',
            //             render: function(data, type, row, meta) {
            //                 return meta.row + meta.settings._iDisplayStart + 1;
            //             }
            //         },
            //         {
            //             data: 'user_id',
            //             name: 'user_id'
            //         },
            //         {
            //             data: 'mobile',
            //             name: 'mobile'
            //         },
            //         {
            //             data: 'email',
            //             name: 'email'
            //         },
            //         {
            //             data: 'survey_id',
            //             name: 'survey_id'
            //         },
            //         {
            //             data: 'survey_status',
            //             name: 'survey_status'
            //         },
            //         {
            //             data: 'amount',
            //             name: 'amount'
            //         },
            //         {
            //             data: 'utr',
            //             name: 'utr'
            //         },
            //         {
            //             data: 'payment_date',
            //             name: 'payment_date'
            //         },
            //         {
            //             data: 'payment_approved',
            //             render: function(data, type, row, meta) {
            //                 return (data == 1) ? 'Yes' : 'No';
            //             }
            //         },
            //         {
            //             data: 'action',
            //             name: 'action',
            //             orderable: false,
            //             searchable: false
            //         },

            //     ]
            // });


            $(document).on("click", "button.add_alert", function() {
                if (confirm("Are you sure, want to add UTR?"))
                    $(this).parent().submit();
            });


            $('#btnFiterClear').on('click', function() {

                if ($('#mobile_email').val() != '') {

                    $('span.mobile_email_error').html("");

                } else {

                    $('span.mobile_email_error').html("The field is required.");

                }

                $('#mobile_email').val("");
                $('#name').val("");
                $('#amount').val("");
                $('#password').val("");
                survey_list.search('').columns().search('').draw();
            });

            function clearAutofillValues(data = null) {
                if (data === undefined) data = "";

                if (data == "" || $('#mobile_email').val() == "") {

                    $('#name').val("");
                    $('#amount').val("");
                    $('#password').val("");
                }
            }


            $('#mobile_email_search').on('click', function() {

                survey_list.draw();
                $.ajax({
                    url: "{{ route('getUser') }}",
                    type: 'POST',
                    data: JSON.stringify({
                        mobile_email: $('#mobile_email').val()
                    }),
                    success: function(data) {
                        if (data != "") {
                            data = $.parseJSON(data);
                            $('#name').val(data.name);
                            // $('#email').val(data.email);
                        }
                        clearAutofillValues(data);
                    }
                });

            });

            $('#mobile_email').keyup(function() {
                if (isNum($('#mobile_email').val())) {
                    if ($('#mobile_email').val().length != 10) {
                        clearAutofillValues();
                    }
                }
                $('#mobile_email').val($('#mobile_email').val().replace(/ /g, ''));
            });

            jQuery(document).on("click", "button.survey_map_delete", function() {
                if (confirm("Are you sure, want to delete?"))
                    jQuery(this).parent().submit();
            });


        });
    </script>
@endsection
