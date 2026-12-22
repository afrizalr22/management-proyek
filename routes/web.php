<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Livewire\Owner\Dashboard as OwnerDashboard;
use App\Livewire\Mandor\Dashboard as MandorDashboard;
use App\Livewire\Pekerja\Dashboard as PekerjaDashboard;

// Clients
use App\Livewire\Owner\Clients\Index as ClientsIndex;
use App\Livewire\Owner\Clients\Show as ClientsShow;
use App\Livewire\Owner\Clients\Create as ClientsCreate;
use App\Livewire\Owner\Clients\Edit as ClientsEdit;

// Projects
use App\Livewire\Owner\Projects\Index as ProjectsIndex;
use App\Livewire\Owner\Projects\Show as ProjectsShow;
use App\Livewire\Owner\Projects\Create as ProjectCreate;
use App\Livewire\Owner\Projects\Delete as ProjectsDelete;
use App\Livewire\Owner\Projects\Cancel as ProjectsCancel;
use App\Livewire\Owner\Projects\Edit as ProjectEdit;

// Quotations
use App\Livewire\Owner\Quotations\Create as QuotationsCreate;
use App\Livewire\Owner\Quotations\Show as QuotationsShow;
use App\Livewire\Owner\Quotations\Edit as QuotationsEdit;
use App\Livewire\Owner\Quotations\Delete as QuotationsDelete;
use App\Livewire\Owner\Quotations\Index as QuotationsIndex;

// Invoices
use App\Livewire\Owner\Invoices\Index as InvoicesIndex;
use App\Livewire\Owner\Invoices\Create as InvoicesCreate;
use App\Livewire\Owner\Invoices\Edit as InvoicesEdit;
use App\Livewire\Owner\Invoices\Show as InvoicesShow;

// Delivery Orders
use App\Livewire\Owner\DeliveryOrders\Index as DeliveryOrdersIndex;
use App\Livewire\Owner\DeliveryOrders\Create as DeliveryOrdersCreate;
use App\Livewire\Owner\DeliveryOrders\Show as DeliveryOrdersShow;
use App\Livewire\Owner\DeliveryOrders\Edit as DeliveryOrdersEdit;

// Monitoring
use App\Livewire\Owner\Monitoring\Index as MonitoringIndex;
use App\Livewire\Owner\Monitoring\Show as MonitoringShow;
use App\Livewire\Owner\Monitoring\Documentation as MonitoringDocumentation;

// Users
use App\Livewire\Owner\Users\Index as UsersIndex;
use App\Livewire\Owner\Users\Create as UsersCreate;
use App\Livewire\Owner\Users\Edit as UsersEdit;
use App\Livewire\Owner\Users\Show as UsersShow;


use App\Livewire\Mandor\Profile as MandorProfile;
use App\Livewire\Mandor\Projects\Index as MandorProjectsIndex;
use App\Livewire\Mandor\Projects\Show as MandorProjectsShow;

use App\Livewire\Mandor\WorkProgress\Index as MandorWorkProgressIndex;
use App\Livewire\Mandor\WorkProgress\Projects as MandorWorkProgressProjects;

use App\Livewire\Mandor\Documentations\Index as MandorDocumentationsIndex;

use App\Livewire\Mandor\DailyReports\Index as MandorDailyReportsIndex;
use App\Livewire\Mandor\DailyReports\Show as MandorDailyReportsShow;
use App\Livewire\Mandor\DailyReports\Edit as MandorDailyReportsValidation;


use App\Livewire\Pekerja\Tasks\Index as PekerjaTaskIndex;
use App\Livewire\Pekerja\Schedules\Index as PekerjaScheduleIndex;

use App\Livewire\Pekerja\Documentation\Index as PekerjaDocumentationIndex;
use App\Livewire\Pekerja\Documentation\Create as PekerjaDocumentationCreate;

use App\Livewire\Pekerja\Report\Index as PekerjaReportIndex;
use App\Livewire\Pekerja\Report\Create as PekerjaReportCreate;
use App\Livewire\Pekerja\Report\Show as PekerjaReportShow;
use App\Livewire\Pekerja\Report\Edit as PekerjaReportEdit;

use App\Livewire\Pekerja\Profile\Index as PekerjaProfileIndex;


