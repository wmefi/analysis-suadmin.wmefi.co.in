@extends('errors.layouts.error')
@section('content')
    <div class="row">
        <div class="col-lg-12 card-body border-end">
            <h2 class="mb-2" style="text-align: center"><strong>Something Went Wrong ⚠️</strong></h2>
            <h4 style="text-align: center">we couldn't find the page you are looking for. Try again.
            </h4></br>
            <div class="mb-6 d-flex justify-content-center">
                <button class="btn btn-primary d-grid w-10 waves-effect waves-light float-center" type="submit"
                    onclick="history.back()">Back To Home</button>
            </div>
        </div>
    </div>
    </section>
@endsection
