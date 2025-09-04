<?php

namespace App\Http\Controllers\Admin\Exports;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\SurveyDetails;
use App\Models\SurveyAnswers;
use App\Models\MapSurvey;
use Illuminate\Support\Facades\DB;

class SurveyCompletedExport implements FromView,ShouldAutoSize {

    private $post;

    public function __construct($post) {
        $this->post = $post;
    }

    public function view(): View
    {
        $from = date('Y-m-d H:i:s', strtotime(str_replace("T", " ", $this->post['start_date'])));
        $to = date('Y-m-d H:i:s', strtotime(str_replace("T", " ", $this->post['end_date'])));

        $q_users = SurveyAnswers::join('survey_mapping', function ($join) {
            $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
            ->where('survey_mapping.survey_status', '=', 'complete')
            ->on('survey_answers.survey_id', '=', 'survey_mapping.survey_id');
        })->whereBetween('survey_answers.survey_end_date', [$from, $to])
            ->orderBy('survey_answers.survey_end_date', 'asc')
            ->get();


        return view('admin.manage_survey_details.exportSurveysCompleted', ['q_users' => $q_users]);
    }

}
