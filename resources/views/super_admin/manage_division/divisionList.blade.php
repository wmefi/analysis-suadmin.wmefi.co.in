

@extends('super_admin.layouts.app')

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
                    <h5 class="card-title mb-0">Manage Divisions</h5>
                </div>
                <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                    <a href="{{ route('addDivision') }}">
                        <button class="btn btn-sm btn-primary" type="button">
                            <span>Add Division
                        </button>
                    </a>
                </div>
            </div>
            <div class="card-body">

                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th>Company Name</th>
                                <th>Division Name</th>
                                <th>Code</th>
                                <th>Email</th>
                                <th>Phone</th>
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

    <script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

    <script type="text/javascript">
        $(function () {

          var table = $('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('divisionList') }}",
            columns: [
                {data: 'id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }},
                {data: 'company_id', name: 'company_id'},
                {data: 'name', name: 'name'},
                {data: 'code', name: 'code'},
                {data: 'email', name: 'email'},
                {data: 'phone', name: 'phone'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
          });

        });

        jQuery(document).on("click", "button.admin_delete_alert", function () {
            if (confirm("Are you sure, want to delete?"))
                jQuery(this).parent().submit();
        });
    </script>

@endsection






