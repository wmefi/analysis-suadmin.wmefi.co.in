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
            <div class="row">
                <div class="card-header border-bottom col-md-6 col-sm-6">
                    <h5 class="card-title mb-0">Manage Doctors</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('addDoctor') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <span>Add Doctor
                        </button>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="doctorList">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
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
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
@endsection

@section('custom_js')
    <script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <script type="text/javascript">
        $(function() {

            var table = $('#doctorList').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('doctorList') }}",
                columns: [{
                        data: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'mobile',
                        name: 'mobile'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

        });

        jQuery(document).on("click", "button.doctor_delete_alert", function() {
            if (confirm("Are you sure, want to delete?"))
                jQuery(this).parent().submit();
        });
    </script>
@endsection