use App\Http\Controllers\Owner\QuotationPdfController;
use App\Http\Controllers\Owner\InvoicePdfController;
use App\Http\Controllers\Owner\DeliveryOrderPdfController;

use App\Http\Controllers\Owner\WorkCompletionReportPdfController;
use App\Livewire\Owner\WorkCompletionReports\Index as OwnerWorkCompletionReportIndex;

use App\Livewire\Owner\Profile as Profile;

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| Owner Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:owner',])->group(function () {

    Route::get('/owner/dashboard',OwnerDashboard::class)->name('owner.dashboard');

    Route::get('/profile',Profile::class)->name('owner.profile');


Route::prefix('owner/projects')
    ->name('owner.projects.')
    ->group(function () {
        Route::get('/', ProjectsIndex::class)
            ->name('index');

        Route::get('/create', ProjectCreate::class)
            ->name('create');

        Route::get(
            '/quotation/{quotation}/create',
            ProjectCreate::class
        )
            ->whereNumber('quotation')
            ->name('create-from-quotation');

        Route::get('/{project}/edit', ProjectEdit::class)
            ->whereNumber('project')
            ->name('edit');

        Route::get('/{project}/delete', ProjectsDelete::class)
            ->whereNumber('project')
            ->name('delete');

        Route::get('/{project}/cancel', ProjectsCancel::class)
            ->whereNumber('project')
            ->name('cancel');

        Route::get('/{project}', ProjectsShow::class)
            ->whereNumber('project')
            ->name('show');
    });

Route::prefix('quotations')
    ->name('owner.quotations.')
    ->group(function () {
        Route::get('/', QuotationsIndex::class)
            ->name('index');

        Route::get(
            '/{quotation}/pdf/preview',
            [
                QuotationPdfController::class,
                'preview',
            ]
        )
            ->whereNumber('quotation')
            ->name('preview');

        Route::get(
            '/{quotation}/pdf/download',
            [
                QuotationPdfController::class,
                'download',
            ]
        )
            ->whereNumber('quotation')
            ->name('download');

        Route::get('/create', QuotationsCreate::class)
            ->name('create');

        Route::get('/{quotation}/edit', QuotationsEdit::class)
            ->whereNumber('quotation')
            ->name('edit');

        Route::get('/{quotation}/delete', QuotationsDelete::class)
            ->whereNumber('quotation')
            ->name('delete');

        Route::get('/{quotation}', QuotationsShow::class)
            ->whereNumber('quotation')
            ->name('show');
    });

    // BAPP
Route::prefix('work-completion-reports')
    ->name('owner.work-completion-reports.')
    ->group(function (): void {
        Route::get('/', OwnerWorkCompletionReportIndex::class)
            ->name('index');

        Route::get(
            '/{report}/pdf/{mode}',
            WorkCompletionReportPdfController::class
        )
            ->whereNumber('report')
            ->whereIn('mode', ['preview', 'download'])
            ->name('pdf');

        Route::get(
            '/{report}/signed-pdf/{mode}',
            [WorkCompletionReportPdfController::class, 'signed']
        )
            ->whereNumber('report')
            ->whereIn('mode', ['preview', 'download'])
            ->name('signed-pdf');
    });

