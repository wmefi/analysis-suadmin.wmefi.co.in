@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        @if (Session::has('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card">
            <h5 class="card-header">Export Surveys Completed by Date</h5>
            <div class="card-body">
                <form method="POST" action="{{ url('/admin/surveysCompleted') }}" method="POST">
                    @csrf

                    <div class="row g-6">

                        <div class="col-md-3">
                            <label class="form-label">Start Date<font color="red"> *</font></label>
                            <input type="datetime-local" name="start_date" value="{{ old('start_date') }}"
                                class="form-control" autocomplete="off" />
                            @error('start_date')
                                <span class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">End Date<font color="red"> *</font></label>
                            <input type="datetime-local" name="end_date" value="{{ old('end_date') }}" class="form-control"
                                autocomplete="off" />
                            @error('end_date')
                                <span class="messages">
                                    <p class="text-danger error">{{ $message }}</p>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3 select2-primary">
                            {{-- <button type="button" id="mobile_email_search" class="btn btn-sm btn-warning me-4">Search</button> --}}
                            <button type="submit" id="btnFiterClear" class="btn btn-primary me-4"
                                style="margin-top:20px;">Export Survey </button>
                        </div>

                    </div>

                </form>



            </div>
        </div>

    </div>
@endsection
