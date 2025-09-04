<?php

namespace App\Http\Controllers\Admin\Exports;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\SurveyDetails;

class surveysListExport implements FromView,ShouldAutoSize {

    public function view(): View {

        $surveyData = SurveyDetails::get();

        return view('admin.manage_survey_details.surveysListExport', ['surveyData'=> $surveyData]);
    }


}
