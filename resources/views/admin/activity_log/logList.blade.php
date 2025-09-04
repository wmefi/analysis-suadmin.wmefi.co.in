@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <h5 class="card-header">Dr Survey IPs</h5>

            <div class="card-body">


                <form class="form-horizontal row-fluid" id="filterForm">

                    @csrf

                    <div class="card-block">

                        <div class="row">

                            <div class="col-sm-3">

                                <div class="form-group row">

                                    <div class="col-sm-12">

                                        <label class="block">Start Date<font color="red"> *</font></label>

                                    </div>

                                    <div class="col-sm-12">

                                        <input type="date" id="start_date" name="start_date" class="form-control"
                                            value="{{ old('start_date') }}">

                                        <span class="text-danger error_start_date"></span>

                                    </div>

                                </div>

                            </div>

                            <div class="col-sm-3">

                                <div class="form-group row">

                                    <div class="col-sm-12">

                                        <label class="block">End Date<font color="red"> *</font></label>

                                    </div>

                                    <div class="col-sm-12">

                                        <input type="date" id="end_date" name="end_date" class="form-control"
                                            value="{{ old('end_date') }}">

                                        <span class="text-danger error_end_date"></span>

                                    </div>

                                </div>

                            </div>

                            <div class="col-sm-3">

                                <div class="form-group row">

                                    <div class="col-sm-12">

                                        <label class="block">Survey Name<font color="red"> *</font></label>

                                    </div>

                                    <div class="col-sm-12">

                                        <select name="survey_id" id="survey_id" tabindex="-1" aria-hidden="true"
                                            class="select2 form-control">

                                            <option value="">Select Survey</option>

                                            @foreach ($surveys as $survey)
                                                @if (old('survey_id') == $survey->survey_id)
                                                    <option value="{{ $survey->survey_id }}" selected>
                                                        {{ $survey->survey_name }}</option>
                                                @else
                                                    <option value="{{ $survey->survey_id }}">{{ $survey->survey_name }}
                                                    </option>
                                                @endif
                                            @endforeach

                                        </select>

                                        <span class="text-danger error_survey_id"></span>

                                    </div>

                                </div>

                            </div>

                            <div class="col-sm-3">

                                <div class="form-group row">

                                    <div class="col-sm-12">

                                        <label class="block">Doctor Name<font color="red"> </font></label>

                                    </div>

                                    <div class="col-sm-12">

                                        <select name="doctor_name" id="doctor_name"
                                            class="doctor_name select2 form-control">

                                            <option value="">Select Doctor Name</option>

                                            @foreach ($doctors as $doctor)
                                                @if (old('doctor_name') == $doctor->id)
                                                    <option value="{{ $doctor->id }}" selected>{{ $doctor->name }}
                                                    </option>
                                                @else
                                                    <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                                @endif
                                            @endforeach

                                        </select>

                                        <span class="text-danger error_doctor_name"></span>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <br><br>

                        <div class="row">
                            <div class="col-sm-4">
                            </div>

                            <div class="col-sm-4">

                                <center><button type="button" class="btn btn-primary" value="Submit"
                                        id="filterBtn">Submit</button></center><br>

                            </div>
                        </div>

                        <div class="table-responsive text-nowrap">
                            <table class="table" id="log_listing">
                                <thead>
                                    <tr>
                                        <th>Doctor Name</th>
                                        <th>IP Address</th>
                                        <th>Survey Name</th>
                                        <th>Survey Status</th>

                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>

                    </div>

                </form>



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

    {{-- Update CDN links to latest versions: --}}
    <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.min.js"></script>

    <script>
        $(document).ready(function() {


            $('#filterBtn').on('click', function() {

                var startDate = new Date($('#start_date').val());
                var endDate = new Date($('#end_date').val());

                if ($('#start_date').val() == '' && $('#end_date').val() == '' && $('#survey_id').val() ==
                    '') {

                    $('span.error_start_date').html("The Start Date field is required.");

                    $('span.error_end_date').html("The End Date field is required.");

                    $('span.error_survey_id').html("The Survey Name field is required.");



                } else {

                    // Compare start_date and end_date
                    if (endDate < startDate) {
                        $('span.error_end_date').html("End Date must be greater than or equal to Start Date.");
                        return false;
                    }
                    else
                    {
                        $('span.error_end_date').html("");
                    }

                    if ($('#start_date').val() != '') {

                        $('span.error_start_date').html("");

                    } else {

                        $('span.error_start_date').html("The Start Date field is required.");

                    }



                    if ($('#end_date').val() != '') {

                        $('span.error_end_date').html("");

                    } else {

                        $('span.error_end_date').html("The End Date field is required.");

                    }



                    if ($('#start_date').val() != '' && $('#end_date').val() != '' && $('#survey_id').val() == '') {



                        $('span.error_survey_id').html("The Survey Name field is required.");

                    }



                    if ($('#start_date').val() != '' && $('#end_date').val() != '' && $('#survey_id')
                        .val() != '') {

                        $('span.error_survey_id').html("");


                    }



                    $('#log_listing').DataTable().destroy();



                    var user_list = $('#log_listing').DataTable({

                        processing: true,

                        serverSide: true,

                        responsive: true,

                        ajax: {

                            url: "{{ url('/admin/filter-doctors-datatable-data') }}",

                            data: function(d){
                                d.keyword = $('input[type=search]').val();
                                d.start_date= $('#start_date').val();

                                d.end_date= $('#end_date').val();

                                d.survey_id= $('#survey_id').val();
                                d.user_id= $('#doctor_name').val();

                            },



                        },

                        columns: [

                            {
                                data: 'name',
                                name: 'name',
                                width: '25%'
                            },

                            {
                                data: 'ip_address',
                                name: 'ip_address',
                                width: '10%'
                            },

                            {
                                data: 'survey_name',
                                name: 'survey_name',
                                width: '60%'
                            },

                            {
                                data: 'survey_status',
                                name: 'survey_status',
                                width: '5%'
                            }

                        ]

                    });

                }

            });

            $("select#survey_id").on("change", function() {
                var survey_id = $(this).val();
                if (survey_id) {
                    $.ajax({
                        async: false,
                        url: "{{ url('/admin/getDoctorName') }}/" + survey_id
                    }).done(function(data) {
                        
                        $("select#doctor_name").html(data);
                    });
                } else {
                    $("select#doctor_name").val('');
                }

            });


        });
    </script>
@endsection
