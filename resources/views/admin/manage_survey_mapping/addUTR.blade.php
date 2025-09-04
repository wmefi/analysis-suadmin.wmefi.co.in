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
            <h5 class="card-header">Add UTR</h5>
            <div class="card-body">
                <form method="POST" action="{{ url('/admin/addUTR/'.$editSurvey->token) }}">
                    @method('PUT')
                    @csrf

                    <div class="row g-6">

                        <div class="col-md-3">
                            <label class="form-label">Doctor Name</label>
                            <p>{{$user->name}}</p>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Email</label>
                            <p>{{$user->email}}</p>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Mobile</label>
                            <p>{{$user->mobile}}</p>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Survey name</label>
                            <p>{{$survey->survey_name}}</p>
                        </div>

                    </div>

                    <div class="row g-6">

                        <div class="col-md-2">
                            <label class="form-label">Survey Status</label>
                            <p>{{$editSurvey->survey_status}}</p>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Amount<font color="red"> *</font></label>
                            <input type="number" name="amount" value="{{old('amount', $editSurvey->amount)}}" class="form-control" />
                            @error('amount')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Activity No</font></label>
                            <input type="text" name="activity_no" value="{{old('activity_no', $editSurvey->activity_no)}}" class="form-control" />
                            @error('activity_no')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">UTR</font></label>
                            <input type="text" name="utr" value="{{old('utr', $editSurvey->utr)}}"  class="form-control" />
                            @error('utr')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Payment Date</font></label>
                            <input type="date" name="payment_date" value="{{old('payment_date', $editSurvey->payment_date)}}"  class="form-control" />
                            @error('payment_date')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                    </div>

                    <br>

                    <div class="row g-6">

                        <div class="col-md-3">
                            <label class="form-label">RBM Mobile</label>
                            <input type="text" name="rbm_mobile" value="{{old('rbm_mobile', $editSurvey->rbm_mobile)}}"  class="form-control" />
                            @error('rbm_mobile')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">ABM Mobile</label>
                            <input type="text" name="abm_mobile" value="{{old('abm_mobile', $editSurvey->abm_mobile)}}"  class="form-control" />
                            @error('abm_mobile')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">FLM Mobile</label>
                            <input type="text" name="flm_mobile" value="{{old('flm_mobile', $editSurvey->flm_mobile)}}"  class="form-control" />
                            @error('flm_mobile')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">SLM Mobile</label>
                            <input type="text" name="slm_mobile" value="{{old('slm_mobile', $editSurvey->slm_mobile)}}"  class="form-control" />
                            @error('slm_mobile')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">TLM Mobile</label>
                            <input type="text" name="tlm_mobile" value="{{old('tlm_mobile', $editSurvey->tlm_mobile)}}"  class="form-control" />
                            @error('tlm_mobile')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                        </div>

                    </div>

                    <div class="pt-6">
                        <button type="submit" class="btn btn-primary me-4">Submit</button>
                        <a href="{{ route('paymentUtr') }}" class="btn btn-label-secondary"> Cancel </a>
                    </div>
                </form>


            </div>
        </div>

    </div>
@endsection

