<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LibraryBusinessRecord;
use App\Models\LibraryBusinessParty;
use App\Models\LibraryBusinessCash;
use App\Models\LibraryBusinessCrew;
use App\Models\LibraryBusinessSupply;
use App\Models\LibraryBusinessDiary;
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
                'name' => 'Nimbusdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000840',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@library-business.test'],
            [
                'name' => 'Mateo Cunha Nimbusdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000008401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@library-business.test'],
            [
                'name' => 'Sofia Duarte Nimbusdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000008402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusdock',
            'legal_name' => 'Nimbusdock Library Business',
            'tagline' => 'Library Business in Santiago',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '940 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000840',
            'company_email' => 'hello@library-business.test',
            'whatsapp' => '5600000840',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'NIMB-0840',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LibraryBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Library Business record 1 · Mateo Cunha Nimbusdock · Nimbusdock'],
            [
                'job_title' => 'Library Business record 1 · Mateo Cunha Nimbusdock · Nimbusdock',
                'booked_for' => '2026-12-04 08:15:00',
                'qty_done' => 32,
                'handler_name' => 'Mateo Cunha Nimbusdock',
                'window_start' => '2026-12-04 08:15:00',
                'source_name' => 'Mateo Cunha Nimbusdock'
            ]
        );
        LibraryBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Library Business record 2 · Sofia Duarte Nimbusdock · Nimbusdock'],
            [
                'job_title' => 'Library Business record 2 · Sofia Duarte Nimbusdock · Nimbusdock',
                'booked_for' => '2026-12-05 09:15:00',
                'qty_done' => 37,
                'handler_name' => 'Sofia Duarte Nimbusdock',
                'window_start' => '2026-12-05 09:15:00',
                'source_name' => 'Sofia Duarte Nimbusdock'
            ]
        );
        LibraryBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Library Business record 3 · Camila Cunha Nimbusdock · Nimbusdock'],
            [
                'job_title' => 'Library Business record 3 · Camila Cunha Nimbusdock · Nimbusdock',
                'booked_for' => '2026-12-06 10:15:00',
                'qty_done' => 42,
                'handler_name' => 'Camila Cunha Nimbusdock',
                'window_start' => '2026-12-06 10:15:00',
                'source_name' => 'Camila Cunha Nimbusdock'
            ]
        );
        LibraryBusinessRecord::query()->updateOrCreate(
            ['job_title' => 'Library Business record 4 · Andre Duarte Nimbusdock · Nimbusdock'],
            [
                'job_title' => 'Library Business record 4 · Andre Duarte Nimbusdock · Nimbusdock',
                'booked_for' => '2026-12-07 11:15:00',
                'qty_done' => 47,
                'handler_name' => 'Andre Duarte Nimbusdock',
                'window_start' => '2026-12-07 11:15:00',
                'source_name' => 'Andre Duarte Nimbusdock'
            ]
        );
        LibraryBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Library Business party 1 · Lucia Cunha Nimbusdock · Nimbusdock'],
            [
                'account_name' => 'Library Business party 1 · Lucia Cunha Nimbusdock · Nimbusdock',
                'contact_name' => 'Lucia Cunha Nimbusdock',
                'quantity_count' => 32,
                'window_end' => '2026-12-04 08:15:00',
                'condition_note' => 'Library Business party 1 · Lucia Cunha Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1611.00 CLP. It belongs on the Accounts · Library Business book and is not reused by another application.',
                'source_name' => 'Lucia Cunha Nimbusdock'
            ]
        );
        LibraryBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Library Business party 2 · Diego Duarte Nimbusdock · Nimbusdock'],
            [
                'account_name' => 'Library Business party 2 · Diego Duarte Nimbusdock · Nimbusdock',
                'contact_name' => 'Diego Duarte Nimbusdock',
                'quantity_count' => 37,
                'window_end' => '2026-12-05 09:15:00',
                'condition_note' => 'Library Business party 2 · Diego Duarte Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1635.00 CLP. It belongs on the Accounts · Library Business book and is not reused by another application.',
                'source_name' => 'Diego Duarte Nimbusdock'
            ]
        );
        LibraryBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Library Business party 3 · Valentina Cunha Nimbusdock · Nimbusdock'],
            [
                'account_name' => 'Library Business party 3 · Valentina Cunha Nimbusdock · Nimbusdock',
                'contact_name' => 'Valentina Cunha Nimbusdock',
                'quantity_count' => 42,
                'window_end' => '2026-12-06 10:15:00',
                'condition_note' => 'Library Business party 3 · Valentina Cunha Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1659.00 CLP. It belongs on the Accounts · Library Business book and is not reused by another application.',
                'source_name' => 'Valentina Cunha Nimbusdock'
            ]
        );
        LibraryBusinessParty::query()->updateOrCreate(
            ['account_name' => 'Library Business party 4 · Noah Duarte Nimbusdock · Nimbusdock'],
            [
                'account_name' => 'Library Business party 4 · Noah Duarte Nimbusdock · Nimbusdock',
                'contact_name' => 'Noah Duarte Nimbusdock',
                'quantity_count' => 47,
                'window_end' => '2026-12-07 11:15:00',
                'condition_note' => 'Library Business party 4 · Noah Duarte Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1683.00 CLP. It belongs on the Accounts · Library Business book and is not reused by another application.',
                'source_name' => 'Noah Duarte Nimbusdock'
            ]
        );
        LibraryBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'Library Business cash 1 · Isabella Cunha Nimbusdock · Nimbusdock'],
            [
                'reference_code' => 'Library Business cash 1 · Isabella Cunha Nimbusdock · Nimbusdock',
                'chase_on' => '2026-12-04',
                'receipt_sent' => true,
                'due_on' => '2026-12-04',
                'net_amount' => 1622.00,
                'method_name' => 'cash'
            ]
        );
        LibraryBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'Library Business cash 2 · Leo Duarte Nimbusdock · Nimbusdock'],
            [
                'reference_code' => 'Library Business cash 2 · Leo Duarte Nimbusdock · Nimbusdock',
                'chase_on' => '2026-12-05',
                'receipt_sent' => false,
                'due_on' => '2026-12-05',
                'net_amount' => 1646.00,
                'method_name' => 'card'
            ]
        );
        LibraryBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'Library Business cash 3 · Maya Cunha Nimbusdock · Nimbusdock'],
            [
                'reference_code' => 'Library Business cash 3 · Maya Cunha Nimbusdock · Nimbusdock',
                'chase_on' => '2026-12-06',
                'receipt_sent' => true,
                'due_on' => '2026-12-06',
                'net_amount' => 1670.00,
                'method_name' => 'transfer'
            ]
        );
        LibraryBusinessCash::query()->updateOrCreate(
            ['reference_code' => 'Library Business cash 4 · Owen Duarte Nimbusdock · Nimbusdock'],
            [
                'reference_code' => 'Library Business cash 4 · Owen Duarte Nimbusdock · Nimbusdock',
                'chase_on' => '2026-12-07',
                'receipt_sent' => false,
                'due_on' => '2026-12-07',
                'net_amount' => 1694.00,
                'method_name' => 'credit'
            ]
        );
        LibraryBusinessCrew::query()->updateOrCreate(
            ['language_name' => 'Library Business crew 1 · Mateo Cunha Nimbusdock · Nimbusdock'],
            [
                'language_name' => 'Library Business crew 1 · Mateo Cunha Nimbusdock · Nimbusdock',
                'hourly_rate' => 1633.00,
                'hired_on' => '2026-12-04',
                'hours_week' => 32,
                'active_crew' => true,
                'crew_note' => 'Library Business crew 1 · Mateo Cunha Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1633.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.'
            ]
        );
        LibraryBusinessCrew::query()->updateOrCreate(
            ['language_name' => 'Library Business crew 2 · Sofia Duarte Nimbusdock · Nimbusdock'],
            [
                'language_name' => 'Library Business crew 2 · Sofia Duarte Nimbusdock · Nimbusdock',
                'hourly_rate' => 1657.00,
                'hired_on' => '2026-12-05',
                'hours_week' => 37,
                'active_crew' => false,
                'crew_note' => 'Library Business crew 2 · Sofia Duarte Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1657.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.'
            ]
        );
        LibraryBusinessCrew::query()->updateOrCreate(
            ['language_name' => 'Library Business crew 3 · Camila Cunha Nimbusdock · Nimbusdock'],
            [
                'language_name' => 'Library Business crew 3 · Camila Cunha Nimbusdock · Nimbusdock',
                'hourly_rate' => 1681.00,
                'hired_on' => '2026-12-06',
                'hours_week' => 42,
                'active_crew' => true,
                'crew_note' => 'Library Business crew 3 · Camila Cunha Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1681.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.'
            ]
        );
        LibraryBusinessCrew::query()->updateOrCreate(
            ['language_name' => 'Library Business crew 4 · Andre Duarte Nimbusdock · Nimbusdock'],
            [
                'language_name' => 'Library Business crew 4 · Andre Duarte Nimbusdock · Nimbusdock',
                'hourly_rate' => 1705.00,
                'hired_on' => '2026-12-07',
                'hours_week' => 47,
                'active_crew' => false,
                'crew_note' => 'Library Business crew 4 · Andre Duarte Nimbusdock · Nimbusdock is a local business row for Nimbusdock in Santiago, Chile. The amount on this row is 1705.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.'
            ]
        );
        LibraryBusinessSupply::query()->updateOrCreate(
            ['contact_name' => 'Library Business supply 1 · Lucia Cunha Nimbusdock · Nimbusdock'],
            [
                'contact_name' => 'Library Business supply 1 · Lucia Cunha Nimbusdock · Nimbusdock',
                'contract_until' => '2026-12-04',
                'quality_ok' => true,
                'tax_number' => 'Santiago Tax number 1',
                'pack_qty' => 32,
                'lead_days' => 32
            ]
        );
        LibraryBusinessSupply::query()->updateOrCreate(
            ['contact_name' => 'Library Business supply 2 · Diego Duarte Nimbusdock · Nimbusdock'],
            [
                'contact_name' => 'Library Business supply 2 · Diego Duarte Nimbusdock · Nimbusdock',
                'contract_until' => '2026-12-05',
                'quality_ok' => false,
                'tax_number' => 'Santiago Tax number 2',
                'pack_qty' => 37,
                'lead_days' => 37
            ]
        );
        LibraryBusinessSupply::query()->updateOrCreate(
            ['contact_name' => 'Library Business supply 3 · Valentina Cunha Nimbusdock · Nimbusdock'],
            [
                'contact_name' => 'Library Business supply 3 · Valentina Cunha Nimbusdock · Nimbusdock',
                'contract_until' => '2026-12-06',
                'quality_ok' => true,
                'tax_number' => 'Santiago Tax number 3',
                'pack_qty' => 42,
                'lead_days' => 42
            ]
        );
        LibraryBusinessSupply::query()->updateOrCreate(
            ['contact_name' => 'Library Business supply 4 · Noah Duarte Nimbusdock · Nimbusdock'],
            [
                'contact_name' => 'Library Business supply 4 · Noah Duarte Nimbusdock · Nimbusdock',
                'contract_until' => '2026-12-07',
                'quality_ok' => false,
                'tax_number' => 'Santiago Tax number 4',
                'pack_qty' => 47,
                'lead_days' => 47
            ]
        );
        LibraryBusinessDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Business diary 1 · Isabella Cunha Nimbusdock · Nimbusdock'],
            [
                'owner_name' => 'Library Business diary 1 · Isabella Cunha Nimbusdock · Nimbusdock',
                'closed_flag' => true,
                'severity' => 'info',
                'attachment_ref' => 'Santiago File reference 1',
                'public_flag' => true,
                'next_step' => 'Santiago Next step 1'
            ]
        );
        LibraryBusinessDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Business diary 2 · Leo Duarte Nimbusdock · Nimbusdock'],
            [
                'owner_name' => 'Library Business diary 2 · Leo Duarte Nimbusdock · Nimbusdock',
                'closed_flag' => false,
                'severity' => 'watch',
                'attachment_ref' => 'Santiago File reference 2',
                'public_flag' => false,
                'next_step' => 'Santiago Next step 2'
            ]
        );
        LibraryBusinessDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Business diary 3 · Maya Cunha Nimbusdock · Nimbusdock'],
            [
                'owner_name' => 'Library Business diary 3 · Maya Cunha Nimbusdock · Nimbusdock',
                'closed_flag' => true,
                'severity' => 'act',
                'attachment_ref' => 'Santiago File reference 3',
                'public_flag' => true,
                'next_step' => 'Santiago Next step 3'
            ]
        );
        LibraryBusinessDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Business diary 4 · Owen Duarte Nimbusdock · Nimbusdock'],
            [
                'owner_name' => 'Library Business diary 4 · Owen Duarte Nimbusdock · Nimbusdock',
                'closed_flag' => false,
                'severity' => 'stop',
                'attachment_ref' => 'Santiago File reference 4',
                'public_flag' => false,
                'next_step' => 'Santiago Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'library-business-open'],
            [
                'title' => 'How Nimbusdock opens Library Business',
                'excerpt' => 'Nimbusdock in Santiago: For local business in Santiago, Nimbusdock uses Library Business instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Nimbusdock in Santiago runs Library Business from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'library-business-monday'],
            [
                'title' => 'Library Business Monday checklist',
                'category' => 'local business',
                'body' => 'Open Library Business, then Money · Nimbusdock, then Diary · Nimbusdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
