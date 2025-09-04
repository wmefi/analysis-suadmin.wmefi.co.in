@extends('layouts.app')

@section('content')
    <section class="section-py bg-body" style="min-height:calc(100vh - 60px);">
        <div class="container mt-12">
            <div class="card px-3">
                <div class="row">
                    <div class="col-lg-12 card-body border-end p-md-8">
                        <h2 class="mb-2" style="text-align: center"><strong>Thank you</strong></h2>
                        <h4 style="text-align: center">Dear Dr. {{ auth()->user()->name }},</br>
                            we appreciate your enthusiastic participation in survey on 
                            <strong>“{{ $surveyData['survey_name'] }}”</strong>.
                        </h4>
                        </br></br>
                        <div class="mb-6 d-flex justify-content-center">
                            <button class="btn btn-primary d-grid w-10 waves-effect waves-light float-center" type="submit"
                                onclick="location.href='{{ url('/landingPage') }}'">Back To Home</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
