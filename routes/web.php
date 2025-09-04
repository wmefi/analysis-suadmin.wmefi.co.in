<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\AdminController;
// use App\Http\Controllers\DoctorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\Admin\SurveyController;
use App\Http\Controllers\Admin\MapSurveyController;
use App\Http\Controllers\Admin\ImportUserController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\SuperAdmin\Auth\SuperAdminLoginController;
use App\Http\Controllers\SuperAdmin\SuperAdminHomeController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\SuperAdmin\CompanyController;
use App\Http\Controllers\SuperAdmin\DivisionController;

Route::middleware(['checkForDivision'])->group(function () {
    Route::get('/getCaptcha', [OtpController::class, 'generateCaptcha'])->name('getCaptcha');
    Route::post('/verifyCaptcha', [OtpController::class, 'verifyCaptcha'])->name('verifyCaptcha');
});

Route::middleware(['checkForDivision', 'redirectToFrontLogin'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/landingPage/{filter?}', [UserController::class, 'landingPage'])->name('landingPage');
    Route::match(['get','post'],'updateProfile/{token}', [UserController::class, 'updateProfile'])->name('updateProfile');
    Route::get('/showAgreement/{token}', [ExamController::class, 'showAgreement'])->name('showAgreement');
    Route::get('assessment/{assessment_guid?}/{type?}', [ExamController::class, 'attainExam']);
    Route::post('submitAssessment', [ExamController::class, 'submitAssessment']);
    Route::get('/agreement/{survey_guid?}',[ExamController::class,'agreement']);
    Route::get('/viewAgreement/{token}', [ExamController::class, 'viewAgreement'])->name('viewAgreement');
    Route::get('/viewClinicalStudy/{token}', [ExamController::class, 'viewClinicalStudy'])->name('viewClinicalStudy');
    Route::post('/saveAgreementData/{assessment_guid?}', [ExamController::class, 'saveAgreementData']);
    Route::get('/downloadFile/{folder?}/{file?}', [UserController::class, 'downloadFile'])->name('downloadFE');
    Route::get('/downloadDocs/{aid?}/{uid?}/{file?}', [UserController::class, 'downloadDocs'])->name('downloadDocs');
    Route::get('/showPopupFiles/{dir}/{file}', [UserController::class, 'showPopupFiles'])->name('showPopupFiles');
    Route::get('/acceptAgreement/{token}', [ExamController::class,'acceptAgreement']);
    Route::get('/insert_date_of_agreement/{survey_id}',[ExamController::class,'insertAgreementDate']);
    Route::get('survey/{survey_guid?}',[ExamController::class,'attainExam']);
    Route::post('/submitPaper',[ExamController::class,'submitPaper']);


    Route::get('/showsurvey/{survey_guid?}',[ExamController::class,'showSurvey']);

    Route::get('/printExamSurvey/{survey_guid?}',[ExamController::class,'printExamSurvey'])->name('printexamsurvey');
    Route::get('/printagreement/{survey_guid?}',[ExamController::class,'printagreement'])->name('printagreement');
    Route::get('/specialties/{id}', [UserController::class, 'specialties']);
    Route::get('/cities/{id}', [UserController::class, 'cities']);
});



Route::group(['middleware' => 'kyc'], function() {



});

