@extends('admin.layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-6">
        <div class="row">
            <div class="card-header border-bottom col-md-6 col-sm-6">
                <h5 class="card-title mb-0">Edit Admin</h5>
            </div>
            <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                <a href="{{ route('admin.adminList') }}">
                    <button class="btn btn-sm btn-primary" type="button">
                        <span>Admins List
                    </button>
                </a>
            </div>
        </div>
      <form class="card-body" method="POST" action="{{ route('admin.addUpdateAdmin',$adminData->token) }}">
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
            <label class="form-label">Password<font color="red"> *</font></label>
            <input type="password" name="password" class="form-control"  />
            @error('password')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>
          <div class="col-md-6">
            <label class="form-label">Email<font color="red"> *</font></label>
            <input type="email" name="email" value="{{ old('email', $adminData->email) }}" class="form-control"  autocomplete="new-email" />
            @error('email')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>
        </div>
        <div class="pt-6">
          <button type="submit" class="btn btn-primary me-4">Submit</button>
          <a href="{{ route('admin.adminList') }}" class="btn btn-label-secondary"> Cancel </a>
        </div>
      </form>
    </div>

  </div>
@endsection

@section('custom_js')
@endsection
