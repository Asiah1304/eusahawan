<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;

use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\LockController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\APIController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventAttendanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportWriterController;
use App\Http\Controllers\SecretariatController;
use App\Http\Controllers\TeacherController;

use App\Http\Controllers\PenaziranController;

use App\Http\Middleware\AuthLock;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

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

Route::get('/send-test-email', function () {
    $toEmail = 'hajaribrahim9a@gmail.com'; // Change to the recipient's email address
    $details = ['title' => 'Test Email from Laravel', 'body' => 'This is a test email sent from Laravel!'];

    Mail::raw("{$details['title']} - {$details['body']}", function ($message) use ($toEmail) {
        $message->to($toEmail)
        ->subject('Laravel SMTP Test Email');
    });

    return 'Email has been sent!';
});

Route::get('/', function () {
    return redirect('login');
});

Route::get('/sectors', [APIController::class, 'getSectors']);
Route::get('/districts', [APIController::class, 'getDistricts']);
Route::get('/states', [APIController::class, 'getStates']);


Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'Login'])->name('user-login');
Route::post('/choose-account', [LoginController::class, 'chooseAccountPost'])->name('choose-account-post');


Route::get('/firstlogin', [LoginController::class, 'firstloginindex'])->name('firstlogin');
Route::post('/firstlogin', [LoginController::class, 'firstLogin'])->name('user-firstlogin');

Route::get('/buipa/login', [LoginController::class, 'adminLogin'])->name('adminLogin');
Route::post('/login/admin', [LoginController::class, 'LoginAdmin'])->name('admin-login');

Route::get('/sign-up', [RegisterController::class, 'Registration'])->name('sign-up');
Route::post('/register', [RegisterController::class, 'Register'])->name('register');
Route::get('/buipa/register', [RegisterController::class, 'registerAdmin'])->name('register-admin');

Route::get('/verify-email/{user_id}', [VerifyEmailController::class, 'verifyEmail'])->name('verify.email');
Route::get('/verify-email-form/{token}', [VerifyEmailController::class, 'VerifyForm'])->name('verify.email.form');


