<?php

namespace App\Http\Controllers\Admin\Exports;

use App\Models\SurveyAnswers;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\SurveyDetails;
use App\Models\MapSurvey;

class SurveyAllDoctorsExport implements FromView,ShouldAutoSize {

    private $post;

    public function __construct($post) {
        $this->post = $post;
    }
    public function view(): View {

        // $survey_id = $this->post['survey_id1'];
        
        // $all_mapped_users = MapSurvey::where('survey_mapping.survey_id', $survey_id)
        //                         ->join('users', 'survey_mapping.user_id', '=', 'users.id')
        //                         ->select('survey_mapping.*', 'users.name', 'users.email',
        //                                 'users.address', 'users.pan_no', 'users.registration_complete')
        //                         ->get();
        // return view('admin.manage_survey_details.exportAllDoctorsSurvey', ['all_mapped_users'=> $all_mapped_users]);


        $survey_id = $this->post['survey_id1'];
        
        $all_mapped_users = MapSurvey::where('survey_mapping.survey_id', $survey_id)
                                ->join('users', 'survey_mapping.user_id', '=', 'users.id')
                                ->select('survey_mapping.*', 'users.name', 'users.email',
                                        'users.address', 'users.pan_no', 'users.registration_complete',
                                        'users.state', 'users.city', 'users.mci_no',)
                                ->get();
        return view('admin.manage_survey_details.exportAllDoctorsSurvey', ['all_mapped_users'=> $all_mapped_users]);
    }

}