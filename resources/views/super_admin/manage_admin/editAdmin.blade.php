@extends('super_admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="card mb-6">
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Edit Super Admin</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('suadmin.adminList') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <span>Manage Super Admins
                        </button>
                    </a>
                </div>
            </div>
            <form class="card-body" method="POST" action="{{ route('suadmin.addUpdateAdmin', $adminData->admin_guid) }}">
                @method('PUT')
                @csrf
                <div class="row g-6">
                    <div class="col-md-6">
                        <label class="form-label">Name<font color="red"> *</font></label>
                        <input type="text" name="name" value="{{ old('name', $adminData->name) }}" class="form-control" />
                        @error('name')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email<font color="red"> *</font></label>
                        <input type="email" name="email" value="{{ old('email', $adminData->email) }}" class="form-control"
                            autocomplete="new-email" />
                        @error('email')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password<font color="red"> </font></label>
                        <input type="password" name="password" class="form-control" />
                        @error('password')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-check-label">Status<font color="red"> </font></label>
                        <div class="col mt-2">
                            <div class="form-check form-check-inline">
                                <input name="is_active" class="form-check-input" type="radio" value="1"
                                    {{ old('is_active', $adminData->is_active) == '1' ? 'checked' : '' }} checked="" />
                                <label class="form-check-label">Active
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input name="is_active" class="form-check-input" type="radio" value="0"
                                    {{ old('is_active', $adminData->is_active) == '0' ? 'checked' : '' }} />
                                <label class="form-check-label">In-Active</label>
                            </div>
                        </div>
                        @error('is_active')
                            <span class="messages">
                                <p class="text-danger error">{{ $message }}</p>
                            </span>
                        @enderror
                    </div>

                </div>
                <div class="pt-6">
                    <button type="submit" class="btn btn-primary me-4">Submit</button>
                    <a href="{{ route('suadmin.adminList') }}" class="btn btn-label-secondary"> Cancel </a>
                </div>
            </form>
        </div>

    </div>
@endsection

@section('custom_js')
@endsection
