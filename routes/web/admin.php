<?php

use App\Http\Controllers\Pos\BillingPos\BillingPosController;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Content\Admin\Access\Role\RoleEdit;
use App\Http\Livewire\Content\Admin\Access\Role\RoleIndex;
use App\Http\Livewire\Content\Admin\Access\Role\RoleCreate;
use App\Http\Livewire\Content\Admin\Dashboard\DashboardIndex;
use App\Http\Livewire\Content\Admin\Account\User\Admin\AdminEdit;
use App\Http\Livewire\Content\Admin\Account\User\Admin\AdminIndex;
use App\Http\Livewire\Content\Admin\Account\User\Admin\AdminCreate;
use App\Http\Livewire\Content\Admin\Access\Permission\PermissionEdit;
use App\Http\Livewire\Content\Admin\Access\Permission\PermissionIndex;
use App\Http\Livewire\Content\Admin\Access\Permission\PermissionCreate;
use App\Http\Livewire\Content\Admin\Account\Profile\ProfileIndex;
use App\Http\Livewire\Content\Admin\Account\User\Billing\BillingCreate;
use App\Http\Livewire\Content\Admin\Account\User\Billing\BillingEdit;
use App\Http\Livewire\Content\Admin\Account\User\Billing\BillingIndex;
use App\Http\Livewire\Content\Admin\Account\User\Member\MemberCreate;
use App\Http\Livewire\Content\Admin\Account\User\Member\MemberEdit;
use App\Http\Livewire\Content\Admin\Account\User\Member\MemberIndex;
use App\Http\Livewire\Content\Admin\Blog\DashboardBlog\DashboardBlogIndex;
use App\Http\Livewire\Content\Admin\Blog\PostBlog\PostBlogIndex;
use App\Http\Livewire\Content\Admin\Pos\BannerPos\BannerPosIndex;
use App\Http\Livewire\Content\Admin\Pos\BarcodePos\BarcodePosIndex;
use App\Http\Livewire\Content\Admin\Pos\BillingPos\BillingPosCreate;
use App\Http\Livewire\Content\Admin\Pos\BillingPos\BillingPosIndex;
use App\Http\Livewire\Content\Admin\Pos\DashboardPos\DashboardPosIndex;
use App\Http\Livewire\Content\Admin\Pos\DinningTablePos\DinningTablePosIndex;
use App\Http\Livewire\Content\Admin\Pos\MenuPos\MenuPosCreate;
use App\Http\Livewire\Content\Admin\Pos\MenuPos\MenuPosEdit;
use App\Http\Livewire\Content\Admin\Pos\MenuPos\MenuPosImage;
use App\Http\Livewire\Content\Admin\Pos\MenuPos\MenuPosIndex;
use App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportDashboardPos\ReportDashboardPosIndex;
use App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportMenuPos\ReportMenuPosIndex;
use App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportExpenditurePos\ReportExpenditurePosIndex;
use App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportIncomePos\ReportIncomePosIndex;
use App\Http\Livewire\Content\Admin\System\Website\WebsiteIndex;
use App\Http\Livewire\Content\Admin\System\LogActivity\LogActivityIndex;

Route::group(['prefix' => 'auth', 'middleware' => ['auth']], function () {

    // MAIN MENU
    Route::get('/dashboard', DashboardIndex::class)->name('auth.dashboard.index');

    // POS MENU
    Route::prefix('pos')->group(function () {
        Route::get('/dashboard', DashboardPosIndex::class)->name('auth.pos.dashboard.index');
        Route::get('/banner', BannerPosIndex::class)->name('auth.pos.banner.index');
        Route::get('/barcode', BarcodePosIndex::class)->name('auth.pos.barcode.index');
        
        Route::get('/menu', MenuPosIndex::class)->name('auth.pos.menu.index');
        Route::get('/menu/create', MenuPosCreate::class)->name('auth.pos.menu.create');
        Route::get('/menu/edit/{id}', MenuPosEdit::class)->name('auth.pos.menu.edit');
        Route::get('/menu/image/{id}', MenuPosImage::class)->name('auth.pos.menu.image');

        Route::get('/table', DinningTablePosIndex::class)->name('auth.pos.table.index');

        Route::get('/billing', BillingPosIndex::class)->name('auth.pos.billing.index');
        Route::get('/billing/create/{id}', BillingPosCreate::class)->name('auth.pos.billing.create');
        Route::get('/billing/print/{id}/{discount}/{cash}/{date}', [BillingPosController::class, 'print'])->name('auth.pos.billing.print');
        // Report Menu
        Route::prefix('report')->group(function () {
            Route::get('/dashboard', ReportDashboardPosIndex::class)->name('auth.pos.report.dashboard.index');
            Route::get('/dashboard/menu/{name}', ReportMenuPosIndex::class)->name('auth.pos.report.menu.index');
            Route::get('/income', ReportIncomePosIndex::class)->name('auth.pos.report.income.index');
            Route::get('/expenditure', ReportExpenditurePosIndex::class)->name('auth.pos.report.expenditure.index');
        });
    });

    // BLOG MENU
    Route::prefix('blog')->group(function () {
        Route::get('/dashboard', DashboardBlogIndex::class)->name('auth.blog.dashboard.index');
        Route::get('/post', PostBlogIndex::class)->name('auth.blog.post.index');
    });

    // USER MENU
    Route::prefix('account')->group(function () {
        // PROFILE
        Route::get('/profile/{id}', ProfileIndex::class)->name('auth.account.profile.index');

        // USER ADMIN
        Route::get('/user/admin', AdminIndex::class)->name('auth.account.user.admin.index');
        Route::get('/user/admin/create', AdminCreate::class)->name('auth.account.user.admin.create');
        Route::get('/user/admin/edit/{id}', AdminEdit::class)->name('auth.account.user.admin.edit');

        // USER MEMBER
        Route::get('/user/member', MemberIndex::class)->name('auth.account.user.member.index');
        Route::get('/user/member/create', MemberCreate::class)->name('auth.account.user.member.create');
        Route::get('/user/member/edit/{id}', MemberEdit::class)->name('auth.account.user.member.edit');

        // USER BILLING
        Route::get('/user/billing', BillingIndex::class)->name('auth.account.user.billing.index');
        Route::get('/user/billing/create', BillingCreate::class)->name('auth.account.user.billing.create');
        Route::get('/user/billing/edit/{id}', BillingEdit::class)->name('auth.account.user.billing.edit');
    });
    Route::prefix('access')->group(function () {
        // ACCESS ROLE
        Route::get('/role', RoleIndex::class)->name('auth.access.role.index');
        Route::get('/role/create', RoleCreate::class)->name('auth.access.role.create');
        Route::get('/role/edit/{id}', RoleEdit::class)->name('auth.access.role.edit');

        // ACCESS PERMISSION
        Route::get('/permission', PermissionIndex::class)->name('auth.access.permission.index');
        Route::get('/permission/create', PermissionCreate::class)->name('auth.access.permission.create');
        Route::get('/permission/edit/{id}', PermissionEdit::class)->name('auth.access.permission.edit');
    });

    // SETTING MENU
    Route::prefix('system')->group(function () {
        // Website
        Route::get('/website', WebsiteIndex::class)->name('auth.system.website.index');
        // Log Activity
        Route::get('/logactivity', LogActivityIndex::class)->name('auth.system.logactivity.index');
    });
});
