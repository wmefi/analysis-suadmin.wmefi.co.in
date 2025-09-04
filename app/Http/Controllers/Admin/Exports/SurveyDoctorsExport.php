<?php

namespace App\Http\Controllers\Admin\Exports;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\SurveyDetails;
use App\Models\SurveyAnswers;

class SurveyDoctorsExport implements FromView,ShouldAutoSize {

    private $post;

    public function __construct($post) {
        $this->post = $post;
    }

    public function view(): View {

        $query = array();
        $from = date('Y-m-d 00:00:00', strtotime($this->post['start_date']));
        $to = date('Y-m-d 23:59:59', strtotime($this->post['end_date']));

        $survey_id = $this->post['survey_id'];

        // dd($survey_id);

        if ($this->post['start_date'] != '' && $this->post['end_date'] != '') {

            // dd("dates");
            $q_users = SurveyAnswers::where('survey_answers.survey_id', $this->post['survey_id'])
                                    ->whereBetween('survey_answers.survey_start_date', [$from, $to])
                                    ->join('survey_mapping',function($join) use($survey_id){
                                        $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                                        ->where('survey_mapping.survey_status', '=', 'complete')
                                        ->where('survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('survey_answers.survey_end_date', 'asc')
                                    ->get();

        } else if ($this->post['start_date'] != '' && $this->post['end_date'] == '') {

            // dd("sdate");

            $to = date('Y-m-d 23:59:59', strtotime($this->post['start_date']));
            $q_users = SurveyAnswers::where('survey_answers.survey_id', $this->post['survey_id'])
                                    ->whereBetween('survey_answers.survey_start_date', [$from, $to])
                                    ->join('survey_mapping',function($join) use($survey_id){
                                        $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                                        ->where('survey_mapping.survey_status', '=', 'complete')
                                        ->where('survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('survey_answers.survey_end_date', 'asc')
                                    ->get();
        }
        else if ($this->post['start_date'] == '' && $this->post['end_date'] != '') {

            // dd("edate");
            $from = date('Y-m-d 00:00:00', strtotime($this->post['end_date']));
            $q_users = SurveyAnswers::where('survey_answers.survey_id', $this->post['survey_id'])
                                    ->whereBetween('survey_answers.survey_start_date', [$from, $to])
                                    ->join('survey_mapping',function($join) use($survey_id){
                                        $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                                        ->where('survey_mapping.survey_status', '=', 'complete')
                                        ->where('survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('survey_answers.survey_end_date', 'asc')
                                    ->get();
        } else {

            // dd("nodates");

            $q_users = SurveyAnswers::where('survey_answers.survey_id', $this->post['survey_id'])
                                    ->join('survey_mapping',function($join) use($survey_id){
                                        $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                                        ->where('survey_mapping.survey_status', '=', 'complete')
                                        ->where('survey_mapping.survey_id', '=', $survey_id );
                                    })
                                    ->orderBy('survey_answers.survey_end_date', 'asc')
                                    ->get();

                                    // dd($q_users);

            // $q_users = SurveyAnswers::where('survey_id', $this->post['survey_id'])->get();
        }

        $questions = json_decode(SurveyDetails::where('survey_id', $this->post['survey_id'])->first()->questions, true);
        $q_cnt = count($questions);

        return view('admin.manage_survey_details.exportSurveyDoctors', ['questions' => $questions, 'q_users' => $q_users,'q_cnt' => $q_cnt]);
    }

}
