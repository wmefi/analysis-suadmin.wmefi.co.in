@extends('super_admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card mb-6">
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Edit Division</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('divisionList') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <span>Manage Divisions
                        </button>
                    </a>
                </div>
            </div>
            <form class="card-body" method="POST" action="{{ route('addUpdateDivision', $division->token) }}">
                @method('PUT')
                @csrf
                <div class="row g-6">

                    <div class="col-md-6 select2-primary">
                        <label class="form-label">Company<font color="red"> *</font></label>
                        <select name="company_id" id="company_id" class="select2 form-select">
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                            <option value="{{$company->id}}" {{ $company->id == $division->company_id ? "selected" : "" }}>{{$company->name}}</option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Division Name<font color="red"> *</font></label>
                        <input type="text" name="name" value="{{ old('name', $division->name) }}" class="form-control" />
                        @error('name')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email<font color="red"> *</font></label>
                        <input type="email" name="email" value="{{ old('email', $division->email) }}" class="form-control"
                            autocomplete="new-email" />
                        @error('email')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Division Code<font color="red"> *</font></label> (https://<b>division</b>.wmefi.co.in)
                        <input type="text" name="code" value="{{ old('code', $division->code) }}" class="form-control" disabled/>
                        @error('code')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone<font color="red"> </font></label>
                        <input type="text" name="phone" value="{{ old('phone', $division->phone)}}" class="form-control" />
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Person<font color="red"> </font></label>
                        <input type="text" name="contact_person" value="{{ old('contact_person', $division->contact_person)}}" class="form-control" />
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address<font color="red"> </font></label>
                        <textarea name="address" cols="30" rows="3" class="form-control">{{ old('address', $division->address)}}</textarea>
                    </div>


                </div>
                <div class="pt-6">
                    <button type="submit" class="btn btn-primary me-4">Submit</button>
                    <a href="{{ route('divisionList') }}" class="btn btn-label-secondary"> Cancel </a>
                </div>
            </form>
        </div>

    </div>
@endsection

@section('custom_js')
@endsection