Route::prefix('invoices')
    ->name('owner.invoices.')
    ->group(function (): void {
        Route::get('/', InvoicesIndex::class)
            ->name('index');

            Route::get(
            '/{invoice}/pdf/preview',
            [
                InvoicePdfController::class,
                'preview',
            ]
        )
            ->whereNumber('invoice')
            ->name('preview');

        Route::get(
            '/{invoice}/pdf/download',
            [
                InvoicePdfController::class,
                'download',
            ]
        )
            ->whereNumber('invoice')
            ->name('download');

        Route::get('/create', InvoicesCreate::class)
            ->name('create');

        Route::get('/{invoice}/edit', InvoicesEdit::class)
            ->whereNumber('invoice')
            ->name('edit');

        Route::get('/{invoice}', InvoicesShow::class)
            ->whereNumber('invoice')
            ->name('show');
    });

    Route::prefix('delivery-orders')
    ->name('owner.delivery-orders.')
    ->group(function (): void {
        Route::get(
            '/',
            DeliveryOrdersIndex::class
        )->name('index');

        Route::get(
    '/{deliveryOrder}/pdf/preview',
    [
        DeliveryOrderPdfController::class,
        'preview',
    ]
    )
        ->whereNumber('deliveryOrder')
        ->name('preview');

    Route::get(
        '/{deliveryOrder}/pdf/download',
        [
            DeliveryOrderPdfController::class,
            'download',
        ]
    )
        ->whereNumber('deliveryOrder')
        ->name('download');

        Route::get(
            '/create',
            DeliveryOrdersCreate::class
        )->name('create');

        Route::get(
            '/{deliveryOrder}/edit',
            DeliveryOrdersEdit::class
        )
            ->whereNumber('deliveryOrder')
            ->name('edit');

        Route::get(
            '/{deliveryOrder}',
            DeliveryOrdersShow::class
        )
            ->whereNumber('deliveryOrder')
            ->name('show');
    });

    Route::prefix('monitoring')->name('owner.monitoring.')->group(function () {
            Route::get('', MonitoringIndex::class)->name('index');
            Route::get('/projects/{project}', MonitoringShow::class)
                ->whereNumber('project')
                ->name('show');

            Route::get('/{project}/documentation', MonitoringDocumentation::class)
                ->whereNumber('project')
                ->name('documentation');
        });
});

Route::middleware(['auth', 'role:owner|admin'])->group(function (): void {
    Route::prefix('clients')
    ->name('owner.clients.')
    ->group(function () {
        Route::get('/', ClientsIndex::class)
            ->name('index');

        Route::get('/create', ClientsCreate::class)
            ->name('create');

        Route::get('/{client}/edit', ClientsEdit::class)
            ->whereNumber('client')
            ->name('edit');

        Route::get('/{client}', ClientsShow::class)
            ->whereNumber('client')
            ->name('show');
    });

    // User Management: Owner dan Admin hanya dapat melihat.
Route::prefix('users')
    ->name('owner.users.')
    ->group(function (): void {
        Route::get('/', UsersIndex::class)
            ->name('index');

        Route::get('/{user}', UsersShow::class)
            ->whereNumber('user')
            ->name('show');
    });
});

// User Management: Admin memiliki akses CRUD.
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/users')
    ->name('admin.users.')
    ->group(function (): void {
        Route::get('/create', UsersCreate::class)
            ->name('create');

        Route::get('/{user}/edit', UsersEdit::class)
            ->whereNumber('user')
            ->name('edit');
    });

Route::get(
    '/admin/document-archives',
    \App\Livewire\Admin\DocumentArchives\Index::class
)
    ->middleware(['auth', 'role:admin'])
    ->name('admin.document-archives.index');

    Route::middleware(['auth', 'role:admin'])
        ->prefix('admin/document-archives')
        ->name('admin.document-archives.')
        ->group(function (): void {
            Route::get('/upload', \App\Livewire\Admin\DocumentArchives\Index::class)
                ->name('upload');

            Route::get('/quotations', \App\Livewire\Admin\DocumentArchives\Index::class)
                ->name('quotations.index');

            Route::get('/invoices', \App\Livewire\Admin\DocumentArchives\Index::class)
                ->name('invoices.index');
            Route::get(
                '/{archive}/preview',
                [\App\Http\Controllers\Admin\DocumentArchiveFileController::class, 'preview']
            )->whereNumber('archive')->name('preview');

            Route::get(
                '/{archive}/download',
                [\App\Http\Controllers\Admin\DocumentArchiveFileController::class, 'download']
            )->whereNumber('archive')->name('download');

            Route::get(
                '/quotations/{quotation}/preview',
                [QuotationPdfController::class, 'preview']
            )->whereNumber('quotation')->name('quotations.preview');

            Route::get(
                '/quotations/{quotation}/download',
                [QuotationPdfController::class, 'download']
            )->whereNumber('quotation')->name('quotations.download');

            Route::get(
                '/invoices/{invoice}/preview',
                [InvoicePdfController::class, 'preview']
            )->whereNumber('invoice')->name('invoices.preview');

            Route::get(
                '/invoices/{invoice}/download',
                [InvoicePdfController::class, 'download']
            )->whereNumber('invoice')->name('invoices.download');

            /*
|--------------------------------------------------------------------------
| Arsip BAPP
|--------------------------------------------------------------------------
*/

Route::get(
    '/bapp',
    \App\Livewire\Admin\DocumentArchives\Index::class
)->name('bapp.index');

Route::get(
    '/bapp/{report}/pdf/{mode}',
    WorkCompletionReportPdfController::class
)
    ->whereNumber('report')
    ->whereIn('mode', ['preview', 'download'])
    ->name('bapp.pdf');

Route::get(
    '/bapp/{report}/signed-pdf/{mode}',
    [WorkCompletionReportPdfController::class, 'signed']
)
    ->whereNumber('report')
    ->whereIn('mode', ['preview', 'download'])
    ->name('bapp.signed-pdf');
    });

    Route::get('/admin/worker-schedules', \App\Livewire\Admin\WorkerSchedules\Index::class)
    ->middleware(['auth', 'role:admin'])
    ->name('admin.worker-schedules.index');