Route::post('/signout', [LogoutController::class, 'signOut'])->name('signout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'forgotPassword'])->name('forgotPassword');
Route::post('/forgot-password', [ForgotPasswordController::class, 'submitForgetPassword'])->name('forgot.password.post');
Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');


Route::get('/events/attendance/{event_id}/{token}', [EventAttendanceController::class, 'attendance'])->name('events.attendance');
Route::post('/events/attendance/check-in', [EventAttendanceController::class, 'checkInWithoutLogin'])->name('events.attendance.post');
Route::get('/certificate/{event_id}', [EventController::class, 'certificate'])->name('certificate');


//Count Notification
Route::get('/eventsCount', [EventController::class, 'eventsCount'])->name('events.count');


Route::middleware(['auth', 'auth.lock'])->group(function () {

    Route::get('/user-profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/account-pending', [UserController::class, 'accountPending'])->name('account-pending');
    Route::get('/download', [DocumentController::class, 'downloadFile']);
    Route::get('/deleteFileUpload/{id}', [DocumentController::class, 'deleteDocumentById'])->name('file.download.delete');

    Route::get('/home', [UserController::class, 'index'])->name('home');
    Route::get('/notice', [UserController::class, 'notice'])->name('notice');
    Route::get('/account-setting', [UserController::class, 'profile'])->name('account-setting');
    Route::get('/admin-setting/{id}', [AdminController::class, 'viewAdmin'])->middleware('can:isAdmin')->name('admin.view.admin.update');
    Route::get('/lock-screen', [LockController::class, 'locked'])->withoutMiddleware('auth.lock')->name('login.locked');
    Route::post('login/locked', [LockController::class, 'unlock'])->withoutMiddleware('auth.lock')->name('login.unlock');
    Route::post('/update-profile/{id}', [UserController::class, 'updateProfile'])->name('update.profile');
    Route::get('/get-region', [UserController::class, 'getRegion']);

    Route::get('/general-document', [DocumentController::class, 'index'])->name('general.document');
    Route::get('/list-document/{type}/{refer}/{id}', [DocumentController::class, 'listDocument'])->name('list.document');
    Route::get('/list-document-event/{type}/{refer}/{id}', [DocumentController::class, 'listDocumentEvent'])->name('list.document.event');
    Route::get('/list-document-download/{type}/{refer}/{id}', [DocumentController::class, 'listDocumentDownload'])->name('list.document.download');

    Route::get('/list-event/{id}', [UserController::class, 'listEvent'])->name('list.event');
    Route::get('/list-report/event/{id}', [UserController::class, 'listReportEvent'])->name('list.report.event');

    Route::get('/events', [EventController::class, 'index'])->name('get.list.events');

    Route::prefix('/reports')->middleware('can:isUserAndAdmin')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('get.list.reports');
        Route::post('/', [ReportController::class, 'uploadFile'])->name('report.file.post');
        Route::get('/review-report/{id}', [ReportController::class, 'reviewReport'])->name('event.review.report');
        Route::get('/list-participants-attendance/{event_id}', [ReportController::class, 'listAttendance'])->name('event.report.attendance.list');
        Route::get('/list-participants-mark/{event_id}', [ReportController::class, 'listAttendeesMark'])->name('event.report.mark.list');
        Route::get('/view-marks-details/{attendee_id}', [ReportController::class, 'viewPenaziranDetails'])->name('event.report.mark.view');

        Route::get('/sekolah', [ReportController::class, 'indexSekolah'])->name('get.list.reports.sekolah');
        Route::get('/user-report', [ReportController::class, 'indexUser'])->name('get.list.reports.user');
        Route::get('/user-report/user-details/{id}', [ReportController::class, 'indexUserDetails'])->name('get.details.user');
        Route::get('/usahawan', [ReportController::class, 'indexUsahawan'])->name('get.list.reports.usahawan');
        Route::get('/event-report/event-details/{id}', [ReportController::class, 'indexEvent'])->name('get.details.event');
        Route::get('/full-report/{id}', [ReportController::class, 'generateFullReport'])->name('reports.full-report');
        Route::get('/report-naziran/{event_id}/{participant_id}', [ReportController::class, 'generateNaziranPDF'])->name('reports.report-naziran');


        Route::get('/report-writer', [ReportWriterController::class, 'index'])->name('get.reports.writer');
        Route::post('/report-writer/get-fields', [ReportWriterController::class, 'getFields'])->name('report.getFields');
        Route::post('/report-writer/get-joins', [ReportWriterController::class, 'getAvailableJoins'])->name('report.getJoins');
        Route::post('/report-writer/generate-report', [ReportWriterController::class, 'generateReport'])->name('report.generate');

        Route::get('/download-template', function () {
            $filePath = 'templates/template-laporan.docx'; // Lokasi fail dalam storage
            $fileName = 'template-laporan.docx'; // Nama fail untuk pengguna
            
            if (Storage::exists($filePath)) {
                return Storage::download($filePath, $fileName);
            } else {
                abort(404, 'Template tidak dijumpai.');
            }
        })->name('download.template.report-writer');

        Route::post('/list-generated-report', [ReportWriterController::class, 'listGeneratedReport'])->name('list.report.generated');
    });




    Route::middleware('can:isSecretariatAndAdmin')->group(function () {
        Route::post('general-uploads', [DocumentController::class, 'uploadFile'])->name('upload.post.file.general');
        Route::post('general-uploads-event', [DocumentController::class, 'uploadFileEvent'])->name('upload.post.file.general.event');
        Route::get('/create-events', [EventController::class, 'create'])->name('create.events');
        Route::post('/create-events', [EventController::class, 'createEvent'])->name('create.events.post');

        Route::prefix('/events')->group(function () {
            Route::post('/change-penazir/{id}', [EventController::class, 'changePenazir'])->name('events.penazir.change');
            Route::get('/ongoing-events', [EventController::class, 'ongoingEvent'])->name('events.ongoing');
            Route::get('/closed-events', [EventController::class, 'closedEvent'])->name('events.closed');
            Route::post('/event-summary', [EventController::class, 'finishedEvent'])->name('events.finished');
            Route::post('/save-report-images', [EventController::class, 'saveReportImages'])->name('events.save.images');
            /***************QR LINK */
            Route::get('/attendance-links/{event_id}', [EventController::class, 'attendanceLink'])->name('events.attendance.link');
            Route::get('/attendance-forceClose/{event_id}', [EventController::class, 'attendanceLink'])->name('events.attendance.force');
            Route::get('/create-attendance/{event_id}', [EventController::class, 'createAttendance'])->name('events.ongoing.attendance.create');
            Route::post('/update-qr-event/{qr_id}', [EventController::class, 'editAttendance'])->name('events.ongoing.attendance.edit');
            Route::get('/print-qrcode-attendance/{event_id}', [EventController::class, 'printQRCodeAttendance'])->name('events.print.qrcode.attendance');
            Route::get('/list-attendance-links/{event_id}', [EventController::class, 'listAttendanceLink'])->name('events.list.attendance.link');
            Route::get('/attendance-link/{qr_id}', [EventController::class, 'viewAttendanceLink'])->name('events.attendance.link.view');
            Route::get('/attendance-participants/{event_id}/{qr_id}', [EventController::class, 'viewAttendanceParticipants'])->name('events.attendance.participants.view');
            Route::get('/list-attendance-participants/{event_id}/{qr_id}', [EventController::class, 'listAttendanceParticipants'])->name('events.attendance.participants.list');
            Route::get('/attendance-all-participants/{event_id}', [EventController::class, 'viewAttendanceAllParticipants'])->name('events.attendance.all.participants.view');
            Route::get('/list-attendance-all-participants/{event_id}', [EventController::class, 'listAttendanceAllParticipants'])->name('events.attendance.all.participants.list');
            Route::get('/list-registrants/{event_id}/{qr_id}', [EventController::class, 'listRegistrants'])->name('events.registrants.list');
            Route::get('/admin-attends/{qr_id}/{user_id}', [EventController::class, 'adminAttendance'])->name('events.admin.attends');
            /******************** */

            Route::get('/list-all-participants/{event_id}', [EventController::class, 'listAllParticipants'])->name('events.all.participants.list');

            Route::get('/update-events/{id}', [EventController::class, 'updateEvent'])->name('update.events');
            Route::get('/view-events/{id}', [EventController::class, 'viewEvent'])->name('view.events');
            Route::get('/list-ongoing-events', [EventController::class, 'listOngoingEvent'])->name('events.list.ongoing');
            Route::get('/list-closed-events', [EventController::class, 'listClosedEvent'])->name('event.list.closed');
            Route::get('/list-finished-events', [EventController::class, 'listFinishedEvent'])->name('event.list.finished');

            Route::get('/list-draft-events', [EventController::class, 'draftEvent'])->name('event.list.draft');
            Route::get('/list-pending-events', [EventController::class, 'pendingEvent'])->name('event.list.pending');
            Route::get('/list-approve-events', [EventController::class, 'approveEvent'])->name('event.list.approve');
            Route::get('/list-pending-reject-events', [EventController::class, 'pendingRejectEvent'])->name('event.list.pending.reject');
            Route::get('/list-reject-events', [EventController::class, 'rejectEvent'])->name('event.list.reject');
            Route::get('/list-penazir-progress/{event_id}', [EventController::class, 'listPenazirProgress'])->name('event.list.penazir.progress');
            Route::get('/create-report/{id}', [EventController::class, 'createReport'])->name('event.create.report');
            Route::get('/reports', [EventController::class, 'reportEvent'])->name('event.report');
            Route::get('/pending-events', [EventController::class, 'pendingEvent'])->name('pending.events');
            Route::get('/event-action/{action}/{id}', [EventController::class, 'eventAction'])->name('events.method.action');
            Route::get('/delete-event/{id}', [EventController::class, 'deleteEvent'])->name('events.method.delete');
            Route::get('/registrations', [EventController::class, 'registrations'])->name('events.registrations');
            Route::get('/attendees-approval/{action}', [EventController::class, 'approvalAttendees'])->name('events.register.attendees.approval');
            Route::get('/register-action/{action}/{id}', [EventController::class, 'registerAction'])->name('events.registrations.action');
            Route::post('/register-action/{action}', [EventController::class, 'registerActionPost'])->name('events.registrations.action.post');
            Route::get('/download-receipt/{id}', [EventController::class, 'downloadReceipt'])->name('events.registrations.download');

            /*****Certificate*****/
            Route::get('/certificate-links/{event_id}', [EventController::class, 'certificateLink'])->name('event.certificate.link');
            Route::get('/create-certificate/{event_id}', [EventController::class, 'createCertificate'])->name('event.certificate.create');
        });
    });

    Route::middleware('can:isNotAdmin')->group(function () {
        Route::get('/events/my-events', [EventController::class, 'myEvents'])->name('event.my.events');
        Route::post('/event/register/{event_id}/{id}', [EventController::class, 'registerEvent'])->name('register.events');
        Route::post('/event/register/{event_id}', [EventController::class, 'registerEventUsers'])->name('register.events.users');
        // Route::resource('users','UserController');
    });

    Route::get('/certificate-user', [EventController::class, 'certificateUser'])->name('certificate.user');
    Route::get('/list-certificate-user', [EventController::class, 'listCertificateUser'])->name('list.user.certificate.');


    Route::get('/company', [CompanyController::class, 'index'])->name('company.details.get');
    Route::post('/company', [CompanyController::class, 'create'])->name('company.details.post');
    Route::get('/company-archive', [CompanyController::class, 'companyArchive'])->name('company.archive.details.get');
    Route::post('/company-archive', [CompanyController::class, 'createCompanyArchive'])->name('company.archive.details.post');
    Route::post('/company-archive/{company_id}', [CompanyController::class, 'updateCompanyArchive'])->name('company.archive.details.update');
    Route::get('/institution-company', [CompanyController::class, 'companyInstitution'])->name('company.details.institution');
    Route::get('/list-institution-company', [CompanyController::class, 'listCompanyInstitution'])->name('list.company.institution');
    Route::post('/company/update/{id}', [CompanyController::class, 'createUpdate'])->name('company.update.post');
    Route::post('/company/update/positions/{id}', [CompanyController::class, 'createUpdatePositions'])->name('company.update.positions.post');
    Route::post('/company-uploads', [CompanyController::class, 'uploadFile'])->name('upload.post.file.company');
    Route::post('/company/create-product', [CompanyController::class, 'createProduct'])->name('company.product.create');
    Route::get('/company/list-product/{company_id}', [CompanyController::class, 'listProducts'])->name('company.product.list');
    Route::get('/company/delete-product/{id}', [CompanyController::class, 'deleteProducts'])->name('company.product.delete');
    Route::get('/company-certificate/{company_id}', [CompanyController::class, 'certificate'])->name('company.certificate');
    Route::get('/company/download-sijil', [CompanyController::class, 'downloadSijil'])->name('company.sijil.download');
    Route::get('/company-pending', [CompanyController::class, 'companyPending'])->name('company.pending');
    Route::post('/addcompanymember', [CompanyController::class, 'addCompanyMember'])->name('add.company.member');

    Route::middleware('can:isAdminSecTeacher')->group(function () {
        Route::get('/company-list-approved', [CompanyController::class, 'companyListApproved'])->name('company.list.approved');
        Route::get('/company-list-pending', [CompanyController::class, 'companyListPending'])->name('company.list.pending');
        Route::get('/company-list-closed', [CompanyController::class, 'companyListClosed'])->name('company.list.closed');
        Route::get('/companies', [CompanyController::class, 'companies'])->name('company.view');
        Route::get('/company-detail/{company_id}', [CompanyController::class, 'companyDetail'])->name('company.details');
        Route::post('/company-detail', [CompanyController::class, 'companyDetailPost'])->name('company.detail.post');
        Route::get('/list-company-members/{id}', [CompanyController::class, 'listCompanyMembers'])->name('company.members.list');
        Route::get('/companies-institution', [CompanyController::class, 'companiesInstitution'])->name('company.institution.view');
    });

    Route::prefix('/penazirans')->middleware('can:isNotUser')->group(function () {
        Route::get('/', [PenaziranController::class, 'index'])->name('penaziran.index');
        Route::get('list-participants/{event_id}', [PenaziranController::class, 'penaziranProcess'])->name('penaziran.event.index');
        Route::get('/create-penaziran/{id}', [PenaziranController::class, 'create'])->name('penaziran.event.create');
        Route::post('/penaziran-mark', [PenaziranController::class, 'createAttendessMark'])->name('event.penaziran.mark.post');
        Route::get('/liFst-event', [PenaziranController::class, 'listEventAnugerah'])->name('event.list.anugerah');
        Route::get('/list-attendees-event/{event_id}', [PenaziranController::class, 'listPenaziranProcess'])->name('event.penaziran.attendees.list');
        Route::get('/penaziran-details/{id}', [PenaziranController::class, 'viewPenaziranDetails'])->name('event.penaziran.details.view');
    });

    Route::prefix('/mye-usahawan')->group(function () {

        Route::middleware('can:isSecretariatAndAdmin')->group(function () {

            Route::get('/pending-user', [AdminController::class, 'pendingUser'])->name('eusahawan.user.pending');
            Route::get('/list-pending-user', [AdminController::class, 'listPendingUser'])->name('myeusahawan.user-pending');
            Route::get('/list-all-user', [AdminController::class, 'listAllUser'])->name('myeusahawan.user-all');
            Route::get('/admin-action/{action}/{id}', [AdminController::class, 'AdminActionUser'])->name('myeusahawan.admin-action');
            Route::get('/admin-action/institute/{action}/{id}', [AdminController::class, 'AdminActionInstitute'])->name('myeusahawan.admin-action.Institute');

            Route::post('/assign-supervision/{id}', [AdminController::class, 'assignSupervision'])->name('eusahawan.assign.supervision');
            Route::get('/list-pending-institution', [AdminController::class, 'listPendingInstitution'])->name('myeusahawan.institution.pending.list');
            Route::get('/pending-institution', [AdminController::class, 'pendingInstitution'])->name('myeusahawan.institution.pending');
        });


        /** FUNCTION SECRETARIAT AND ADMIN */
        Route::middleware('can:isSecretariatAndAdmin')->group(function () {

            Route::get('/list-active-institution', [AdminController::class, 'listActiveInstitution'])->name('myeusahawan.institution.active.list');
            Route::get('/report-institution', [AdminController::class, 'reportInstitution'])->name('myeusahawan.institution.report.list');
            Route::get('/list-active-user/{category}', [UserController::class, 'listUsers'])->name('myeusahawan.user.list-users');
            Route::get('/list-active-usahawan/{category}', [UserController::class, 'listUsahawan'])->name('myeusahawan.user.list-usahawan');
            Route::get('/list-pending-user/{category}', [UserController::class, 'listPendingUsers'])->name('myeusahawan.user.list-pending-users');
            Route::get('/list-banned-user/{category}', [UserController::class, 'listBannedUsers'])->name('myeusahawan.user.list-banned-users');
            Route::get('/user/{id}', [UserController::class, 'userDetail'])->name('view.user.detail');

            Route::get('/register-institution', [InstitutionController::class, 'registerInstitution'])->name('myeusahawan.institution.register-institution');
            Route::post('/register-institution', [InstitutionController::class, 'createInstitution'])->name('myeusahawan.institution.post.register-institution');
            Route::get('/list-institution', [InstitutionController::class, 'listInstitution'])->name('myeusahawan.institution.list-institution');
            Route::get('/view-list-institution', [InstitutionController::class, 'viewListInstitution'])->name('myeusahawan.institution.view-list-institution');
            Route::get('/update-institution/{id}', [InstitutionController::class, 'updateInstitution'])->name('myeusahawan.institution.update-institution');
            Route::post('/update-institution/{id}', [InstitutionController::class, 'updateInstitution'])->name('myeusahawan.institution.update-post-institution');

            Route::get('/teachers', [AdminController::class, 'activeUsers'])->name('eusahawan.active.teacher');
            Route::get('/students', [AdminController::class, 'activeUsers'])->name('eusahawan.active.student');
            Route::get('/entrepreneurs', [AdminController::class, 'activeUsers'])->name('eusahawan.active.entrepreneur');
            Route::get('/instructors', [AdminController::class, 'activeUsers'])->name('eusahawan.active.instructor');
            Route::get('/secretariats', [AdminController::class, 'activeUsers'])->name('eusahawan.active.secretariat');
            Route::get('/student/{id}', [UserController::class, 'userDetail'])->name('eusahawan.active.student.detail');
            Route::get('/entrepreneur/{id}', [UserController::class, 'userDetail'])->name('eusahawan.active.entrepreneur.detail');
            Route::get('/instructor/{id}', [UserController::class, 'userDetail'])->name('eusahawan.active.instructor.detail');
            Route::get('/secretariat/{id}', [UserController::class, 'userDetail'])->name('eusahawan.active.secretariat.detail');
            Route::get('/teacher/{id}', [UserController::class, 'userDetail'])->name('eusahawan.active.teacher.detail');

            Route::get('/list-active-institution', [AdminController::class, 'listActiveInstitution'])->name('myeusahawan.institution.active.list');
            Route::get('/inactive-user', [UserController::class, 'inactiveUser'])->name('eusahawan.user.inactive');
            Route::get('/list-inactive-user', [UserController::class, 'listInactiveUsers'])->name('myeusahawan.user.list-inactive-users');
            Route::get('/user/{id}', [UserController::class, 'userDetail'])->name('view.user.detail');

            Route::get('/banned/student/{id}', [UserController::class, 'userBanned'])->name('eusahawan.active.student.banned');
            Route::get('/banned/entrepreneur/{id}', [UserController::class, 'userBanned'])->name('eusahawan.active.entrepreneur.banned');
            Route::get('/banned/instructor/{id}', [UserController::class, 'userBanned'])->name('eusahawan.active.instructor.banned');
            Route::get('/banned/secretariat/{id}', [UserController::class, 'userBanned'])->name('eusahawan.active.secretariat.banned');
            Route::get('/banned/teacher/{id}', [UserController::class, 'userBanned'])->name('eusahawan.active.teacher.banned');

            Route::get('/permitted/student/{id}', [UserController::class, 'userPermitted'])->name('eusahawan.active.student.permitted');
            Route::get('/permitted/entrepreneur/{id}', [UserController::class, 'userPermitted'])->name('eusahawan.active.entrepreneur.permitted');
            Route::get('/permitted/instructor/{id}', [UserController::class, 'userPermitted'])->name('eusahawan.active.instructor.permitted');
            Route::get('/permitted/secretariat/{id}', [UserController::class, 'userPermitted'])->name('eusahawan.active.secretariat.permitted');
            Route::get('/permitted/teacher/{id}', [UserController::class, 'userPermitted'])->name('eusahawan.active.teacher.permitted');

            Route::get('/approved/teacher/{id}', [UserController::class, 'userApproved'])->name('eusahawan.active.teacher.approved');


            Route::post('/register/teacher', [RegisterController::class, 'registerTeacher'])->name('eusahawan.register.teacher');
            Route::post('/register/secreteriat', [RegisterController::class, 'registerSecreteriat'])->name('eusahawan.register.secreteriat');

            Route::get('/list-penaziran-report/{auditor_id}', [PenaziranController::class, 'listPenaziranByPenazir'])->name('myeusahawan.penaziran.report.list');
            Route::get('/penaziran-details/{id}', [PenaziranController::class, 'viewPenaziranDetails'])->name('myeusahawan.epenaziran.details.view');
        });


        Route::middleware('can:isAdminSecTeacher')->group(function () {
            Route::get('/institution/{id}', [InstitutionController::class, 'viewInstitution'])->name('myeusahawan.institution.view-institutions');
            Route::get('/list-student-teacher/{id}', [InstitutionController::class, 'listStudentTeacher'])->name('myeusahawan.institution.students.list');
            Route::get('/download-sijil/{id}', [InstitutionController::class, 'downloadSijil'])->name('myeusahawan.institution.certificate');

        });

        Route::middleware('can:isTutor')->group(function () {

            #**********Register********#
            Route::post('/register/student', [RegisterController::class, 'registerStudent'])->name('eusahawan.register.student');
            Route::post('/upgrade/student', [RegisterController::class, 'upgradeStudent'])->name('eusahawan.upgrade.student');
            Route::get('/my-institution/{institution:name}', [InstitutionController::class, 'myInstitution'])->name('myeusahawan.institution.my-institution');

            #*********Supervisor***********#
            Route::get('/supervisor-user/{category}', [InstitutionController::class, 'viewSupervisor'])->name('myeusahawan.institution.supervisor.view');
            Route::get('/list-supervisor-user/{category}', [InstitutionController::class, 'listSupervisor'])->name('myeusahawan.institution.supervisor.list');
            Route::get('/supervision-student/{id}', [UserController::class, 'userDetail'])->middleware('can:isTeacher')->name('eusahawan.supervisor.student.detail');
            Route::get('/supervision-entrepreneur/{id}', [UserController::class, 'userDetail'])->name('eusahawan.supervisor.entrepreneur.detail');
        });

        Route::middleware('can:isNotUser')->group(function () {
            Route::get('/institution/{id}', [InstitutionController::class, 'viewInstitution'])->name('myeusahawan.institution.view-institution');
            Route::get('/select-institution/{id}', [UserController::class, 'updateInstitutionIstutor'])->name('myeusahawan.institution.select-institution');
            Route::post('/select-institution/{id}', [UserController::class, 'updateInstitutionIstutor'])->name('myeusahawan.institution.select-post-institution');
            Route::get('/list-ditazir-report/{user_id}', [PenaziranController::class, 'listPenaziranByDitazir'])->name('myeusahawan.ditazir.report.list');
        });

        /** FUNCTION UPGRADE USER YEAR AND GRADE */
        Route::get('/upgrade/{id}', [Institution::class, 'upgradeYear'])->name('upgrade.year');


        Route::get('/institutions', [InstitutionController::class, 'index']);
        Route::get('/pending-institution', function () {
            return view('eusahawan.institution.pending');
        });
    });

    Route::prefix('/admin-tools')->middleware('can:isAdmin')->group(function () {
        Route::get('/system-settings', [AdminController::class, 'systemSettings'])->name('admin.settings.system');
        Route::post('/system-settings', [AdminController::class, 'createSystemSettings'])->name('admin.settings.system.post');
        Route::post('/certificates/store', [AdminController::class, 'certificateStore'])->name('certificates.store');
        Route::get('/list-system-settings/{category}', [AdminController::class, 'listSystemSettings'])->name('admin.settings.system.list');
        Route::get('/delete-system-settings/{category}/{id}', [AdminController::class, 'deleteSystemSettings'])->name('admin.settings.system.delete');

        Route::get('/create-admin', [AdminController::class, 'createAdminView'])->name('admin.create.admin.new');
        Route::post('/create-admin', [AdminController::class, 'createAdmin'])->name('admin.create.admin.post');
        Route::get('/list-admin', [AdminController::class, 'listAdmin'])->name('admin.list.admin');
        Route::get('/get-list-admin', [AdminController::class, 'getlistAdmin'])->name('admin.get.list.admin');
        Route::get('/admin/{id}', [AdminController::class, 'viewAdmin'])->name('admin.view.admin.view');
        Route::post('/update-admin', [AdminController::class, 'updateAdmin'])->name('admin.update.admin');

        Route::get('/finance-settings', [AdminController::class, 'financeSettings'])->name('admin.finance.system.view');
        Route::get('/list-finance-settings/{category}', [AdminController::class, 'listFinanceSettings'])->name('admin.finance.system.list');
        Route::post('/finance-settings', [AdminController::class, 'createFinanceSettings'])->name('admin.finance.setting.post');

        Route::get('/signboard-settings', [AdminController::class, 'signboardSettings'])->name('admin.settings.signboard');
        Route::post('/signboard-settings', [AdminController::class, 'createSignboardSettings'])->name('admin.settings.signboard.post');
        Route::get('/list-signboard-settings', [AdminController::class, 'listSignboardSettings'])->name('admin.settings.signboard.list');
        Route::get('/delete-signboard-settings/{id}', [AdminController::class, 'deleteSignboardSettings'])->name('admin.settings.signboard.delete');
    });
});
