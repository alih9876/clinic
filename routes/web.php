<?php





use App\Models\FrontEnd;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controller\HospitalInventoryController;
use App\Http\Controller\PaidPaymentController;
use App\Http\Controller\UomController;


use App\Http\Controller\PatientAppointmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/lang',[
    'uses' => 'App\Http\Controllers\HomeController@lang',
    'as' => 'lang.index'
]);



Route::get('/', function () {
    try {
        DB::connection()->getPdo();
    } catch (\Exception $e) {
        print_r($e);
       
    }
    return view('page.login');
    // return view('frontend.index', ['contents' => json_decode(FrontEnd::find(1)->content)]);
});

Route::get('followupappointment-create/{id}', [App\Http\Controllers\PatientAppointmentController::class, 'followupCreate'])->name('followup-appointments.create');

Route::get('invoice-create/{id}', [App\Http\Controllers\InvoiceController::class, 'mycreate'])->name('invoice2.create');
Route::get('invoice-index/{id}', [App\Http\Controllers\InvoiceController::class, 'myindex'])->name('invoice2.index');
Route::get('uom-index', [App\Http\Controllers\UomController::class, 'index'])->name('uom-index');
Route::get('uom-create', [App\Http\Controllers\UomController::class, 'create'])->name('uom-create');
Route::post('uom-store', [App\Http\Controllers\UomController::class, 'store'])->name('uom-store');
Route::get('uom-edit/{id}', [App\Http\Controllers\UomController::class, 'edit'])->name('uom-edit');
Route::post('uom-update/{id}', [App\Http\Controllers\UomController::class, 'update'])->name('uom-updatee');
Route::post('uom-delete/{id}', [App\Http\Controllers\UomController::class, 'delete'])->name('uom-delete');


// category  procedurecategory
Route::get('procedurecategory-index', [App\Http\Controllers\ProcedureCategoryController::class, 'index'])->name('procedurecategory-index');
Route::get('procedurecategory-create', [App\Http\Controllers\ProcedureCategoryController::class, 'create'])->name('procedurecategory-create');
Route::post('procedurecategory-store', [App\Http\Controllers\ProcedureCategoryController::class, 'store'])->name('procedurecategory-store');
Route::get('procedurecategory-edit/{id}', [App\Http\Controllers\ProcedureCategoryController::class, 'edit'])->name('procedurecategory-edit');
Route::post('procedurecategory-update/{id}', [App\Http\Controllers\ProcedureCategoryController::class, 'update'])->name('procedurecategory-updatee');
Route::post('procedurecategory-delete/{id}', [App\Http\Controllers\ProcedureCategoryController::class, 'delete'])->name('procedurecategory-delete');


Route::post('new_patient_store', [App\Http\Controllers\PatientDetailController::class, 'storeNewPatient'])->name('new-patient.store');
Route::post('new_procedure_store', [App\Http\Controllers\ProcedureController::class, 'storeNewProcedure'])->name('new-procedure.store');

// procedure 


Route::get('procedure-index', [App\Http\Controllers\ProcedureController::class, 'index'])->name('procedure-index');
Route::get('procedure-create', [App\Http\Controllers\ProcedureController::class, 'create'])->name('procedure-create');
Route::post('procedure-store', [App\Http\Controllers\ProcedureController::class, 'store'])->name('procedure-store');
Route::get('procedure-edit/{id}', [App\Http\Controllers\ProcedureController::class, 'edit'])->name('procedure-edit');
Route::post('procedure-update/{id}', [App\Http\Controllers\ProcedureController::class, 'update'])->name('procedure-updatee');
Route::post('procedure-delete/{id}', [App\Http\Controllers\ProcedureController::class, 'delete'])->name('procedure-delete');



Route::get('/about', function () {
    return view('frontend.about', ['contents' => json_decode(FrontEnd::find(2)->content)]);
});

Route::get('/services', function () {
    return view('frontend.services', ['contents' => json_decode(FrontEnd::find(3)->content)]);
});

