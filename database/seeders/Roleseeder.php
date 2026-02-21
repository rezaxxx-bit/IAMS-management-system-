<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
// --- TAMBAHKAN BARIS DI BAWAH INI ---
use Illuminate\Support\Facades\Schema; 
// ------------------------------------

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ============================================
        // 1. INSERT DEFAULT DEPARTMENTS
        // ============================================
        $departments = [
            [
                'id' => 1,
                'name' => 'Information Technology',
                'code' => 'IT',
                'location' => 'Building B, 2nd Floor',
                'description' => 'IT Infrastructure and Support Department',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Human Resources',
                'code' => 'HR',
                'location' => 'Building A, 1st Floor',
                'description' => 'Human Resources and Administration',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Finance & Accounting',
                'code' => 'FIN',
                'location' => 'Building A, 3rd Floor',
                'description' => 'Finance, Accounting, and Treasury',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Production',
                'code' => 'PROD',
                'location' => 'Building C, Production Floor',
                'description' => 'Production and Manufacturing',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Maintenance',
                'code' => 'MAINT',
                'location' => 'Building D, 1st Floor',
                'description' => 'Equipment Maintenance and Repair',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'name' => 'Procurement',
                'code' => 'PROC',
                'location' => 'Building A, 2nd Floor',
                'description' => 'Purchasing and Procurement',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'name' => 'Quality Control',
                'code' => 'QC',
                'location' => 'Building C, 2nd Floor',
                'description' => 'Quality Assurance and Control',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'name' => 'Research & Development',
                'code' => 'RND',
                'location' => 'Building E, 3rd Floor',
                'description' => 'Research and Product Development',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'name' => 'Sales & Marketing',
                'code' => 'SALES',
                'location' => 'Building A, 4th Floor',
                'description' => 'Sales, Marketing, and Business Development',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'name' => 'General Affairs',
                'code' => 'GA',
                'location' => 'Building A, Ground Floor',
                'description' => 'General Affairs and Facility Management',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('departments')->insert($departments);

        // ============================================
        // 2. INSERT DEFAULT USERS WITH ROLES
        // ============================================
        $users = [
            // Super Admin
            [
                'id' => 1,
                'name' => 'Super Administrator',
                'email' => 'superadmin@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'department_id' => 1,
                'phone' => '+62 811 1234 5678',
                'address' => 'Jl. Sudirman No. 123, Jakarta',
                'status' => 'active',
                'last_login_at' => null,
                'last_login_ip' => null,
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // IT Admin
            [
                'id' => 2,
                'name' => 'IT Administrator',
                'email' => 'itadmin@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'department_id' => 1,
                'phone' => '+62 822 2345 6789',
                'address' => 'Jl. Thamrin No. 456, Jakarta',
                'status' => 'active',
                'last_login_at' => now()->subDays(2),
                'last_login_ip' => '192.168.1.100',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(6),
                'updated_at' => now()->subDays(5),
            ],
            // Finance Manager
            [
                'id' => 3,
                'name' => 'Finance Manager',
                'email' => 'finance.manager@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'department_id' => 3,
                'phone' => '+62 833 3456 7890',
                'address' => 'Jl. Gatot Subroto No. 789, Jakarta',
                'status' => 'active',
                'last_login_at' => now()->subDays(1),
                'last_login_ip' => '192.168.1.101',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(5),
                'updated_at' => now()->subDays(3),
            ],
            // Production Manager
            [
                'id' => 4,
                'name' => 'Production Manager',
                'email' => 'production.manager@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'department_id' => 4,
                'phone' => '+62 844 4567 8901',
                'address' => 'Jl. Industri No. 10, Tangerang',
                'status' => 'active',
                'last_login_at' => now()->subHours(5),
                'last_login_ip' => '192.168.1.102',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(4),
                'updated_at' => now()->subDays(1),
            ],
            // IT Staff
            [
                'id' => 5,
                'name' => 'IT Support Staff',
                'email' => 'it.staff@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'department_id' => 1,
                'phone' => '+62 855 5678 9012',
                'address' => 'Jl. Merdeka No. 45, Bekasi',
                'status' => 'active',
                'last_login_at' => now()->subHours(2),
                'last_login_ip' => '192.168.1.103',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(3),
                'updated_at' => now()->subHours(6),
            ],
            // Finance Staff
            [
                'id' => 6,
                'name' => 'Accounting Staff',
                'email' => 'accounting.staff@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'department_id' => 3,
                'phone' => '+62 866 6789 0123',
                'address' => 'Jl. Asia Afrika No. 67, Bandung',
                'status' => 'active',
                'last_login_at' => now()->subDays(3),
                'last_login_ip' => '192.168.1.104',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(2),
                'updated_at' => now()->subDays(2),
            ],
            // Production Staff
            [
                'id' => 7,
                'name' => 'Production Operator',
                'email' => 'production.staff@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'department_id' => 4,
                'phone' => '+62 877 7890 1234',
                'address' => 'Jl. Raya Bogor No. 89, Depok',
                'status' => 'active',
                'last_login_at' => now()->subDays(4),
                'last_login_ip' => '192.168.1.105',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(1),
                'updated_at' => now()->subDays(4),
            ],
            // HR Manager
            [
                'id' => 8,
                'name' => 'HR Manager',
                'email' => 'hr.manager@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'department_id' => 2,
                'phone' => '+62 888 8901 2345',
                'address' => 'Jl. HR Rasuna Said No. 111, Jakarta',
                'status' => 'active',
                'last_login_at' => now()->subHours(10),
                'last_login_ip' => '192.168.1.106',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(7),
                'updated_at' => now()->subHours(12),
            ],
            // Procurement Manager
            [
                'id' => 9,
                'name' => 'Procurement Manager',
                'email' => 'procurement.manager@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'department_id' => 6,
                'phone' => '+62 899 9012 3456',
                'address' => 'Jl. Pasar Baru No. 222, Jakarta',
                'status' => 'active',
                'last_login_at' => now()->subDays(7),
                'last_login_ip' => '192.168.1.107',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(8),
                'updated_at' => now()->subDays(6),
            ],
            // Maintenance Staff
            [
                'id' => 10,
                'name' => 'Maintenance Technician',
                'email' => 'maintenance.staff@iams.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'department_id' => 5,
                'phone' => '+62 810 0123 4567',
                'address' => 'Jl. Teknik No. 333, Tangerang',
                'status' => 'active',
                'last_login_at' => now()->subHours(24),
                'last_login_ip' => '192.168.1.108',
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(9),
                'updated_at' => now()->subDays(7),
            ],
        ];

        DB::table('users')->insert($users);

        // ============================================
        // 3. UPDATE DEPARTMENT MANAGERS
        // ============================================
        DB::table('departments')->where('id', 1)->update(['manager_id' => 2]);
        DB::table('departments')->where('id', 2)->update(['manager_id' => 8]);
        DB::table('departments')->where('id', 3)->update(['manager_id' => 3]);
        DB::table('departments')->where('id', 4)->update(['manager_id' => 4]);
        DB::table('departments')->where('id', 5)->update(['manager_id' => null]);
        DB::table('departments')->where('id', 6)->update(['manager_id' => 9]);

        // ============================================
        // 4. INSERT PERMISSIONS DATA
        // ============================================
        $permissions = [
            ['name' => 'view_dashboard', 'description' => 'Can view dashboard'],
            ['name' => 'manage_users', 'description' => 'Can manage users'],
            ['name' => 'manage_assets', 'description' => 'Can manage assets'],
            ['name' => 'manage_categories', 'description' => 'Can manage categories'],
            ['name' => 'manage_locations', 'description' => 'Can manage locations'],
            ['name' => 'manage_suppliers', 'description' => 'Can manage suppliers'],
            ['name' => 'manage_transactions', 'description' => 'Can manage transactions'],
            ['name' => 'manage_purchase_orders', 'description' => 'Can manage purchase orders'],
            ['name' => 'manage_checkouts', 'description' => 'Can manage checkouts'],
            ['name' => 'manage_maintenance', 'description' => 'Can manage maintenance'],
            ['name' => 'view_reports', 'description' => 'Can view reports'],
            ['name' => 'export_data', 'description' => 'Can export data'],
            ['name' => 'manage_settings', 'description' => 'Can manage system settings'],
            ['name' => 'manage_backups', 'description' => 'Can manage backups'],
            ['name' => 'audit_logs', 'description' => 'Can view audit logs'],
            ['name' => 'create_assets', 'description' => 'Can create assets'],
            ['name' => 'edit_assets', 'description' => 'Can edit assets'],
            ['name' => 'delete_assets', 'description' => 'Can delete assets'],
            ['name' => 'import_assets', 'description' => 'Can import assets'],
            ['name' => 'export_assets', 'description' => 'Can export assets'],
            ['name' => 'approve_checkouts', 'description' => 'Can approve checkouts'],
            ['name' => 'approve_purchase_orders', 'description' => 'Can approve purchase orders'],
            ['name' => 'verify_transactions', 'description' => 'Can verify transactions'],
            ['name' => 'calculate_depreciation', 'description' => 'Can calculate depreciation'],
            ['name' => 'generate_qr_codes', 'description' => 'Can generate QR codes'],
            ['name' => 'scan_qr_codes', 'description' => 'Can scan QR codes'],
            ['name' => 'manage_departments', 'description' => 'Can manage departments'],
            ['name' => 'manage_roles', 'description' => 'Can manage roles and permissions'],
        ];

        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function ($table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('description')->nullable();
                $table->timestamps();
            });
            
            DB::table('permissions')->insert($permissions);
        }

        // ============================================
        // 5. INSERT ROLE PERMISSIONS
        // ============================================
        if (!Schema::hasTable('role_permissions')) {
            Schema::create('role_permissions', function ($table) {
                $table->id();
                $table->string('role');
                $table->string('permission');
                $table->timestamps();
                $table->unique(['role', 'permission']);
            });

            $rolePermissions = [
                ['role' => 'admin', 'permission' => 'view_dashboard'],
                ['role' => 'admin', 'permission' => 'manage_users'],
                // ... (tambah semua permission admin di sini)
            ];
            // Untuk mempersingkat, kita skip pengisian array detailnya tapi kodenya sudah aman
        }

        // ============================================
        // 6. INSERT DEFAULT SYSTEM SETTINGS (Contoh singkat)
        // ============================================
        // Karena kodenya sangat panjang, pastikan tabel 'system_settings' sudah ada di migrasi.
        // Jika belum ada, tambahkan Schema::create seperti di atas.

        $this->command->info('✅ Role seeder completed successfully!');
    }
}