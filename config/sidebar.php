<?php

return [
    'ecommerce' => [
        [
            'name' => 'Dashboard',
            'icon' => 'bx bx-home',
            'route' => 'ecommerce.dashboard',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Products',
            'icon' => 'bx bx-package',
            'route' => 'ecom-product',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Product', 'icon' => 'bx bx-list-ul', 'route' => 'ecommerce.product.index', 'permission' => 'Default SideBar'],
                ['name' => 'Brand', 'icon' => 'bx bx-cube-alt', 'route' => 'ecommerce.product.brand.index', 'permission' => 'Default SideBar'],
                ['name' => 'Category', 'icon' => 'bx bx-category', 'route' => 'ecommerce.product.category.index', 'permission' => 'Default SideBar']

            ]
        ],
        [
            'name' => 'Orders',
            'icon' => 'fa fa-shopping-basket',
            'route' => 'ecom-order',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Order Lists', 'icon' => 'bx bx-list-ul', 'route' => 'ecommerce.order.index', 'permission' => 'Default SideBar'],
                // ['name' => 'Pending Order', 'icon' => 'bx bx-stopwatch', 'route' => 'ecommerce.order.pending-order', 'permission' => 'Default SideBar'],
                // ['name' => 'Returned Order', 'icon' => 'bx bx-reset', 'route' => 'ecommerce.order.return-order', 'permission' => 'Default SideBar'],
                // ['name' => 'Canceled Order', 'icon' => 'bx bx-x-circle', 'route' => 'ecommerce.order.cancel-order', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'Customers',
            'icon' => 'bx bx-user-circle',
            'route' => 'ecom-customer',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Customer List', 'icon' => 'bx bx-list-ul', 'route' => 'ecommerce.customer.index', 'permission' => 'Default SideBar'],
            ]
        ],
        [
            'name' => 'Inventory',
            'icon' => 'fa fa-store',
            'route' => 'ecom-inventory',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Supplier List', 'icon' => 'bx bx-store', 'route' => 'ecommerce.inventory.supplier', 'permission' => 'Default SideBar'],
                ['name' => 'Purchase List', 'icon' => 'bx bx-cart-download', 'route' => 'ecommerce.inventory.purchase', 'permission' => 'Default SideBar'],
                ['name' => 'Purchase Return', 'icon' => 'bx bx-reset', 'route' => 'ecommerce.inventory.purchase.return', 'permission' => 'Default SideBar'],
                ['name' => 'Stock', 'icon' => 'bx bx-layer', 'route' => 'ecommerce.inventory.stock', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'Promotion',
            'icon' => 'fa fa-bullhorn',
            'route' => 'ecom-promotion',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Coupons', 'icon' => 'bx bxs-coupon', 'route' => 'ecommerce.promotion.coupon', 'permission' => 'Default SideBar'],
                ['name' => 'Offers', 'icon' => 'bx bxs-offer', 'route' => 'ecommerce.promotion.offer', 'permission' => 'Default SideBar'],
                ['name' => 'Ads', 'icon' => 'bx bx-label', 'route' => 'ecommerce.promotion.ads', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'User Management',
            'icon' => 'fas fa-user-shield',
            'route' => 'manageuser',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Users', 'icon' => 'fas fa-users', 'route' => 'manageuser.index', 'permission' => 'View User'],
                ['name' => 'Role', 'icon' => 'fas fa-users-cog', 'route' => 'manageuserrole.index', 'permission' => 'View Role'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'permission.index', 'permission' => 'View Permission']
            ]
        ],
        [
            'name' => 'System Configuration',
            'icon' => 'bx bx-credit-card',
            'route' => 'system-config',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Company Setting', 'icon' => 'bx bx-cog', 'route' => 'company.index', 'permission' => 'View CompanySetting'],
                ['name' => 'Branches', 'icon' => 'bx bx-git-branch', 'route' => 'branch.index', 'permission' => 'View Branches'],
                ['name' => 'Additional Setting', 'icon' => 'fas fa-university', 'route' => 'system-configuration.additional-setup.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix']
            ]
        ],
        [
            'name' => 'Maintenance',
            'icon' => 'fas fa-wrench',
            'route' => 'maintenance',
            'permission' => 'View Maintenance',
            'sub_items' => []
        ]
    ],
    'investment' => [
        [
            'name' => 'Dashboard',
            'icon' => 'bx bx-home',
            'route' => 'investment.dashboard',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'GrowUp Projects',
            'icon' => 'bx bxs-map-pin',
            'route' => 'inv-growup-projects',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Project Category', 'icon' => 'fas fa-th-list', 'route' => 'investment.growup.project.category.index', 'permission' => 'View ProjectCategory'],
                ['name' => 'All Projects', 'icon' => 'fas fa-warehouse', 'route' => 'investment.growup.projects.index', 'permission' => 'View Projects'],
                ['name' => 'Completed/Mature Projects', 'icon' => 'fas fa-warehouse', 'route' => 'investment.growup.projects.completed.index', 'permission' => 'View Projects']
            ]
        ],
        [
            'name' => 'Investors',
            'icon' => 'bx bxs-user',
            'route' => 'investor.index',
            'permission' => 'View Investors',
            'sub_items' => []
        ],
        [
            'name' => 'Farmers',
            'icon' => 'bx bx-dollar',
            'route' => 'investment.farmer.index',
            'permission' => 'View Farmers',
            'sub_items' => []
        ],
        [
            'name' => 'Project Investments',
            'icon' => 'bx bxs-map-pin',
            'route' => 'investment.investment.index',
            'permission' => 'View InvestmentList',
            'sub_items' => []
        ],
        [
            'name' => 'Investment History',
            'icon' => 'bx bx-history',
            'route' => 'investment.transaction.wallet-history.index',
            'permission' => 'View InvestmentHistory',
            'sub_items' => []
        ],
        [
            'name' => 'Transactions',
            'icon' => 'bx bx-credit-card',
            'route' => 'tran-transctions',
            'permission' => 'View WalletHistory',
            'sub_items' => [
                ['name' => 'Wallet Deposit', 'icon' => 'bx bx-coin-stack', 'route' => 'investment.transaction.wallet-deposit.index', 'permission' => 'View WalletDeposit'],
                ['name' => 'Withdraw', 'icon' => 'bx bx-money-withdraw', 'route' => 'investment.transaction.withdraw.index', 'permission' => 'View Withdraws'],
                ['name' => 'Investment', 'icon' => 'fas fa-hand-holding-usd', 'route' => 'investment.transaction.project-invest.index', 'permission' => 'View ProjectInvest']
            ]
        ],
        [
            'name' => 'All Invoices',
            'icon' => 'bx bx-objects-horizontal-center',
            'route' => 'investment.transaction.all-invoices.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Reports',
            'icon' => 'bx bxs-report',
            'route' => 'report',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Project Report', 'icon' => 'bx bxs-report', 'route' => 'project-report.index', 'permission' => 'View ProjectReport'],
                ['name' => 'Investment Report', 'icon' => 'bx bxs-report', 'route' => 'investment-report.index', 'permission' => 'View InvestmentReport'],
                ['name' => 'Withdraw Report', 'icon' => 'bx bxs-report', 'route' => 'withdraw-report.index', 'permission' => 'View WithdrawReport'],
            ]
        ],
        [
            'name' => 'User Management',
            'icon' => 'fas fa-user-shield',
            'route' => 'manageuser',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Users', 'icon' => 'fas fa-users', 'route' => 'manageuser.index', 'permission' => 'View User'],
                ['name' => 'Role', 'icon' => 'fas fa-users-cog', 'route' => 'manageuserrole.index', 'permission' => 'View Role'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'permission.index', 'permission' => 'View Permission']
            ]
        ],
        [
            'name' => 'Accounting',
            'icon' => 'bx bx-dollar',
            'route' => 'inv-accounting',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Master COA', 'icon' => 'bx bx-package', 'route' => 'investment.coa.master-coa.index', 'permission' => 'View MasterChartOfAccount'],
                ['name' => 'Assign Project (COA)', 'icon' => 'bx bx-package', 'route' => 'investment.coa.assign-project-coa.assign.coa.show', 'permission' => 'View AssignProjectCOA'],
                ['name' => 'Cash and Bank', 'icon' => 'bx  bxs-bank', 'route' => 'cash-and-bank-accounts.index', 'permission' => 'View CashAndBank'],
                // ['name' => 'Voucher List', 'icon' => 'fas fa-th-list', 'route' => 'investment.accounting.voucher-list.index', 'permission' => 'Default SideBar'],
                ['name' => 'Income', 'icon' => 'fas fa-hand-holding-usd', 'route' => 'investment.accounting.income.index', 'permission' => 'View Income'],
                ['name' => 'Expense', 'icon' => 'fas fa-money-check', 'route' => 'expenses.index', 'permission' => 'View Expense'],
                ['name' => 'Expense Category', 'icon' => 'fas fa-money-check', 'route' => 'accounting-setup', 'permission' => 'View ExpnsCatrgory'],
            ]
        ],
        [
            'name' => 'System Configuration',
            'icon' => 'bx bx-credit-card',
            'route' => 'system-config',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Company Setting', 'icon' => 'bx bx-cog', 'route' => 'company.index', 'permission' => 'View CompanySetting'],
                ['name' => 'Branch Setup', 'icon' => 'bx bx-git-branch', 'route' => 'branch.index', 'permission' => 'View Branches'],
                // ['name' => 'Additional Setting', 'icon' => 'fas fa-university', 'route' => 'system-configuration.additional-setup.index', 'permission' => 'View AdditionalSetting'],
                // ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix']
            ]
        ],
        [
            'name' => 'Additional Setup',
            'icon' => 'bx bx-credit-card',
            'route' => 'additional-setup',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Investment Type', 'icon' => 'fas fa-list', 'route' => 'investment.growup.project.config.investment-type.index', 'permission' => 'View ProjectConfig'],
                ['name' => 'Business Type', 'icon' => 'fas fa-indent', 'route' => 'investment.growup.project.config.business-type.index', 'permission' => 'View ProjectConfig'],
                ['name' => 'Project Security Info', 'icon' => 'bx bx-shield-quarter', 'route' => 'system-configuration.additional-setup.security.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix'],
                ['name' => 'Relationship', 'icon' => 'fas fa-link', 'route' => 'system-configuration.additional-setup.relation.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'GrowUp Certificate', 'icon' => 'fas fa-certificate', 'route' => 'admin.certificate.index', 'permission' => '']
            ]
        ],
        [
            'name' => 'Maintenance',
            'icon' => 'fas fa-wrench',
            'route' => 'maintenance',
            'permission' => 'View Maintenance',
            'sub_items' => []
        ]
    ],
    'accounting' => [
        [
            'name' => 'Dashboard',
            'icon' => 'bx bx-home',
            'route' => 'accounting.dashboard',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Chart of Account',
            'icon' => 'bx bx-dollar',
            'route' => 'chartof-account.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'User Management',
            'icon' => 'fas fa-user-shield',
            'route' => 'manageuser',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Users', 'icon' => 'fas fa-users', 'route' => 'manageuser.index', 'permission' => 'View User'],
                ['name' => 'Role', 'icon' => 'fas fa-users-cog', 'route' => 'manageuserrole.index', 'permission' => 'View Role'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'permission.index', 'permission' => 'View Permission']
            ]
        ],
        [
            'name' => 'System Configuration',
            'icon' => 'bx bx-credit-card',
            'route' => 'system-config',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Company Setting', 'icon' => 'bx bx-cog', 'route' => 'company.index', 'permission' => 'View CompanySetting'],
                ['name' => 'Branches', 'icon' => 'bx bx-git-branch', 'route' => 'branch.index', 'permission' => 'View Branches'],
                ['name' => 'Additional Setting', 'icon' => 'fas fa-university', 'route' => 'system-configuration.additional-setup.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix']
            ]
        ],
        [
            'name' => 'Maintenance',
            'icon' => 'fas fa-wrench',
            'route' => 'maintenance',
            'permission' => 'View Maintenance',
            'sub_items' => []
        ]
    ],
    'co-op' => [
        [
            'name' => 'Dashboard',
            'icon' => 'bx bx-home',
            'route' => 'dashboard',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'User Management',
            'icon' => 'fas fa-user-shield',
            'route' => 'manageuser',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Users', 'icon' => 'fas fa-users', 'route' => 'manageuser.index', 'permission' => 'View User'],
                ['name' => 'Role', 'icon' => 'fas fa-users-cog', 'route' => 'manageuserrole.index', 'permission' => 'View Role'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'permission.index', 'permission' => 'View Permission']
            ]
        ],
        [
            'name' => 'System Configuration',
            'icon' => 'bx bx-credit-card',
            'route' => 'system-config',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Company Setting', 'icon' => 'bx bx-cog', 'route' => 'company.index', 'permission' => 'View CompanySetting'],
                ['name' => 'Branches', 'icon' => 'bx bx-git-branch', 'route' => 'branch.index', 'permission' => 'View Branches'],
                ['name' => 'Additional Setting', 'icon' => 'fas fa-university', 'route' => 'system-configuration.additional-setup.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix']
            ]
        ],
        [
            'name' => 'Maintenance',
            'icon' => 'fas fa-wrench',
            'route' => 'maintenance',
            'permission' => 'View Maintenance',
            'sub_items' => []
        ]
    ],
    'website' => [
        [
            'name' => 'Dashboard',
            'icon' => 'bx bx-home',
            'route' => 'dashboard',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Slider',
            'icon' => 'bx bx-carousel',
            'route' => 'slider.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Blog',
            'icon' => 'bx bxl-blogger',
            'route' => 'blog.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'NGO',
            'icon' => 'bx bxs-layer',
            'route' => 'ngo-all',
            'permission' => '',
            'sub_items' => [
                ['name' => 'NGO Activity', 'icon' => 'bx bxs-layer', 'route' => 'ngo.index', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'Photo Gallery',
            'icon' => 'bx  bx-images',
            'route' => 'gallery',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Photo Album', 'icon' => 'bx  bx-image-alt', 'route' => 'album.index', 'permission' => 'Default SideBar'],
                ['name' => 'Photo Gallery', 'icon' => 'bx bx-image-add', 'route' => 'gallery.index', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'Plastic Gallery',
            'icon' => 'bx bx-images',
            'route' => 'plasticgallery',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Plastic Album', 'icon' => 'bx  bx-image-alt', 'route' => 'plastic-album.index', 'permission' => 'Default SideBar'],
                ['name' => 'Plastic Gallery', 'icon' => 'bx bx-image-add', 'route' => 'plastic-gallery.index', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'News',
            'icon' => 'bx bx-news',
            'route' => 'news.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Counter',
            'icon' => 'bx bx-money',
            'route' => 'counter',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'About',
            'icon' => 'bx bx-info-circle',
            'route' => 'about-all',
            'permission' => '',
            'sub_items' => [
                ['name' => 'About Us', 'icon' => 'bx bx-info-circle', 'route' => 'about-us', 'permission' => 'Default SideBar'],
                ['name' => 'About Key Point', 'icon' => 'bx bx-list-ul', 'route' => 'keypoint', 'permission' => 'Default SideBar'],
                ['name' => 'Purpose', 'icon' => 'bx bx-shape-circle', 'route' => 'purpose.index', 'permission' => 'Default SideBar'],
                ['name' => 'Company History', 'icon' => 'bx bx-history', 'route' => 'company-history.index', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'Achievement Counter',
            'icon' => 'bx bx-medal',
            'route' => 'achievement',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Advertisement',
            'icon' => 'bx bxs-megaphone',
            'route' => 'advertisement',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Clients',
            'icon' => 'bx bx-carousel',
            'route' => 'client',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Testimonial',
            'icon' => 'bx bx-message-alt-edit',
            'route' => 'testimonial',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'FAQs',
            'icon' => 'bx bx-question-mark',
            'route' => 'faq',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],

        [
            'name' => 'Contact Us',
            'icon' => 'bx bxs-phone-call',
            'route' => 'contact',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Cover Images',
            'icon' => 'bx bx-images',
            'route' => 'all-cover-photo.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Terms and Conditions',
            'icon' => 'bx bx-file',
            'route' => 'terms.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Privacy policy',
            'icon' => 'bx bx-file',
            'route' => 'privacy.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Members',
            'icon' => 'bx bx-buildings',
            'route' => 'company',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Office Stuff', 'icon' => 'bx bx-info-circle', 'route' => 'stuffs.index', 'permission' => 'Default SideBar'],
                ['name' => 'Governing Body', 'icon' => 'bx bx-group', 'route' => 'governing-body.index', 'permission' => 'Default SideBar'],
                ['name' => 'Board of Directors', 'icon' => 'bx bx-list-ul', 'route' => 'board-of-director.index', 'permission' => 'Default SideBar'],
                ['name' => 'Advisory Committee', 'icon' => 'bx bx-shape-circle', 'route' => 'advisory-committee.index', 'permission' => 'Default SideBar'],
            ]
        ],
        [
            'name' => 'Contact Message',
            'icon' => 'bx bx-message-dots',
            'route' => 'contact-form.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Settings',
            'icon' => 'bx bxs-cog',
            'route' => 'setting.index',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'User Management',
            'icon' => 'fas fa-user-shield',
            'route' => 'manageuser',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Users', 'icon' => 'fas fa-users', 'route' => 'manageuser.index', 'permission' => 'View User'],
                ['name' => 'Role', 'icon' => 'fas fa-users-cog', 'route' => 'manageuserrole.index', 'permission' => 'View Role'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'permission.index', 'permission' => 'View Permission']
            ]
        ],
        [
            'name' => 'System Configuration',
            'icon' => 'bx bx-credit-card',
            'route' => 'system-config',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Company Setting', 'icon' => 'bx bx-cog', 'route' => 'company.index', 'permission' => 'View CompanySetting'],
                ['name' => 'Branches', 'icon' => 'bx bx-git-branch', 'route' => 'branch.index', 'permission' => 'View Branches'],
                ['name' => 'Additional Setting', 'icon' => 'fas fa-university', 'route' => 'system-configuration.additional-setup.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix']
            ]
        ],
        [
            'name' => 'Maintenance',
            'icon' => 'fas fa-wrench',
            'route' => 'maintenance',
            'permission' => 'View Maintenance',
            'sub_items' => []
        ]
    ],
    'properties' => [
        [
            'name' => 'Dashboard',
            'icon' => 'bx bx-home',
            'route' => 'properties.dashboard',
            'permission' => 'Default SideBar',
            'sub_items' => []
        ],
        [
            'name' => 'Properties',
            'icon' => 'fa fa-shopping-basket',
            'route' => 'property',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Order Properties', 'icon' => 'fas fa-users', 'route' => 'order-property.index', 'permission' => 'Default SideBar'],
                ['name' => 'Property Packages Info', 'icon' => 'fa fa-info-circle', 'route' => 'property-info.index', 'permission' => 'Default SideBar'],
                ['name' => 'Properties', 'icon' => 'fa fa-building', 'route' => 'property.index', 'permission' => 'Default SideBar']
            ]
        ],
        [
            'name' => 'User Management',
            'icon' => 'fas fa-user-shield',
            'route' => 'manageuser',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Users', 'icon' => 'fas fa-users', 'route' => 'manageuser.index', 'permission' => 'View User'],
                ['name' => 'Role', 'icon' => 'fas fa-users-cog', 'route' => 'manageuserrole.index', 'permission' => 'View Role'],
                ['name' => 'Permission', 'icon' => 'fas fa-key', 'route' => 'permission.index', 'permission' => 'View Permission']
            ]
        ],
        [
            'name' => 'System Configuration',
            'icon' => 'bx bx-credit-card',
            'route' => 'system-config',
            'permission' => '',
            'sub_items' => [
                ['name' => 'Company Setting', 'icon' => 'bx bx-cog', 'route' => 'company.index', 'permission' => 'View CompanySetting'],
                ['name' => 'Branches', 'icon' => 'bx bx-git-branch', 'route' => 'branch.index', 'permission' => 'View Branches'],
                ['name' => 'Additional Setting', 'icon' => 'fas fa-university', 'route' => 'system-configuration.additional-setup.index', 'permission' => 'View AdditionalSetting'],
                ['name' => 'Prefix', 'icon' => 'fas fa-university', 'route' => 'system-configuration.prefix.index', 'permission' => 'View Prefix']
            ]
        ],
        [
            'name' => 'Maintenance',
            'icon' => 'fas fa-wrench',
            'route' => 'maintenance',
            'permission' => 'View Maintenance',
            'sub_items' => []
        ]
    ]
];
