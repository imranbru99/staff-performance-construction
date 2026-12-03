<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformanceConstructionRecord;
use App\Models\StaffPerformanceConstructionParty;
use App\Models\StaffPerformanceConstructionCash;
use App\Models\StaffPerformanceConstructionCrew;
use App\Models\StaffPerformanceConstructionSupply;
use App\Models\StaffPerformanceConstructionDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Riveryard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000261',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-construction.test'],
            [
                'name' => 'Amara Okeke Riveryard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000002611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-construction.test'],
            [
                'name' => 'Chika Mwangi Riveryard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000002612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riveryard',
            'legal_name' => 'Riveryard Staff Performance Construction',
            'tagline' => 'Staff Performance Construction in Lagos',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '361 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000261',
            'company_email' => 'hello@staff-performance-construction.test',
            'whatsapp' => '23400000261',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'RIVE-0261',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformanceConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Staff Performance Construction record 1 · Amara Okeke Riveryard · Riveryard'],
            [
                'job_code' => 'Staff Performance Construction record 1 · Amara Okeke Riveryard · Riveryard',
                'site_name' => 'Amara Okeke Riveryard',
                'cost_to_date' => 199.00,
                'report_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'channel_name' => 'Amara Okeke Riveryard'
            ]
        );
        StaffPerformanceConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Staff Performance Construction record 2 · Chika Mwangi Riveryard · Riveryard'],
            [
                'job_code' => 'Staff Performance Construction record 2 · Chika Mwangi Riveryard · Riveryard',
                'site_name' => 'Chika Mwangi Riveryard',
                'cost_to_date' => 223.00,
                'report_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'channel_name' => 'Chika Mwangi Riveryard'
            ]
        );
        StaffPerformanceConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Staff Performance Construction record 3 · Kwame Okeke Riveryard · Riveryard'],
            [
                'job_code' => 'Staff Performance Construction record 3 · Kwame Okeke Riveryard · Riveryard',
                'site_name' => 'Kwame Okeke Riveryard',
                'cost_to_date' => 247.00,
                'report_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'channel_name' => 'Kwame Okeke Riveryard'
            ]
        );
        StaffPerformanceConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Staff Performance Construction record 4 · Amina Mwangi Riveryard · Riveryard'],
            [
                'job_code' => 'Staff Performance Construction record 4 · Amina Mwangi Riveryard · Riveryard',
                'site_name' => 'Amina Mwangi Riveryard',
                'cost_to_date' => 271.00,
                'report_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'channel_name' => 'Amina Mwangi Riveryard'
            ]
        );
        StaffPerformanceConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Construction party 1 · Jelani Okeke Riveryard · Riveryard'],
            [
                'account_name' => 'Staff Performance Construction party 1 · Jelani Okeke Riveryard · Riveryard',
                'contact_name' => 'Jelani Okeke Riveryard',
                'open_balance' => 210.00,
                'since_on' => '2026-12-19',
                'condition_note' => 'Staff Performance Construction party 1 · Jelani Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 210.00 NGN. It belongs on the Accounts · Staff Performance Construction book and is not reused by another application.',
                'sequence_no' => 83
            ]
        );
        StaffPerformanceConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Construction party 2 · Zuri Mwangi Riveryard · Riveryard'],
            [
                'account_name' => 'Staff Performance Construction party 2 · Zuri Mwangi Riveryard · Riveryard',
                'contact_name' => 'Zuri Mwangi Riveryard',
                'open_balance' => 234.00,
                'since_on' => '2026-12-20',
                'condition_note' => 'Staff Performance Construction party 2 · Zuri Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 234.00 NGN. It belongs on the Accounts · Staff Performance Construction book and is not reused by another application.',
                'sequence_no' => 88
            ]
        );
        StaffPerformanceConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Construction party 3 · Kofi Okeke Riveryard · Riveryard'],
            [
                'account_name' => 'Staff Performance Construction party 3 · Kofi Okeke Riveryard · Riveryard',
                'contact_name' => 'Kofi Okeke Riveryard',
                'open_balance' => 258.00,
                'since_on' => '2026-12-21',
                'condition_note' => 'Staff Performance Construction party 3 · Kofi Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 258.00 NGN. It belongs on the Accounts · Staff Performance Construction book and is not reused by another application.',
                'sequence_no' => 3
            ]
        );
        StaffPerformanceConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Construction party 4 · Ayo Mwangi Riveryard · Riveryard'],
            [
                'account_name' => 'Staff Performance Construction party 4 · Ayo Mwangi Riveryard · Riveryard',
                'contact_name' => 'Ayo Mwangi Riveryard',
                'open_balance' => 282.00,
                'since_on' => '2026-12-22',
                'condition_note' => 'Staff Performance Construction party 4 · Ayo Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 282.00 NGN. It belongs on the Accounts · Staff Performance Construction book and is not reused by another application.',
                'sequence_no' => 8
            ]
        );
        StaffPerformanceConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Performance Construction cash 1 · Imani Okeke Riveryard · Riveryard'],
            [
                'payer_name' => 'Staff Performance Construction cash 1 · Imani Okeke Riveryard · Riveryard',
                'tax_amount' => 221.00,
                'method_name' => 'cash',
                'late_fee' => 221.00,
                'approved_flag' => true,
                'money_note' => 'Staff Performance Construction cash 1 · Imani Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 221.00 NGN. It belongs on the Money · Riveryard book and is not reused by another application.'
            ]
        );
        StaffPerformanceConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Performance Construction cash 2 · Thabo Mwangi Riveryard · Riveryard'],
            [
                'payer_name' => 'Staff Performance Construction cash 2 · Thabo Mwangi Riveryard · Riveryard',
                'tax_amount' => 245.00,
                'method_name' => 'card',
                'late_fee' => 245.00,
                'approved_flag' => false,
                'money_note' => 'Staff Performance Construction cash 2 · Thabo Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 245.00 NGN. It belongs on the Money · Riveryard book and is not reused by another application.'
            ]
        );
        StaffPerformanceConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Performance Construction cash 3 · Nia Okeke Riveryard · Riveryard'],
            [
                'payer_name' => 'Staff Performance Construction cash 3 · Nia Okeke Riveryard · Riveryard',
                'tax_amount' => 269.00,
                'method_name' => 'transfer',
                'late_fee' => 269.00,
                'approved_flag' => true,
                'money_note' => 'Staff Performance Construction cash 3 · Nia Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 269.00 NGN. It belongs on the Money · Riveryard book and is not reused by another application.'
            ]
        );
        StaffPerformanceConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Staff Performance Construction cash 4 · Sefu Mwangi Riveryard · Riveryard'],
            [
                'payer_name' => 'Staff Performance Construction cash 4 · Sefu Mwangi Riveryard · Riveryard',
                'tax_amount' => 293.00,
                'method_name' => 'credit',
                'late_fee' => 293.00,
                'approved_flag' => false,
                'money_note' => 'Staff Performance Construction cash 4 · Sefu Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 293.00 NGN. It belongs on the Money · Riveryard book and is not reused by another application.'
            ]
        );
        StaffPerformanceConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Performance Construction crew 1 · Amara Okeke Riveryard · Riveryard'],
            [
                'role_title' => 'Staff Performance Construction crew 1 · Amara Okeke Riveryard · Riveryard',
                'hours_week' => 83,
                'station_name' => 'Amara Okeke Riveryard',
                'skill_name' => 'Amara Okeke Riveryard',
                'review_on' => '2026-12-19',
                'language_name' => 'Amara Okeke Riveryard'
            ]
        );
        StaffPerformanceConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Performance Construction crew 2 · Chika Mwangi Riveryard · Riveryard'],
            [
                'role_title' => 'Staff Performance Construction crew 2 · Chika Mwangi Riveryard · Riveryard',
                'hours_week' => 88,
                'station_name' => 'Chika Mwangi Riveryard',
                'skill_name' => 'Chika Mwangi Riveryard',
                'review_on' => '2026-12-20',
                'language_name' => 'Chika Mwangi Riveryard'
            ]
        );
        StaffPerformanceConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Performance Construction crew 3 · Kwame Okeke Riveryard · Riveryard'],
            [
                'role_title' => 'Staff Performance Construction crew 3 · Kwame Okeke Riveryard · Riveryard',
                'hours_week' => 3,
                'station_name' => 'Kwame Okeke Riveryard',
                'skill_name' => 'Kwame Okeke Riveryard',
                'review_on' => '2026-12-21',
                'language_name' => 'Kwame Okeke Riveryard'
            ]
        );
        StaffPerformanceConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Staff Performance Construction crew 4 · Amina Mwangi Riveryard · Riveryard'],
            [
                'role_title' => 'Staff Performance Construction crew 4 · Amina Mwangi Riveryard · Riveryard',
                'hours_week' => 8,
                'station_name' => 'Amina Mwangi Riveryard',
                'skill_name' => 'Amina Mwangi Riveryard',
                'review_on' => '2026-12-22',
                'language_name' => 'Amina Mwangi Riveryard'
            ]
        );
        StaffPerformanceConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Performance Construction supply 1 · Jelani Okeke Riveryard · Riveryard'],
            [
                'item_name' => 'Staff Performance Construction supply 1 · Jelani Okeke Riveryard · Riveryard',
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Jelani Okeke Riveryard',
                'supply_note' => 'Staff Performance Construction supply 1 · Jelani Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 243.00 NGN. It belongs on the Suppliers · Staff Performance Construction book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 1'
            ]
        );
        StaffPerformanceConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Performance Construction supply 2 · Zuri Mwangi Riveryard · Riveryard'],
            [
                'item_name' => 'Staff Performance Construction supply 2 · Zuri Mwangi Riveryard · Riveryard',
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Zuri Mwangi Riveryard',
                'supply_note' => 'Staff Performance Construction supply 2 · Zuri Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 267.00 NGN. It belongs on the Suppliers · Staff Performance Construction book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 2'
            ]
        );
        StaffPerformanceConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Performance Construction supply 3 · Kofi Okeke Riveryard · Riveryard'],
            [
                'item_name' => 'Staff Performance Construction supply 3 · Kofi Okeke Riveryard · Riveryard',
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Kofi Okeke Riveryard',
                'supply_note' => 'Staff Performance Construction supply 3 · Kofi Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 291.00 NGN. It belongs on the Suppliers · Staff Performance Construction book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 3'
            ]
        );
        StaffPerformanceConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Staff Performance Construction supply 4 · Ayo Mwangi Riveryard · Riveryard'],
            [
                'item_name' => 'Staff Performance Construction supply 4 · Ayo Mwangi Riveryard · Riveryard',
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Ayo Mwangi Riveryard',
                'supply_note' => 'Staff Performance Construction supply 4 · Ayo Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 315.00 NGN. It belongs on the Suppliers · Staff Performance Construction book and is not reused by another application.',
                'tax_number' => 'Lagos Tax number 4'
            ]
        );
        StaffPerformanceConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Construction diary 1 · Imani Okeke Riveryard · Riveryard'],
            [
                'owner_name' => 'Staff Performance Construction diary 1 · Imani Okeke Riveryard · Riveryard',
                'location_name' => 'Imani Okeke Riveryard',
                'closed_flag' => true,
                'attachment_ref' => 'Lagos File reference 1',
                'diary_note' => 'Staff Performance Construction diary 1 · Imani Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 254.00 NGN. It belongs on the Diary · Riveryard book and is not reused by another application.',
                'happened_at' => '2026-12-19 08:15:00'
            ]
        );
        StaffPerformanceConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Construction diary 2 · Thabo Mwangi Riveryard · Riveryard'],
            [
                'owner_name' => 'Staff Performance Construction diary 2 · Thabo Mwangi Riveryard · Riveryard',
                'location_name' => 'Thabo Mwangi Riveryard',
                'closed_flag' => false,
                'attachment_ref' => 'Lagos File reference 2',
                'diary_note' => 'Staff Performance Construction diary 2 · Thabo Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 278.00 NGN. It belongs on the Diary · Riveryard book and is not reused by another application.',
                'happened_at' => '2026-12-20 09:15:00'
            ]
        );
        StaffPerformanceConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Construction diary 3 · Nia Okeke Riveryard · Riveryard'],
            [
                'owner_name' => 'Staff Performance Construction diary 3 · Nia Okeke Riveryard · Riveryard',
                'location_name' => 'Nia Okeke Riveryard',
                'closed_flag' => true,
                'attachment_ref' => 'Lagos File reference 3',
                'diary_note' => 'Staff Performance Construction diary 3 · Nia Okeke Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 302.00 NGN. It belongs on the Diary · Riveryard book and is not reused by another application.',
                'happened_at' => '2026-12-21 10:15:00'
            ]
        );
        StaffPerformanceConstructionDiary::query()->updateOrCreate(
            ['owner_name' => 'Staff Performance Construction diary 4 · Sefu Mwangi Riveryard · Riveryard'],
            [
                'owner_name' => 'Staff Performance Construction diary 4 · Sefu Mwangi Riveryard · Riveryard',
                'location_name' => 'Sefu Mwangi Riveryard',
                'closed_flag' => false,
                'attachment_ref' => 'Lagos File reference 4',
                'diary_note' => 'Staff Performance Construction diary 4 · Sefu Mwangi Riveryard · Riveryard is a construction row for Riveryard in Lagos, Nigeria. The amount on this row is 326.00 NGN. It belongs on the Diary · Riveryard book and is not reused by another application.',
                'happened_at' => '2026-12-22 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-construction-open'],
            [
                'title' => 'How Riveryard opens Staff Performance Construction',
                'excerpt' => 'Open Riveryard when the site in Lagos needs Staff Performance Construction handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Riveryard in Lagos runs Staff Performance Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-construction-monday'],
            [
                'title' => 'Staff Performance Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Staff Performance Construction, then Money · Riveryard, then Diary · Riveryard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