Route::get('/contact', function () {
    return view('frontend.contact', ['contents' => json_decode(FrontEnd::find(4)->content)]);
});

Route::post('/contact-form', [App\Http\Controllers\ContactUsFormController::class, 'store'])->name('contact-form.store');

Auth::routes(['register' => false]);

Route::get('/install',[
    'uses' => 'App\Http\Controllers\InstallController@index',
    'as' => 'install.index'
]);

Route::post('/install',[
    'uses' => 'App\Http\Controllers\InstallController@install',
    'as' => 'install.install'
]);


Route::group(['middleware' => ['auth']], function() {

    Route::get('/stock/index/{inventory_id}',[App\Http\Controllers\StocksController::class, 'index'])->name('stock.index');
    Route::get('/stock/create/{inventory_id}',[App\Http\Controllers\StocksController::class, 'create'])->name('stock.create');
    Route::post('/stock/store/{inventory_id}',[App\Http\Controllers\StocksController::class, 'store'])->name('stock.store');
    Route::get('/stock/edit/{id}/{inventory_id}',[App\Http\Controllers\StocksController::class, 'edit'])->name('stock.edit');
    Route::post('/stock/update/{id}/{inventory_id}',[App\Http\Controllers\StocksController::class, 'update'])->name('stock.update');
    Route::post('/stock/destroy/{id}/{inventory_id}',[App\Http\Controllers\StocksController::class, 'destroy'])->name('stock.destroy');
    Route::get('/company/companyAccountSwitch', [
        'uses' => 'App\Http\Controllers\CompanyController@companyAccountSwitch',
        'as' => 'company.companyAccountSwitch'
    ]);

    Route::get('/financial-reports', [App\Http\Controllers\FinancialReportController::class, 'index'])->name('financial-reports.index');
    Route::get('/doctor-reports', [App\Http\Controllers\DoctorReportController::class, 'index'])->name('doctor-reports.index');
Route::get('/dailyreport', [App\Http\Controllers\DoctorReportController::class, 'DailyReport'])->name('dailyreport.index');
Route::get('/appointment-list', [App\Http\Controllers\PatientAppointmentController::class, 'report'])->name('appointment-list.index');

    // Route::get('/doctor-reports', [App\Http\Controllers\DoctorReportController::class, 'filter'])->name('doctor-reports.filter');
    Route::get('/payment',[App\Http\Controllers\PatientAppointmentController::class, 'payment']);
    Route::post('/patientdata',[App\Http\Controllers\PatientAppointmentController::class, 'patientdata']);
    Route::get('/print/{id}',[App\Http\Controllers\PatientAppointmentController::class, 'print'])->name('print');
    Route::get('/paymentsview/{id}/{date_from}/{date_to}',[App\Http\Controllers\PaymentController::class, 'paymentsview'])->name('paymentsview');
    Route::get('/procedureview/{id}/{date_from}/{date_to}',[App\Http\Controllers\PaymentController::class, 'procedureview'])->name('procedureview');

    Route::get('/paymentstodoctors/{id}',[App\Http\Controllers\PaymentController::class, 'paymentstodoctors'])->name('paymentstodoctors');
    Route::get('/singlepayments/{id}',[App\Http\Controllers\PaymentController::class, 'singlepayments'])->name('singlepayments');
    Route::get('/paidpayments/{id}',[App\Http\Controllers\PatientAppointmentController::class, 'paidpayment'])->name('paidpayments');
    Route::get('/my-calendar',[App\Http\Controllers\PatientAppointmentController::class, 'calendar'])->name('my-calendar');
    Route::get('/check/{id}',[App\Http\Controllers\PatientAppointmentController::class, 'check_perscription'])->name('check');
    Route::get('/checkinvoice/{id}',[App\Http\Controllers\PatientAppointmentController::class, 'check_invoice'])->name('checkinvoice');
    
    Route::get('/showevent/{id}',[App\Http\Controllers\PatientAppointmentController::class, 'showevent'])->name('showevent');
    
    // Route::get('/indexpaidpayments',[App\Http\Controllers\PatientAppointmentController::class, 'index_paid_payment'])->name('indexpaidpayments');
    Route::GET('/deletepaidpayments/{id}',[App\Http\Controllers\PatientAppointmentController::class, 'delete_paid_payment'])->name('deletepaidpayments');

    Route::resources([
        'account-headers' => App\Http\Controllers\AccountHeaderController::class,
        'payments' => App\Http\Controllers\PaymentController::class,
        'hospital-departments' => App\Http\Controllers\HospitalDepartmentController::class,
        'hospital-inventory' => App\Http\Controllers\HospitalInventoryController::class,
        'inventory-category' => App\Http\Controllers\InventoryCategoryController::class,
        'inventory-allotment' => App\Http\Controllers\InventoryAllotmentController::class,
        'paid-payment' => App\Http\Controllers\PaidPaymentController::class,

        'doctor-details' => App\Http\Controllers\DoctorDetailController::class,
        'patient-details' => App\Http\Controllers\PatientDetailController::class,
        'doctor-schedules' => App\Http\Controllers\DoctorScheduleController::class,
        'patient-appointments' => App\Http\Controllers\PatientAppointmentController::class,
        'patient-case-studies' => App\Http\Controllers\PatientCaseStudyController::class,
        'prescriptions' => App\Http\Controllers\PrescriptionController::class,
        'lab-report-templates' => App\Http\Controllers\LabReportTemplateController::class,
        'lab-reports' => App\Http\Controllers\LabReportController::class,
        'front-ends' => App\Http\Controllers\FrontEndController::class,
        'contacts' => App\Http\Controllers\ContactUsController::class,
        'sms-apis' => App\Http\Controllers\SmsApiController::class,
        'sms-templates' => App\Http\Controllers\SmsTemplateController::class,
        'sms-campaigns' => App\Http\Controllers\SmsCampaignController::class,
        'email-templates' => App\Http\Controllers\EmailTemplateController::class,
        'email-campaigns' => App\Http\Controllers\EmailCampaignController::class,
        'insurances' => App\Http\Controllers\InsuranceController::class,
        'invoices' => App\Http\Controllers\InvoiceController::class,
        'roles' => App\Http\Controllers\RoleController::class,
        'users' => App\Http\Controllers\UserController::class,
        'currency' => App\Http\Controllers\CurrencyController::class,
        'tax' => App\Http\Controllers\TaxController::class,
        'smtp-configurations' => App\Http\Controllers\SmtpConfigurationController::class,
        'company' => App\Http\Controllers\CompanyController::class
    ]);

    Route::put('/front-ends/updateHome/{frontEnd}', [App\Http\Controllers\FrontEndController::class, 'updateHome'])->name('front-ends.updateHome');
    Route::put('/front-ends/updateContact/{frontEnd}', [App\Http\Controllers\FrontEndController::class, 'updateContact'])->name('front-ends.updateContact');
    Route::put('/front-ends/updateAbout/{frontEnd}', [App\Http\Controllers\FrontEndController::class, 'updateAbout'])->name('front-ends.updateAbout');
    Route::put('/front-ends/updateServices/{frontEnd}', [App\Http\Controllers\FrontEndController::class, 'updateServices'])->name('front-ends.updateServices');

    Route::get('/patient-appointments/get-schedule/doctorwise', [App\Http\Controllers\PatientAppointmentController::class, 'getScheduleDoctorWise'])->name('patient-appointments.getScheduleDoctorWise');
   
    // Route::get('/invoice/pay_due/{id}', [App\Http\Controllers\InvoiceController::class, 'payDue'])->name('invoice.pay_due');
    // Route::post('/invoice/pay_due', [App\Http\Controllers\InvoiceController::class, 'payDue'])->name('invoice.pay_due.submit');
    Route::post('/invoices/{invoice}/pay-due', [App\Http\Controllers\InvoiceController::class, 'payDue'])->name('invoice.pay_due.submit');
    Route::get('/invoices/{invoice}/show', [App\Http\Controllers\InvoiceController::class, 'showInvoice'])->name('invoice.show');

    Route::get('/paid_payment/{paid_payment}/show', [App\Http\Controllers\PaidPaymentController::class, 'show_info'])->name('paid-payment.show_info');


    Route::get('/get-schedule', [App\Http\Controllers\PatientAppointmentController::class, 'getSchedulee'])->name('get-schedule');
    Route::post('/get-data', [App\Http\Controllers\InvoiceController::class, 'getData'])->name('get-data');
    Route::post('/get-price', [App\Http\Controllers\InvoiceController::class, 'getPrice'])->name('get-price');
    Route::post('/get-age-from-date', [App\Http\Controllers\InvoiceController::class, 'getAgeFromDate'])->name('get-age-from-date');
    Route::post('/get-date-from-age', [App\Http\Controllers\InvoiceController::class, 'getDateFromAge'])->name('get-date-from-age');
    // Route::post('invoices/create', [App\Http\Controllers\InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/labreport/generateTemplateData',[
        'uses' => 'App\Http\Controllers\LabReportController@generateTemplateData',
        'as' => 'labreport.generateTemplateData'
    ]);

    Route::post('/smsCampaign/generateTemplateData',[
        'uses' => 'App\Http\Controllers\SmsCampaignController@generateTemplateData',
        'as' => 'smsCampaign.generateTemplateData'
    ]);

    Route::post('/emailCampaign/generateTemplateData',[
        'uses' => 'App\Http\Controllers\EmailCampaignController@generateTemplateData',
        'as' => 'emailCampaign.generateTemplateData'
    ]);

    Route::get('/c/c', [App\Http\Controllers\CurrencyController::class, 'code'])->name('currency.code');

    Route::get('/profile/setting',[
        'uses' => 'App\Http\Controllers\ProfileController@setting',
        'as' => 'profile.setting'
    ]);

    Route::post('/profile/updateSetting',[
        'uses' => 'App\Http\Controllers\ProfileController@updateSetting',
        'as' => 'profile.updateSetting'
    ]);
    Route::get('/profile/password',[
        'uses' => 'App\Http\Controllers\ProfileController@password',
        'as' => 'profile.password'
    ]);

    Route::post('/profile/updatePassword',[
        'uses' => 'App\Http\Controllers\ProfileController@updatePassword',
        'as' => 'profile.updatePassword'
    ]);
    Route::get('/profile/view',[
        'uses' => 'App\Http\Controllers\ProfileController@view',
        'as' => 'profile.view'
    ]);

});

