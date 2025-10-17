<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Dashboard
        $DashboardIndex = Permission::create([
            'name' => 'Dashboard-Index',
        ]);

        // POS
        $DashboardPosIndex = Permission::create([
            'name' => 'Dashboard-Pos-Index',
        ]);

        $BannerPosIndex = Permission::create([
            'name' => 'Banner-Pos-Index',
        ]);

        $BannerPosCreate = Permission::create([
            'name' => 'Banner-Pos-Create',
        ]);

        $BannerPosEdit = Permission::create([
            'name' => 'Banner-Pos-Edit',
        ]);

        $BannerPosDestroy = Permission::create([
            'name' => 'Banner-Pos-Destroy',
        ]);

        $CategoryPosCreate = Permission::create([
            'name' => 'Category-Pos-Create',
        ]);

        $CategoryPosEdit = Permission::create([
            'name' => 'Category-Pos-Edit',
        ]);

        $CategoryPosDestroy = Permission::create([
            'name' => 'Category-Pos-Destroy',
        ]);

        $MenuPosIndex = Permission::create([
            'name' => 'Menu-Pos-Index',
        ]);

        $MenuPosCreate = Permission::create([
            'name' => 'Menu-Pos-Create',
        ]);

        $MenuPosEdit = Permission::create([
            'name' => 'Menu-Pos-Edit',
        ]);

        $MenuPosDestroy = Permission::create([
            'name' => 'Menu-Pos-Destroy',
        ]);

        $DinningTablePosIndex = Permission::create([
            'name' => 'Dinning-Table-Pos-Index',
        ]);

        $DinningTablePosCreate = Permission::create([
            'name' => 'Dinning-Table-Pos-Create',
        ]);

        $DinningTablePosEdit = Permission::create([
            'name' => 'Dinning-Table-Pos-Edit',
        ]);

        $DinningTablePosDestroy = Permission::create([
            'name' => 'Dinning-Table-Pos-Destroy',
        ]);

        $BillingPosIndex = Permission::create([
            'name' => 'Billing-Pos-Index',
        ]);

        $BillingPosCreate = Permission::create([
            'name' => 'Billing-Pos-Create',
        ]);

        $BillingPosEdit = Permission::create([
            'name' => 'Billing-Pos-Edit',
        ]);

        $BillingPosDestroy = Permission::create([
            'name' => 'Billing-Pos-Destroy',
        ]);

        $ReportDashboardPosIndex = Permission::create([
            'name' => 'Report-Dashboard-Pos-Index',
        ]);

        $ReportIncomePosIndex = Permission::create([
            'name' => 'Report-Income-Pos-Index',
        ]);

        $ReportExpenditurePosIndex = Permission::create([
            'name' => 'Report-Expenditure-Pos-Index',
        ]);

        // BLOG
        $DashboardBlogIndex = Permission::create([
            'name' => 'Dashboard-Blog-Index',
        ]);

        $PostBlogIndex = Permission::create([
            'name' => 'Post-Blog-Index',
        ]);

        // Account       
        $ProfileIndex = Permission::create([
            'name' => 'Profile-Index',
        ]);

        $ProfilePersonal = Permission::create([
            'name' => 'Profile-Personal',
        ]);

        $ProfileSecurity = Permission::create([
            'name' => 'Profile-Security',
        ]);

        $UserAdminIndex = Permission::create([
            'name' => 'User-Admin-Index',
        ]);

        $UserAdminCreate = Permission::create([
            'name' => 'User-Admin-Create',
        ]);

        $UserAdminEdit = Permission::create([
            'name' => 'User-Admin-Edit',
        ]);

        $UserAdminDestroy = Permission::create([
            'name' => 'User-Admin-Destroy',
        ]);

        $UserMemberIndex = Permission::create([
            'name' => 'User-Member-Index',
        ]);

        $UserMemberCreate = Permission::create([
            'name' => 'User-Member-Create',
        ]);

        $UserMemberEdit = Permission::create([
            'name' => 'User-Member-Edit',
        ]);

        $UserMemberDestroy = Permission::create([
            'name' => 'User-Member-Destroy',
        ]);

        $UserBillingIndex = Permission::create([
            'name' => 'User-Billing-Index',
        ]);

        $UserBillingCreate = Permission::create([
            'name' => 'User-Billing-Create',
        ]);

        $UserBillingEdit = Permission::create([
            'name' => 'User-Billing-Edit',
        ]);

        $UserBillingDestroy = Permission::create([
            'name' => 'User-Billing-Destroy',
        ]);

        // Access
        $RoleIndex = Permission::create([
            'name' => 'Role-Index',
        ]);

        $RoleCreate = Permission::create([
            'name' => 'Role-Create',
        ]);

        $RoleEdit = Permission::create([
            'name' => 'Role-Edit',
        ]);

        $RoleDestroy = Permission::create([
            'name' => 'Role-Destroy',
        ]);

        $PermissionIndex = Permission::create([
            'name' => 'Permission-Index',
        ]);

        $PermissionCreate = Permission::create([
            'name' => 'Permission-Create',
        ]);

        $PermissionEdit = Permission::create([
            'name' => 'Permission-Edit',
        ]);

        $PermissionDestroy = Permission::create([
            'name' => 'Permission-Destroy',
        ]);

        // System
        $WebsiteIndex = Permission::create([
            'name' => 'Website-Index',
        ]);

        $WebsiteCompanyIndex = Permission::create([
            'name' => 'Website-Company-Index',
        ]);

        $WebsiteApplicationIndex = Permission::create([
            'name' => 'Website-Application-Index',
        ]);

        $LogActivityIndex = Permission::create([
            'name' => 'Log-Activity-Index',
        ]);

        $LogSystemIndex = Permission::create([
            'name' => 'Log-System-Index',
        ]);

        $LogUserIndex = Permission::create([
            'name' => 'Log-User-Index',
        ]);

        $LogUserDestroy = Permission::create([
            'name' => 'Log-User-Destroy',
        ]);

        // Menu
        // Pos Menu
        $PosMenu = Permission::create([
            'name' => 'Pos-Menu',
        ]);

        $ReportPosMenu = Permission::create([
            'name' => 'Report-Pos-Menu',
        ]);

        // Blog Menu
        $BlogMenu = Permission::create([
            'name' => 'Blog-Menu',
        ]);

        // User Menu
        $UserMenu = Permission::create([
            'name' => 'User-Menu',
        ]);

        $AccountMenu = Permission::create([
            'name' => 'Account-Menu',
        ]);

        $AccessMenu = Permission::create([
            'name' => 'Access-Menu',
        ]);

        // Setting Menu
        $SettingMenu = Permission::create([
            'name' => 'Setting-Menu',
        ]);

        $SystemMenu = Permission::create([
            'name' => 'System-Menu',
        ]);


        $admin = Role::where('name', 'Admin')->first();
        $admin->permissions()->attach([
            $DashboardIndex->id,
            $DashboardPosIndex->id,
            $BannerPosIndex->id, $BannerPosCreate->id, $BannerPosEdit->id, $BannerPosDestroy->id,
            $CategoryPosCreate->id, $CategoryPosEdit->id, $CategoryPosDestroy->id,
            $MenuPosIndex->id, $MenuPosCreate->id, $MenuPosEdit->id, $MenuPosDestroy->id,
            $DinningTablePosIndex->id, $DinningTablePosCreate->id, $DinningTablePosEdit->id, $DinningTablePosDestroy->id,
            $BillingPosIndex->id, $BillingPosCreate->id, $BillingPosEdit->id, $BillingPosDestroy->id,
            $ReportDashboardPosIndex->id,
            $ReportIncomePosIndex->id,
            $ReportExpenditurePosIndex->id,
            $DashboardBlogIndex->id,
            $PostBlogIndex->id,
            $ProfileIndex->id, $ProfilePersonal->id, $ProfileSecurity->id,
            $UserAdminIndex->id, $UserAdminCreate->id, $UserAdminEdit->id, $UserAdminDestroy->id,
            $UserMemberIndex->id, $UserMemberCreate->id, $UserMemberEdit->id, $UserMemberDestroy->id,
            $UserBillingIndex->id, $UserBillingCreate->id, $UserBillingEdit->id, $UserBillingDestroy->id,
            $RoleIndex->id, $RoleCreate->id, $RoleEdit->id, $RoleDestroy->id,
            $PermissionIndex->id, $PermissionCreate->id, $PermissionEdit->id, $PermissionDestroy->id,
            $WebsiteIndex->id,
            $WebsiteCompanyIndex->id,
            $WebsiteApplicationIndex->id,
            $LogActivityIndex->id,
            $LogUserIndex->id, $LogUserDestroy->id,
            $LogSystemIndex->id,
            $PosMenu->id, $BlogMenu->id, $ReportPosMenu->id, $UserMenu->id, $AccountMenu->id, $AccessMenu->id, $SettingMenu->id, $SystemMenu->id,
        ]);

        $member = Role::where('name', 'Member')->first();
        $member->permissions()->attach([
            $DashboardIndex->id,
            $ProfileIndex->id, $ProfilePersonal->id, $ProfileSecurity->id,
        ]);

        $member = Role::where('name', 'Billing')->first();
        $member->permissions()->attach([
            $DashboardIndex->id,
            $BillingPosIndex->id, $BillingPosCreate->id, $BillingPosEdit->id, $BillingPosDestroy->id,
            $PosMenu->id,
            $ProfileIndex->id, $ProfilePersonal->id, $ProfileSecurity->id,
        ]);
    }
}