// ================================================     Manage Admins Start   =========================================
Route::group(['prefix' => 'admin', 'namespace' => 'Admin', 'middleware' => ['checkForDivision']], function() {
    Route::get('/', [LoginController::class, 'showLoginForm']);
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('adminlogin', [LoginController::class, 'login'])->name('adminlogin');
    Route::post('logout', [LoginController::class, 'logout'])->name('admin.logout');

    Route::group(['middleware' => ['redirectToAdminLogin']], function() {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');

        Route::get('/downloadKycDocs/{tokan}', [SurveyController::class, 'downloadKycDocs']);

        Route::get('/downloadDocuments/{dir?}/{file?}', [SurveyController::class, 'downloadDocuments'])->name('downloadDocuments');

        // =============================================    Manage Admins Start   ==========================================
        Route::get('/adminList/{token?}', [AdminController::class, 'adminList'])->name('admin.adminList');
        Route::get('/addAdmin', [AdminController::class, 'addAdmin'])->name('admin.addAdmin');
        Route::match(['post', 'put'], '/addUpdateAdmin/{token?}', [AdminController::class, 'addUpdateAdmin'])->name('admin.addUpdateAdmin');
        Route::get('/addAdmin', [AdminController::class, 'addAdmin'])->name('admin.addAdmin');
        Route::delete('/deleteAdmin/{token}', [AdminController::class, 'deleteAdmin'])->name('admin.deleteAdmin');
        // ============================================    Manage Admins End   ================================================


        // ==============================================    Manage Doctors Start  ==========================================
        Route::get('/specialties/{id}', [DoctorController::class, 'specialties']);
        Route::get('/cities/{id}', [DoctorController::class, 'cities']);

        Route::get('/showPopupFiless/{dir}/{file}', [DoctorController::class, 'showPopupFiless'])->name('showPopupFiless');

        Route::get('/doctorList/{token?}', [DoctorController::class, 'doctorList'])->name('doctorList');
        Route::get('/addDoctor', [DoctorController::class, 'addDoctor'])->name('addDoctor');
        Route::match(['post', 'put'], '/addUpdateDoctor/{token?}', [DoctorController::class, 'addUpdateDoctor'])->name('addUpdateDoctor');
        Route::delete('/deleteDoctor/{token}', [DoctorController::class, 'deleteDoctor'])->name('deleteDoctor');

        Route::get('/downloadProfile/{token}', [DoctorController::class, 'downloadProfile']);

        // ================================================     Manage Doctors End     ============================================


        // ================================================== Map Survey Start =================================================

        Route::get('/paymentUtr', [MapSurveyController::class, 'mapSurvey'])->name('paymentUtr');
        Route::get('/mapsurvey-datatable-data', [MapSurveyController::class, 'dataTableData'])->name('dataTableData');
        // Route::get('/addUTR', [MapSurveyController::class, 'addUTR'])->name('addUTR');
        Route::put('/addPaymentUTR/{token}', [MapSurveyController::class, 'addPaymentUTR'])->name('addPaymentUTR');
        Route::delete('/deleteSurveyMap/{token}', [MapSurveyController::class, 'deleteSurveyMap']);

        Route::match(['put', 'get'], '/addUTR/{token}', [MapSurveyController::class, 'addUTR']);

        Route::post('/getUser', [MapSurveyController::class, 'getUser'])->name('getUser');
        Route::post('/mapsurveytouser', [MapSurveyController::class, 'mapSurveyToUser'])->name('mapSurveyToUser');

        Route::get('/search-user', [MapSurveyController::class, 'search'])->name('search-user');


        // ================================================== Map Survey End =============================================


        // ================================================== Import Users Start ==================================================

        Route::match(['post', 'get'],'/importAndMap', [ImportUserController::class, 'importUsersAndMap'])->name('import.importAndMap');

        Route::match(['post', 'get'],'/bulkImport', [ImportUserController::class, 'bulkImport'])->name('import.bulkImport');

        // ================================================== Import Users End =================================================

        //=================================================== Activity Log Start ===============================================

        Route::get('/activity_list', [ActivityLogController::class, 'activityList'])->name('loglist.activity_list');
        Route::get('/getDoctorName/{survey_id?}', [ActivityLogController::class, 'getDoctorName'])->name('getDoctorName');
        Route::get('/filter-doctors-datatable-data', [ActivityLogController::class, 'FilterSurveyDoctorsTableData']);

        //=================================================== Activity Log End ===============================================

        //=================================================== Log In Out History Start =========================================

        Route::get('/loginHistory', [ActivityLogController::class, 'getLoginHistory'])->name('loginhistorylist');
        Route::get('/login-history-datatable-data', [ActivityLogController::class, 'loginHistoryDataTableData']);

        //=================================================== Log In Out History End ==========================================

        // =================================================   Manage Survey Details Start   ====================================
        Route::get('/surveyDetailsList/{token?}', [SurveyController::class, 'surveyDetailsList'])->name('surveyDetailsList');
        Route::get('/addSurveyDetails', [SurveyController::class, 'addSurveyDetails'])->name('addSurveyDetails');
        Route::match(['post', 'put'], '/addUpdateSurveyDetails/{token?}', [SurveyController::class, 'addUpdateSurveyDetails'])->name('addUpdateSurveyDetails');
        Route::delete('/deleteSurveyDetails/{token}', [SurveyController::class, 'deleteSurveyDetails'])->name('deleteSurveyDetails');

        Route::get('/survey-doctors-list', [SurveyController::class, 'surveyDoctorsList'])->name('survey-doctors-list');
        Route::get('/survey-doctors-datatable-data', [SurveyController::class, 'SurveyDoctorsTableData'])->name('surveyDoctorsTableData');

        Route::post('/exportAllDoctorsSurvey', [SurveyController::class, 'exportAllDoctorsSurvey'])->name('exportAllDoctorsSurvey');

        Route::post('/exportSurveyDoctors', [SurveyController::class, 'exportSurveyDoctors'])->name('exportSurveyDoctors');

        Route::get('/survey-completed', [SurveyController::class, 'surveysCompletedForm'])->name('survey-completed');
        Route::post('/surveysCompleted',[SurveyController::class, 'surveysCompleted']);

        Route::get('/surveysListExport',[SurveyController::class, 'surveysListExport'])->name('surveysListExport');

        // =================================================  Manage Survey Details End   ====================================


        //==================================================Download Exam===============================================
        Route::get('/printExamSurvey/{survey_id}/{user_id}/', [SurveyController::class, 'printExamSurvey']);
        Route::get('/printagreement/{survey_id}/{user_id}', [SurveyController::class, 'printAgreement']);
        Route::get('/skipAgreementSign/{survey_id}/{user_id}', [SurveyController::class, 'skipAgreementSign']);

        // ================================================= Activity Log =================================================
        Route::get('/adminActivityLog', [HomeController::class, 'adminActivityLog'])->name('adminActivityLog');
        // ================================================= Activity Log =================================================
    });
});


