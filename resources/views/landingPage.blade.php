@extends('layouts.app')

@section('content')
    <?php
    $today = strtotime(date('Y-m-d'));
    ?>
    <section class="section-py bg-body" style="min-height:calc(100vh - 60px);">
        <div class="container mt-12">
            <div class="text-center">
                <h4 class="mb-1">
                    <span class="position-relative fw-extrabold z-1">My Surveys</span>
                </h4>
                <p style="font-size: 16px; color: #ff0000; margin-bottom: 0px; margin-top: 10px;">Please complete survey
                    within 60 days from start date.</p>
            </div>

            <div class="row g-6 pt-lg-5">
                <div class="nav-align-top">
                    <ul class="nav justify-content-center nav-pills navtabs flex-column flex-md-row mb-6 row-gap-2">
                        <li class="navtab nav-item">
                            <a class="nav-link {{ $filter == 'incomplete' || empty($filter) ? 'active' : '' }}"
                                href="{{ url('/landingPage/incomplete') }}">
                                <i class="ti ti-user-check me-1_5 ti-sm"></i>Active
                            </a>
                        </li>
                        <li class="navtab nav-item">
                            <a class="nav-link {{ $filter == 'complete' ? 'active' : '' }}"
                                href="{{ url('/landingPage/complete') }}">
                                <i class="ti ti-lock me-1_5 ti-sm"></i>Submitted
                            </a>
                        </li>
                        <li class="navtab nav-item">
                            <a class="nav-link {{ $filter == 'paid' ? 'active' : '' }}"
                                href="{{ url('/landingPage/paid') }}">
                                <i class="ti ti-bookmark me-1_5 ti-sm"></i>Invoiced
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="row">
                    @if ($assessmentData->isEmpty())
                        <p style="text-align: center;"> <b>Currently you don't have any {{ $filter }} Survey's.</b>
                        </p>
                    @else
                        <div class="container mt-12">
                            <div class="row g-6 pt-lg-5">
                                <!-- Basic Plan: Start -->
                                @foreach ($assessmentData as $data)
                                    <div class="col-xl-6 col-lg-6">
                                        @if ($data->survey_status == 'incomplete')
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="text-center">
                                                        <h5>{{ $data->survey_name }}</h5>
                                                    </div>
                                                    <div class="text-center">
                                                        <?php
                                                        $surveyEndDate = strtotime($data->survey_end_date);
                                                        ?>
                                                        @if ($surveyEndDate >= $today)
                                                            <a href="{{ url('/acceptAgreement' . '/' . $data->token) }}"
                                                                class="btn btn-primary mt-4">
                                                                START SURVEY
                                                            </a>
                                                        @endif
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-12 col-md-6 d-flex justify-content-center mt-3">
                                                            <label><b>Survey Status:</b>&nbsp;{{ $data->survey_status }}</label>
                                                        </div>
                                                        <div class="col-12 col-md-6 d-flex justify-content-center mt-3">
                                                            <label><b>Payment Status:</b>&nbsp;{{ $data->payment_status }}</label>
                                                        </div>

                                                        <?php
                                                        $mappingDate = date('d-m-Y', strtotime($data->mappingDate));
                                                        ?>
                                                        <div class="col-12 col-md-6 d-flex justify-content-center mt-3">
                                                            <label><b>Start Date:</b>&nbsp;{{ $mappingDate }}</label>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        @elseif($data->survey_status == 'complete')
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="text-center">
                                                        <h5>{{ $data->survey_name }}</h5>
                                                    </div>
                                                    <div class="text-center">
                                                        <a href="{{ url('/showsurvey' . '/' . $data->token) }}"
                                                            class="btn btn-primary mt-3">
                                                            VIEW SURVEY
                                                        </a>
                                                        &nbsp;&nbsp;
                                                        <a href="{{ url('/agreement' . '/' . $data->token) }}"
                                                            class="btn btn-primary mt-3">
                                                            VIEW AGREEMENT</a>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-12 col-md-6 d-flex justify-content-center mt-3">
                                                            <label><b>Survey Status:</b>&nbsp;{{ $data->survey_status }}</label>
                                                        </div>
                                                        <div class="col-12 col-md-6 d-flex justify-content-center mt-3">
                                                            <label><b>Payment Status:</b>&nbsp;{{ $data->payment_status }}</label>
                                                        </div>
                                                        <?php
                                                        $mappingDate = date('d-m-Y', strtotime($data->mappingDate));
                                                        ?>
                                                        <div class="col-12 col-md-6 d-flex justify-content-center mt-3">
                                                            <label><b>Start Date:</b>&nbsp;{{ $mappingDate }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            {{-- <div class="card">
                                            <div class="card-header">
                                                <div class="text-center">
                                                    <h5>{{ $data->survey_name }}</h5>
                                                </div>
                                                <div class="text-center">
                                                    @if ($data->survey_status == 'incomplete')
                                                    <?php
                                                    $surveyEndDate = strtotime($data->survey_end_date);
                                                    ?>
                                                    @if ($surveyEndDate >= $today)
                                                        <a href="{{ url('/acceptAgreement' . '/' . $data->token) }}"
                                                            class="btn btn-primary mt-4">
                                                            START SURVEY
                                                        </a>
                                                    @endif
                                                @else
                                                    <a href="{{ url('/showsurvey' . '/' . $data->token) }}"
                                                        class="btn btn-primary mt-3">
                                                        VIEW SURVEY
                                                    </a>
                                                    &nbsp;&nbsp;
                                                    <a href="{{ url('/agreement' . '/' . $data->token) }}"
                                                        class="btn btn-primary mt-3">
                                                        VIEW AGREEMENT</a>
                                                @endif
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-6 d-flex justify-content-center mt-3">
                                                    <label> Survey Status: </label>
                                                    <p class="card-text">{{ $data->survey_status }}</p>
                                                </div>
                                                <div class="col-6 d-flex justify-content-center mt-3">
                                                    <label>Payment Status: </label>
                                                    <p class="card-text">{{ $data->payment_status }}</p>
                                                </div>
                                                @if ($data->survey_status == 'incomplete')
                                                    <?php
                                                    $surveyEndDate = date('d-m-Y', strtotime($data->survey_end_date));
                                                    ?>
                                                    <div class="col-6 d-flex justify-content-center mt-3">
                                                        <label>End Date: </label>
                                                        <p class="card-text">{{ $surveyEndDate }}</p>
                                                    </div>
                                                @else
                                                    <?php
                                                    $mappingDate = date('d-m-Y', strtotime($data->mappingDate));
                                                    ?>
                                                    <div class="col-6 d-flex justify-content-center mt-3">
                                                        <label>Start Date: </label>
                                                        <p class="card-text">{{ $mappingDate }}</p>
                                                    </div>
                                                @endif

                                                @if ($data->payment_status == 'done')
                                                    <div class="col-6">
                                                        <label>Amount = Rs. </label>
                                                        <p class="card-text">{{ $data->amount }}</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <label>UTR = </label>
                                                        <p class="card-text">{{ $data->utr }}</p>
                                                    </div>
                                                    <div class="col-8">
                                                        <label>Payment Date = </label>
                                                        <p class="card-text">{{ $data->payment_date }}</p>
                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                    </div> --}}
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
