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

        <div class="card mb-6">
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Import Users</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ url('/sample_users/import_survey_users_sample.xlsx') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <i class="ti ti-download"></i>
                            <span>Sample Excel Format
                        </button>
                    </a>
                </div>
            </div>
            <form class="card-body" method="POST" action="{{ route('import.importAndMap') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="row g-6">
                    <div class="col-md-6">
                        {{-- <label class="form-label">Survey<font color="red"> *</font></label> --}}
                        <select name="surveyname" id="surveyname" class="select2 form-select">
                            <option value="">Select Survey</option>
                            @foreach ($surveys as $survey)
                                <option value={{ $survey->survey_id }}>{{ $survey->survey_id }} - {{ $survey->survey_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('surveyname')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                </div>

                <br>

                <div class="row g-6">

                    <div class="col-md-6">
                        <label class="form-check m-0">
                            <input name="generatePassword" value="0" type="hidden">
                            <input type="checkbox" name="generatePassword" value="1" class="form-check-input" />
                            <span class="form-check-label">Generate Password</span>
                        </label>
                    </div>

                </div>

                <br>

                <div class="row g-6">

                    <div class="col-md-6">
                        {{-- <label class="form-label">Upload File<font color="red"> *</font></label> --}}
                        <input type="file" name="import_file" class="form-control" required />
                        @error('import_file')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="btn btn-primary me-4">Import</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-label-secondary"> Cancel </a>
                </div>
            </form>
        </div>

    </div>
@endsection
