@extends('admin.layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-6">
        <div class="row">
            <div class="card-header border-bottom col-md-6 col-sm-6">
                <h5 class="card-title mb-0">Edit Survey Details</h5>
            </div>
            <div class="card-header border-bottom col-md-6 col-sm-6 d-grid d-md-flex justify-content-md-end">
                <a href="{{ route('surveyDetailsList') }}">
                    <button class="btn btn-sm btn-primary" type="button">
                        <span>Survey Details List
                    </button>
                </a>
            </div>
        </div>
      <form class="card-body" method="POST"  action="{{ route('addUpdateSurveyDetails',$surveyDetailsData->token) }}">
        @method('PUT')
        @csrf
        <div class="row g-6">
          <div class="col-md-6">
            <label class="form-label">Name<font color="red"> *</font></label>
            <input type="text" name="survey_name" value="{{ old('survey_name', $surveyDetailsData->survey_name) }}" class="form-control" class="form-control" />
            @error('survey_name')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>

          <div class="col-md-6 select2-primary">
            <label class="form-label">Survey Start Date<font color="red"> *</font></label>
            <input type="date" name="survey_start_date" value="{{ old('survey_start_date', $surveyDetailsData->survey_start_date) }}" class="form-control" />
            @error('survey_start_date')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label">Survey Link<font color="red"> *</font></label>
            <input type="text" name="survey_guid" value="{{ old('survey_guid', $surveyDetailsData->survey_guid) }}" class="form-control" />
            @error('survey_guid')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label">Survey End Date<font color="red"> *</label>
            <input type="date" name="survey_end_date" value="{{ old('survey_end_date', $surveyDetailsData->survey_end_date) }}" class="form-control"/>
            @error('survey_end_date')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>

          <div class="col-md-6">
            <label class="form-label">Description<font color="red"> *</font></label>
            <input type="text" name="survey_description"  value="{{ old('survey_description', $surveyDetailsData->survey_description) }}" class="form-control"/>
            @error('survey_description')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
            @enderror
          </div>
        </div>
        <div class="pt-6">
          <button type="submit" class="btn btn-primary me-4">Submit</button>
          <a href="{{ route('surveyDetailsList') }}" class="btn btn-label-secondary"> Cancel </a>
        </div>
      </form>
    </div>

  </div>
@endsection

@section('custom_js')
@endsection
