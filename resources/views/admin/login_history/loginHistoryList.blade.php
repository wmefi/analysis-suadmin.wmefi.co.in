@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <h5 class="card-header">Log In/Out History</h5>

            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table" id="loginhistorylist">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Login</th>
                                <th>Logout</th>
                                <th>IP Address</th>
                                <th>User Agent</th>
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
        jQuery(function() {
            jQuery.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            var admin_list = jQuery('#loginhistorylist').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                order: [
                    [1, 'desc']
                ],
                autoWidth: true,
                ajax: {
                    type: "GET",
                    url: "{{ url('/admin/login-history-datatable-data') }}",
                    data: function(d) {
                        d.keyword = jQuery('input[type=search]').val();
                    }
                },
                columns: [{
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'login_datetime',
                        name: 'login_datetime'
                    },
                    {
                        data: 'logout_datetime',
                        name: 'logout_datetime'
                    },
                    {
                        data: 'ip_address',
                        name: 'ip_address'
                    },
                    {
                        data: 'user_agent',
                        name: 'user_agent'
                    },

                ]
            });
            $('#btnFiterClear').on('click', function() {
                admin_list.search('').columns().search('').draw();
            });

        });
    </script>
@endsection
