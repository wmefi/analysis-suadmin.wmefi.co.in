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
                    <h5 class="card-title mb-0">Bulk Import</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ url('/sample_users/import_bulk_survey_users_sample.xlsx') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <i class="ti ti-download"></i>
                            <span>Sample Excel Format
                        </button>
                    </a>
                </div>
            </div>
            <form class="card-body" method="POST" action="{{ route('import.bulkImport') }}"
                enctype="multipart/form-data">
                @csrf
                <div class="row g-6">
                    <div class="col-md-6">
                        {{-- <label class="form-label">Upload File<font color="red"> *</font></label> --}}
                        <input type="file" name="xl_file" class="form-control" required />
                        @error('xl_file')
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
                <div class="pt-6">
                    <button type="submit" class="btn btn-primary me-4">Import</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-label-secondary"> Cancel </a>
                </div>
            </form>
        </div>

        @if (Session::has('success'))
            <div class="row">
                @if (session('surveyNotFoundrecords'))
                    <div class="col-md-6 col-xxl-12 mb-6">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <div class="card-title mb-0">
                                    <h5 class="m-0 me-2">Survey Not Found : {{ Session::get('surveyNotFoundCount') }}</h5>
                                </div>
                            </div>
                            <div class="px-5 py-4 border border-start-0 border-end-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-0 text-uppercase">Email</p>
                                    <p class="mb-0 text-uppercase">Survey Name</p>
                                </div>
                            </div>
                            <div class="card-body">
                                @foreach (session('surveyNotFoundrecords') as $record)
                                    <div class="d-flex justify-content-between align-items-center mb-6">
                                        <div class="col-sm-6 d-flex align-items-center">
                                            <div>
                                                <div>
                                                    <h6 class="mb-0 text-truncate">{{ $record['email'] }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6  text-end">
                                            <h6 class="mb-0">{{ $record['survey_name'] }}</h6>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('skippedRecords'))
                    <div class="col-md-6 col-xxl-12 mb-6">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <div class="card-title mb-0">
                                    <h5 class="m-0 me-2">Skipped Records : {{ Session::get('mapSkipCount') }}</h5>
                                </div>
                            </div>
                            <div class="px-5 py-4 border border-start-0 border-end-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-0 text-uppercase">Email</p>
                                    <p class="mb-0 text-uppercase">Survey Name</p>
                                </div>
                            </div>
                            <div class="card-body">
                                @foreach (session('skippedRecords') as $record)
                                    <div class="d-flex justify-content-between align-items-center mb-6">
                                        <div class="col-sm-6 d-flex align-items-center">
                                            <div>
                                                <div>
                                                    <h6 class="mb-0 text-truncate">{{ $record['email'] }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6  text-end">
                                            <h6 class="mb-0">{{ $record['survey_name'] }}</h6>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @if (session('createdRecords'))
                    <div class="col-md-6 col-xxl-12 mb-6">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <div class="card-title mb-0">
                                    <h5 class="m-0 me-2">Created Records: {{ Session::get('mapCreatedCount') }}</h5>
                                </div>
                            </div>
                            <div class="px-5 py-4 border border-start-0 border-end-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="mb-0 text-uppercase">Email</p>
                                    <p class="mb-0 text-uppercase">Survey Name</p>
                                </div>
                            </div>
                            <div class="card-body">
                                @foreach (session('createdRecords') as $record)
                                    <div class="d-flex justify-content-between align-items-center mb-6">
                                        <div class="col-sm-6 d-flex align-items-center">
                                            <div>
                                                <div>
                                                    <h6 class="mb-0 text-truncate">{{ $record['email'] }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6  text-end">
                                            <h6 class="mb-0">{{ $record['survey_name'] }}</h6>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

    </div>
@endsection
