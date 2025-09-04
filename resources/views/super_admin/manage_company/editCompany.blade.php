@extends('super_admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card mb-6">
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Edit Company</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('companyList') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <span>Manage Company
                        </button>
                    </a>
                </div>
            </div>
            <form class="card-body" method="POST" action="{{ route('addUpdateCompany', $company->token) }}">
                @method('PUT')
                @csrf
                <div class="row g-6">
                    <div class="col-md-6">
                        <label class="form-label">Company Name<font color="red"> *</font></label>
                        <input type="text" name="name" value="{{ old('name', $company->name) }}" class="form-control" />
                        @error('name')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email<font color="red"> *</font></label>
                        <input type="email" name="email" value="{{ old('email', $company->email) }}" class="form-control"
                            autocomplete="new-email" />
                        @error('email')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Phone<font color="red"> </font></label>
                        <input type="text" name="phone" value="{{ old('phone', $company->phone)}}" class="form-control" />
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Person<font color="red"> </font></label>
                        <input type="text" name="contact_person" value="{{ old('contact_person', $company->contact_person)}}" class="form-control" />
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Address<font color="red"> </font></label>
                        <textarea name="address" id="" cols="30" rows="3" class="form-control">{{ old('address', $company->address) }}</textarea>
                    </div>


                </div>
                <div class="pt-6">
                    <button type="submit" class="btn btn-primary me-4">Submit</button>
                    <a href="{{ route('companyList') }}" class="btn btn-label-secondary"> Cancel </a>
                </div>
            </form>
        </div>

    </div>
@endsection

@section('custom_js')
@endsection
