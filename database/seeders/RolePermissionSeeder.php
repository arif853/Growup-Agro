<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'Default SideBar',
            'E_commerce Modules','Invest_ment Modules','Ac_counting Modules','Co_op Modules','Web_site Modules','Properties Modules',
            'Create MasterChartOfAccount','View MasterChartOfAccount','Update MasterChartOfAccount','Delete MasterChartOfAccount',
            'Create AssignProjectCOA','View AssignProjectCOA','Update AssignProjectCOA','Delete AssignProjectCOA',
            'Create CashAndBank','View CashAndBank','Update CashAndBank','Delete CashAndBank', 'Toggle CashAndBank',

            'Create Income','View Income','Update Income','Delete Income',
            'Create Expense','View Expense','Update Expense','Delete Expense',
            'Create ExpnsCatrgory','View ExpnsCatrgory','Update ExpnsCatrgory','Delete ExpnsCatrgory','Toggle ExpnsCatrgory',

            'Create ProjectCategory','View ProjectCategory','Update ProjectCategory','Delete ProjectCategory','Toggle ProjectCategory',
            'Create Projects','View Projects','Update Projects','Delete Projects','Toggle Projects',
            'Create ProjectConfig','View ProjectConfig','Update ProjectConfig','Delete ProjectConfig','Toggle ProjectConfig',

            'Create Investors','View Investors','Update Investors','Delete Investors', 'Toggle Investors', 'Recharge Investors',

            'Create Farmers','View Farmers','Update Farmers','Delete Farmers', 'Toggle Farmers',

            'View InvestmentList','Pdf InvestmentList',

            'View WalletHistory','Pdf WalletHistory',
            'View WalletDeposit','Update WalletDeposit','Pdf WalletDeposit',
            'View ProjectInvest','Pdf ProjectInvest',
            'View Withdraws','Update Withdraws','Pdf Withdraws',

            'View ProjectReport','Pdf ProjectReport',
            'View InvestmentReport','Pdf InvestmentReport',
            'View WithdrawReport','Pdf WithdrawReport',

            'Create User','View User','Update User','Toggle User',
            'Create Role','View Role','Update Role','Delete Role',
            'Create Permission','View Permission','Update Permission','Delete Permission',


            'View CompanySetting','Update CompanySetting',
            'Create Branches','View Branches','Update Branches','Delete Branches','Toggle Branches',
            'Create AdditionalSetting','View AdditionalSetting','Update AdditionalSetting','Delete AdditionalSetting', 'Toggle AdditionalSetting',
            'View Prefix','Update Prefix',
            'View Maintenance',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'admin']);
        }

        $roles = [
            'Admin' => ['E_commerce Modules','Invest_ment Modules','Ac_counting Modules','Co_op Modules','Web_site Modules','Properties Modules','Default SideBar','Create User','View User','Update User','Toggle User','Create Role','View Role','Update Role','Delete Role','Create Permission','View Permission','Update Permission','Delete Permission',],
            'Editor' => ['Default SideBar','Create Investors','View Investors','Update Investors','Delete Investors', 'Toggle Investors', 'Recharge Investors',],
            'Accountant' => ['Default SideBar','Create MasterChartOfAccount','View MasterChartOfAccount','Update MasterChartOfAccount','Delete MasterChartOfAccount',
                            'Create AssignProjectCOA','View AssignProjectCOA','Update AssignProjectCOA','Delete AssignProjectCOA',
                            'Create CashAndBank','View CashAndBank','Update CashAndBank','Delete CashAndBank', 'Toggle CashAndBank',

                            'Create Income','View Income','Update Income','Delete Income',
                            'Create Expense','View Expense','Update Expense','Delete Expense',
                            'Create ExpnsCatrgory','View ExpnsCatrgory','Update ExpnsCatrgory','Delete ExpnsCatrgory','Toggle ExpnsCatrgory',],
            'HR' => ['Default SideBar','Create User','View User','Update User','Create Role','View Role','Update Role','Delete Role','Create Permission','View Permission','Update Permission','Delete Permission',],
            'User' => ['Default SideBar','View ProjectCategory','View Projects','View Investors','View Farmers',],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'admin']);
            $role->syncPermissions($rolePermissions);
        }
    }
}
