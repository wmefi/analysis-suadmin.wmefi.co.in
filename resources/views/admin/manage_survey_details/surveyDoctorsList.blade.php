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
                {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (Session::has('warning'))
            <div class="alert alert-warning alert-dismissible" role="alert">
                {{ Session::get('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <h5 class="card-header">Export All Doctors Of Survey <font color="red">*</font></h5>
            <div class="card-body">
                <div class="row">
                    <div class="tab-content p-0">
                        <!-- Personal Info -->
                        <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">
                            <form action="{{ url('/admin/exportAllDoctorsSurvey') }}" method="POST">
                                @csrf
                                <div class="row g-6">

                                    <div class="col-md-6">
                                        <div class="row">
                                            <label class="col-sm-3 col-form-label text-sm-end"
                                                for="formtabs-first-name">Survey Name</label>
                                            <div class="col-sm-9">
                                                <select name="survey_id1" id="survey_id1"
                                                    class="select2 form-select survey_id1">
                                                    <option value="">Select Survey</option>
                                                    @foreach ($surveys as $survey)
                                                        <option value="{{ $survey->survey_id }}">
                                                            {{ $survey->survey_id }}-{{ $survey->survey_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('survey_id1')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-sm-7">
                                                <button type="submit" class="btn btn-primary me-4">Export All Doctors Of
                                                    Survey</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <br>

        <div class="card">
            <h5 class="card-header">Manage Survey Doctor</h5>
            <div class="card-body">
                <form method="POST" action="{{ route('exportSurveyDoctors') }}">
                    @csrf
                    <div class="row g-6">

                        <div class="col-md-3">
                            {{-- <label class="form-label">Survey Name<font color="red"> *</font></label> --}}
                            <select name="survey_id" id="survey_id" class="select2 form-select">
                                <option value="">Select Survey</option>
                                @foreach ($surveys as $survey)
                                    <option value="{{ $survey->survey_id }}">
                                        {{ $survey->survey_id }}-{{ $survey->survey_name }}</option>
                                @endforeach
                            </select>
                            @error('survey_id')
                                <span id="error" class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            {{-- <label class="form-label">Start Date<font color="red"> </font></label> --}}
                            <input type="date" id="start_date" name="start_date" value="{{old('start_date')}}"
                                class="form-control" />
                            @error('start_date')
                                <span id="error" class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            {{-- <label class="form-label">End Date<font color="red"> *</font></label> --}}
                            <input type="date" id="end_date" name="end_date" value="{{old('end_date')}}"
                                class="form-control" />
                            @error('end_date')
                                <span id="error" class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary me-4">Export Survey</button>
                        </div>
                    </div>
                </form>

                <br>
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="survey_doctors_listing">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Doctor Name</th>
                                <th>Email</th>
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
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.min.js"></script>

    <script type="text/javascript">

        $(function() {

            var survey_doctors_list = $('#survey_doctors_listing').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,

                ajax: {
                    url: "{{ url('admin/survey-doctors-datatable-data') }}",
                    data: function(d) {
                        d.keyword = $('input[type=search]').val();
                        d.survey_id = $('select#survey_id').val();
                    }
                },
                columns: [{
                        data: 'user_id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        width: '2%',
                    },
                    {
                        data: 'name',
                        name: 'name',
                        width: '15%',
                    },
                    {
                        data: 'email',
                        name: 'email',
                        width: '20%',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('select#survey_id').on('change', function(e) {
                survey_doctors_list.draw();
            });
        });
    </script>
@endsection