Route::group(['middleware' => ['auth']], function() {

    Route::get('/dashboard',[
    'uses' => 'App\Http\Controllers\DashboardController@index',
    'as' => 'dashboard'
    ]);

    Route::get('/dashboard/get-chart-data', [App\Http\Controllers\DashboardController::class, 'getChartData']);
});

Route::group(['middleware' => ['auth']], function() {

    Route::get('/apsetting',[
    'uses' => 'App\Http\Controllers\ApplicationSettingController@index',
    'as' => 'apsetting'
    ]);

    Route::post('/apsetting/update',[
    'uses' => 'App\Http\Controllers\ApplicationSettingController@update',
    'as' => 'apsetting.update'
    ]);
});

// general Setting
Route::group(['middleware' => ['auth']], function() {

    Route::get('/general',[
    'uses' => 'App\Http\Controllers\GeneralController@index',
    'as' => 'general'
    ]);

    Route::post('/generals',[
    'uses' => 'App\Http\Controllers\GeneralController@edit',
    'as' => 'generals'
    ]);

    Route::post('/general/localisation',[
    'uses' => 'App\Http\Controllers\GeneralController@localisation',
    'as' => 'general.localisation'
    ]);

    Route::post('/general/invoice',[
    'uses' => 'App\Http\Controllers\GeneralController@invoice',
    'as' => 'general.invoice'
    ]);

    Route::post('/general/defaults',[
    'uses' => 'App\Http\Controllers\GeneralController@defaults',
    'as' => 'general.defaults'
    ]);

});

Route::get('/home', function() {
    return redirect()->to('dashboard');
});