/*
|--------------------------------------------------------------------------
| Mandor Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:mandor',
])->group(function (): void {
    Route::get(
        '/mandor/dashboard',
        MandorDashboard::class
    )->name('mandor.dashboard');

    Route::get(
        '/mandor/profile',
        MandorProfile::class
    )->name('mandor.profile');

    Route::get(
        '/projects',
        MandorProjectsIndex::class
    )->name('mandor.projects.index');

    Route::get(
        '/projects/{project}',
        MandorProjectsShow::class
    )
        ->whereNumber('project')
        ->name('mandor.projects.show');

    Route::get(
        '/mandor/work-progress',
        MandorWorkProgressProjects::class
    )->name('mandor.work-progress.index');

    Route::get(
        '/projects/{project}/work-progress',
        MandorWorkProgressIndex::class
    )
        ->whereNumber('project')
        ->name('mandor.projects.work-progress.index');

    Route::get(
        '/mandor/documentations',
        MandorDocumentationsIndex::class
    )->name('mandor.documentations.index');

    Route::get(
        '/projects/{project}/documentations',
        MandorDocumentationsIndex::class
    )
        ->whereNumber('project')
        ->name('mandor.projects.documentations.index');

    Route::get(
        '/daily-reports',
        MandorDailyReportsIndex::class
    )->name('mandor.daily-reports.index');

    Route::get(
        '/daily-reports/{report}',
        MandorDailyReportsShow::class
    )
        ->whereNumber('report')
        ->name('mandor.daily-reports.show');

    Route::get(
        '/daily-reports/{report}/validate',
        MandorDailyReportsValidation::class
    )
        ->whereNumber('report')
        ->name('mandor.daily-reports.validate');
});


/*
|--------------------------------------------------------------------------
| Worker Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:pekerja',])->group(function () {

    Route::get('/pekerja/dashboard',PekerjaDashboard::class)->name('pekerja.dashboard');
    Route::get('/pekerja/tasks', PekerjaTaskIndex::class)->name('pekerja.task.index');
    Route::get('/pekerja/schedules', PekerjaScheduleIndex::class)->name('pekerja.schedule.index');
Route::get(
    '/pekerja/schedules/{assignment}',
    \App\Livewire\Pekerja\Schedules\Show::class
)->whereNumber('assignment')
    ->name('pekerja.schedule.show');

    Route::get('/pekerja/documentation', PekerjaDocumentationIndex::class)->name('pekerja.documentation.index');
    Route::get('/pekerja/documentation/create', PekerjaDocumentationCreate::class)->name('pekerja.documentation.create');

    Route::get(
    '/pekerja/report/index',
    PekerjaReportIndex::class
    )->name('pekerja.report.index');

    Route::get(
        '/pekerja/report/create',
        PekerjaReportCreate::class
    )->name('pekerja.report.create');

    Route::get(
        '/pekerja/report/{report}/edit',
        PekerjaReportEdit::class
    )
        ->whereNumber('report')
        ->name('pekerja.report.edit');

    Route::get(
        '/pekerja/report/{report}/show',
        PekerjaReportShow::class
    )
        ->whereNumber('report')
        ->name('pekerja.report.show');

    Route::get('/pekerja/profile', PekerjaProfileIndex::class)->name('pekerja.profile.index');
    

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');

})->middleware('auth')->name('logout');


require __DIR__ . '/auth.php';