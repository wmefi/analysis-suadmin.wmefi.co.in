@extends('admin.layouts.app')

@section('content')

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="col-12 col-lg-8 card-separator">
        <h4>Welcome to Admin dashboard</h4>
        </div>

        <div class="row g-6">
            <div class="col-lg-3 col-sm-6">
                <div class="card card-border-shadow-primary h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar-initial rounded bg-label-primary"><i
                                        class="ti ti-credit-card ti-26px"></i></span>
                            </div>
                            <h4 class="mb-0">{{ $totalSurveysCompletedCount }}</h4>
                        </div>
                        <p class="mb-0">
                            <span class="text-heading fw-medium me-2">Total Surveys Completed</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card card-border-shadow-primary h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar me-4">
                                <span class="avatar-initial rounded bg-label-primary"><i
                                        class="ti ti-credit-card ti-26px"></i></span>
                            </div>
                            <h4 class="mb-0">{{ $surveysCompletedTodayCount }}</h4>
                        </div>
                        <p class="mb-0">
                            <span class="text-heading fw-medium me-2">Total Surveys Completed Today</span>
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <br>

        <div class="row g-6">
            <div class="col-md-6">
                <div class="card h-100">
                  <div class="px-5 py-4 border border-start-0 border-end-0">
                    <div class="d-flex justify-content-between align-items-center">
                      <p class="mb-0 text-uppercase">Today's Survey Wise Count</p>
                    </div>
                  </div>
                  <div class="collapse show">
                    <table class="table table-hover">
                      <tbody class="table-border-bottom-0">
                          @if (count($surveyWiseCount) > 0)
                          @foreach ($surveyWiseCount as $survey)
                        <tr>
                          <td>{{ $survey->completed_count }}</td>
                          <td>{{ $survey->survey_name }}</td>
                        </tr>
                        @endforeach
                        @endif
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