/* **************** Super Admins Start **************** */
Route::group(['prefix' => 'suadmin', 'namespace' => 'SuperAdmin'], function() {

    Route::get('/', [SuperAdminLoginController::class, 'showLoginForm'])->name('suadmin.login');
    Route::get('login', [SuperAdminLoginController::class, 'showLoginForm'])->name('suadmin.login');
    Route::post('adminlogin', [SuperAdminLoginController::class, 'login'])->name('suadmin.adminlogin');
    Route::post('logout', [SuperAdminLoginController::class, 'logout'])->name('suadmin.logout');

    Route::group(['middleware' => ['redirectToSuperAdminLogin']], function() {
        Route::get('/dashboard', [SuperAdminHomeController::class, 'index'])->name('suadmin.dashboard');

        /* **************** Manage Super Admin Start **************** */
        Route::get('/adminList/{guid?}', [SuperAdminController::class, 'adminList'])->name('suadmin.adminList');
        Route::get('/addAdmin', [SuperAdminController::class, 'addAdmin'])->name('suadmin.addAdmin');
        Route::match(['post', 'put'], '/addUpdateAdmin/{guid?}', [SuperAdminController::class, 'addUpdateAdmin'])->name('suadmin.addUpdateAdmin');
        Route::delete('/deleteAdmin/{guid}', [SuperAdminController::class, 'deleteAdmin'])->name('suadmin.deleteAdmin');
        /* **************** Manage Super Admin End **************** */

        /* **************** Manage Company Start **************** */
        Route::get('/companyList/{guid?}', [CompanyController::class, 'companyList'])->name('companyList');
        Route::get('/addCompany', [CompanyController::class, 'addCompany'])->name('addCompany');
        Route::match(['post', 'put'], '/addUpdateCompany/{guid?}', [CompanyController::class, 'addUpdateCompany'])->name('addUpdateCompany');
        Route::delete('/deleteCompany/{guid}', [CompanyController::class, 'deleteCompany'])->name('deleteCompany');
        /* **************** Manage Company End **************** */

        /* **************** Manage Division Start **************** */
        Route::get('/divisionList/{guid?}', [DivisionController::class, 'divisionList'])->name('divisionList');
        Route::get('/addDivision', [DivisionController::class, 'addDivision'])->name('addDivision');
        Route::match(['post', 'put'], '/addUpdateDivision/{guid?}', [DivisionController::class, 'addUpdateDivision'])->name('addUpdateDivision');
        Route::delete('/deleteDivision/{guid}', [DivisionController::class, 'deleteDivision'])->name('deleteDivision');
        /* **************** Manage Division End **************** */

        /* **************** Activity Log **************** */
        Route::get('/activityLog', [SuperAdminHomeController::class, 'activityLog'])->name('activityLog');
        /* **************** Activity Log **************** */

    });
});
/* **************** Super Admins Start **************** */


Route::get('greetings', function () {
    return view('welcome');
})->name('greetings');

require __DIR__.'/auth.php';
