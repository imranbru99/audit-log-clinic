<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogClinicRecord;
use App\Models\AuditLogClinicParty;
use App\Models\AuditLogClinicCash;
use App\Models\AuditLogClinicCrew;
use App\Models\AuditLogClinicSupply;
use App\Models\AuditLogClinicDiary;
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
                'name' => 'Kindredandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97700000326',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-clinic.test'],
            [
                'name' => 'Amina Khan Kindredandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+977000003261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-clinic.test'],
            [
                'name' => 'Yusuf Rahman Kindredandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+977000003262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredandco',
            'legal_name' => 'Kindredandco Audit Log Clinic',
            'tagline' => 'Audit Log Clinic in Kathmandu',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nepal',
            'city' => 'Kathmandu',
            'currency' => 'NPR',
            'address' => '426 Durbar Marg, Kathmandu, Nepal',
            'timezone' => 'Asia/Kathmandu',
            'locale' => 'ne_NP',
            'company_phone' => '+97700000326',
            'company_email' => 'hello@audit-log-clinic.test',
            'whatsapp' => '97700000326',
            'service_area' => 'Kathmandu, Nepal',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'KIND-0326',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Audit Log Clinic record 1 · Amina Khan Kindredandco · Kindredandco'],
            [
                'chart_no' => 'Audit Log Clinic record 1 · Amina Khan Kindredandco · Kindredandco',
                'clinician_name' => 'Amina Khan Kindredandco',
                'fee_amount' => 1434.00,
                'due_on' => '2026-12-03',
                'external_ref' => 'Kathmandu External reference 1',
                'condition_note' => 'Audit Log Clinic record 1 · Amina Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1434.00 NPR. It belongs on the Audit Log Clinic book and is not reused by another application.'
            ]
        );
        AuditLogClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Audit Log Clinic record 2 · Yusuf Rahman Kindredandco · Kindredandco'],
            [
                'chart_no' => 'Audit Log Clinic record 2 · Yusuf Rahman Kindredandco · Kindredandco',
                'clinician_name' => 'Yusuf Rahman Kindredandco',
                'fee_amount' => 1458.00,
                'due_on' => '2026-12-04',
                'external_ref' => 'Kathmandu External reference 2',
                'condition_note' => 'Audit Log Clinic record 2 · Yusuf Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1458.00 NPR. It belongs on the Audit Log Clinic book and is not reused by another application.'
            ]
        );
        AuditLogClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Audit Log Clinic record 3 · Noor Khan Kindredandco · Kindredandco'],
            [
                'chart_no' => 'Audit Log Clinic record 3 · Noor Khan Kindredandco · Kindredandco',
                'clinician_name' => 'Noor Khan Kindredandco',
                'fee_amount' => 1482.00,
                'due_on' => '2026-12-05',
                'external_ref' => 'Kathmandu External reference 3',
                'condition_note' => 'Audit Log Clinic record 3 · Noor Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1482.00 NPR. It belongs on the Audit Log Clinic book and is not reused by another application.'
            ]
        );
        AuditLogClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'Audit Log Clinic record 4 · Farid Rahman Kindredandco · Kindredandco'],
            [
                'chart_no' => 'Audit Log Clinic record 4 · Farid Rahman Kindredandco · Kindredandco',
                'clinician_name' => 'Farid Rahman Kindredandco',
                'fee_amount' => 1506.00,
                'due_on' => '2026-12-06',
                'external_ref' => 'Kathmandu External reference 4',
                'condition_note' => 'Audit Log Clinic record 4 · Farid Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1506.00 NPR. It belongs on the Audit Log Clinic book and is not reused by another application.'
            ]
        );
        AuditLogClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Audit Log Clinic party 1 · Hana Khan Kindredandco · Kindredandco'],
            [
                'patient_name' => 'Audit Log Clinic party 1 · Hana Khan Kindredandco · Kindredandco',
                'chart_no' => 'Kathmandu Chart 1',
                'visit_count' => 58,
                'next_visit' => '2026-12-03',
                'owner_name' => 'Hana Khan Kindredandco',
                'window_start' => '2026-12-03 08:15:00'
            ]
        );
        AuditLogClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Audit Log Clinic party 2 · Imran Rahman Kindredandco · Kindredandco'],
            [
                'patient_name' => 'Audit Log Clinic party 2 · Imran Rahman Kindredandco · Kindredandco',
                'chart_no' => 'Kathmandu Chart 2',
                'visit_count' => 63,
                'next_visit' => '2026-12-04',
                'owner_name' => 'Imran Rahman Kindredandco',
                'window_start' => '2026-12-04 09:15:00'
            ]
        );
        AuditLogClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Audit Log Clinic party 3 · Sadia Khan Kindredandco · Kindredandco'],
            [
                'patient_name' => 'Audit Log Clinic party 3 · Sadia Khan Kindredandco · Kindredandco',
                'chart_no' => 'Kathmandu Chart 3',
                'visit_count' => 68,
                'next_visit' => '2026-12-05',
                'owner_name' => 'Sadia Khan Kindredandco',
                'window_start' => '2026-12-05 10:15:00'
            ]
        );
        AuditLogClinicParty::query()->updateOrCreate(
            ['patient_name' => 'Audit Log Clinic party 4 · Rahim Rahman Kindredandco · Kindredandco'],
            [
                'patient_name' => 'Audit Log Clinic party 4 · Rahim Rahman Kindredandco · Kindredandco',
                'chart_no' => 'Kathmandu Chart 4',
                'visit_count' => 73,
                'next_visit' => '2026-12-06',
                'owner_name' => 'Rahim Rahman Kindredandco',
                'window_start' => '2026-12-06 11:15:00'
            ]
        );
        AuditLogClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Clinic cash 1 · Lamia Khan Kindredandco · Kindredandco'],
            [
                'currency_code' => 'Audit Log Clinic cash 1 · Lamia Khan Kindredandco · Kindredandco',
                'money_note' => 'Audit Log Clinic cash 1 · Lamia Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1456.00 NPR. It belongs on the Money · Kindredandco book and is not reused by another application.',
                'issued_on' => '2026-12-03',
                'net_amount' => 1456.00,
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        AuditLogClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Clinic cash 2 · Kabir Rahman Kindredandco · Kindredandco'],
            [
                'currency_code' => 'Audit Log Clinic cash 2 · Kabir Rahman Kindredandco · Kindredandco',
                'money_note' => 'Audit Log Clinic cash 2 · Kabir Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1480.00 NPR. It belongs on the Money · Kindredandco book and is not reused by another application.',
                'issued_on' => '2026-12-04',
                'net_amount' => 1480.00,
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        AuditLogClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Clinic cash 3 · Nusrat Khan Kindredandco · Kindredandco'],
            [
                'currency_code' => 'Audit Log Clinic cash 3 · Nusrat Khan Kindredandco · Kindredandco',
                'money_note' => 'Audit Log Clinic cash 3 · Nusrat Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1504.00 NPR. It belongs on the Money · Kindredandco book and is not reused by another application.',
                'issued_on' => '2026-12-05',
                'net_amount' => 1504.00,
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        AuditLogClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Audit Log Clinic cash 4 · Tariq Rahman Kindredandco · Kindredandco'],
            [
                'currency_code' => 'Audit Log Clinic cash 4 · Tariq Rahman Kindredandco · Kindredandco',
                'money_note' => 'Audit Log Clinic cash 4 · Tariq Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1528.00 NPR. It belongs on the Money · Kindredandco book and is not reused by another application.',
                'issued_on' => '2026-12-06',
                'net_amount' => 1528.00,
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        AuditLogClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Clinic crew 1 · Amina Khan Kindredandco · Kindredandco'],
            [
                'station_name' => 'Audit Log Clinic crew 1 · Amina Khan Kindredandco · Kindredandco',
                'skill_name' => 'Amina Khan Kindredandco',
                'emergency_name' => 'Amina Khan Kindredandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-03',
                'active_crew' => true
            ]
        );
        AuditLogClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Clinic crew 2 · Yusuf Rahman Kindredandco · Kindredandco'],
            [
                'station_name' => 'Audit Log Clinic crew 2 · Yusuf Rahman Kindredandco · Kindredandco',
                'skill_name' => 'Yusuf Rahman Kindredandco',
                'emergency_name' => 'Yusuf Rahman Kindredandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-04',
                'active_crew' => false
            ]
        );
        AuditLogClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Clinic crew 3 · Noor Khan Kindredandco · Kindredandco'],
            [
                'station_name' => 'Audit Log Clinic crew 3 · Noor Khan Kindredandco · Kindredandco',
                'skill_name' => 'Noor Khan Kindredandco',
                'emergency_name' => 'Noor Khan Kindredandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-05',
                'active_crew' => true
            ]
        );
        AuditLogClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Audit Log Clinic crew 4 · Farid Rahman Kindredandco · Kindredandco'],
            [
                'station_name' => 'Audit Log Clinic crew 4 · Farid Rahman Kindredandco · Kindredandco',
                'skill_name' => 'Farid Rahman Kindredandco',
                'emergency_name' => 'Farid Rahman Kindredandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-06',
                'active_crew' => false
            ]
        );
        AuditLogClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Audit Log Clinic supply 1 · Hana Khan Kindredandco · Kindredandco'],
            [
                'sku_code' => 'Audit Log Clinic supply 1 · Hana Khan Kindredandco · Kindredandco',
                'next_delivery' => '2026-12-03',
                'preferred' => true,
                'contact_name' => 'Hana Khan Kindredandco',
                'contract_until' => '2026-12-03',
                'tax_number' => 'Kathmandu Tax number 1'
            ]
        );
        AuditLogClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Audit Log Clinic supply 2 · Imran Rahman Kindredandco · Kindredandco'],
            [
                'sku_code' => 'Audit Log Clinic supply 2 · Imran Rahman Kindredandco · Kindredandco',
                'next_delivery' => '2026-12-04',
                'preferred' => false,
                'contact_name' => 'Imran Rahman Kindredandco',
                'contract_until' => '2026-12-04',
                'tax_number' => 'Kathmandu Tax number 2'
            ]
        );
        AuditLogClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Audit Log Clinic supply 3 · Sadia Khan Kindredandco · Kindredandco'],
            [
                'sku_code' => 'Audit Log Clinic supply 3 · Sadia Khan Kindredandco · Kindredandco',
                'next_delivery' => '2026-12-05',
                'preferred' => true,
                'contact_name' => 'Sadia Khan Kindredandco',
                'contract_until' => '2026-12-05',
                'tax_number' => 'Kathmandu Tax number 3'
            ]
        );
        AuditLogClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'Audit Log Clinic supply 4 · Rahim Rahman Kindredandco · Kindredandco'],
            [
                'sku_code' => 'Audit Log Clinic supply 4 · Rahim Rahman Kindredandco · Kindredandco',
                'next_delivery' => '2026-12-06',
                'preferred' => false,
                'contact_name' => 'Rahim Rahman Kindredandco',
                'contract_until' => '2026-12-06',
                'tax_number' => 'Kathmandu Tax number 4'
            ]
        );
        AuditLogClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Audit Log Clinic diary 1 · Lamia Khan Kindredandco · Kindredandco'],
            [
                'witness_name' => 'Audit Log Clinic diary 1 · Lamia Khan Kindredandco · Kindredandco',
                'next_step' => 'Kathmandu Next step 1',
                'diary_note' => 'Audit Log Clinic diary 1 · Lamia Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1489.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'happened_at' => '2026-12-03 08:15:00',
                'entry_body' => 'Audit Log Clinic diary 1 · Lamia Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1489.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        AuditLogClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Audit Log Clinic diary 2 · Kabir Rahman Kindredandco · Kindredandco'],
            [
                'witness_name' => 'Audit Log Clinic diary 2 · Kabir Rahman Kindredandco · Kindredandco',
                'next_step' => 'Kathmandu Next step 2',
                'diary_note' => 'Audit Log Clinic diary 2 · Kabir Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1513.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'happened_at' => '2026-12-04 09:15:00',
                'entry_body' => 'Audit Log Clinic diary 2 · Kabir Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1513.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        AuditLogClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Audit Log Clinic diary 3 · Nusrat Khan Kindredandco · Kindredandco'],
            [
                'witness_name' => 'Audit Log Clinic diary 3 · Nusrat Khan Kindredandco · Kindredandco',
                'next_step' => 'Kathmandu Next step 3',
                'diary_note' => 'Audit Log Clinic diary 3 · Nusrat Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1537.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'happened_at' => '2026-12-05 10:15:00',
                'entry_body' => 'Audit Log Clinic diary 3 · Nusrat Khan Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1537.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        AuditLogClinicDiary::query()->updateOrCreate(
            ['witness_name' => 'Audit Log Clinic diary 4 · Tariq Rahman Kindredandco · Kindredandco'],
            [
                'witness_name' => 'Audit Log Clinic diary 4 · Tariq Rahman Kindredandco · Kindredandco',
                'next_step' => 'Kathmandu Next step 4',
                'diary_note' => 'Audit Log Clinic diary 4 · Tariq Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1561.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'happened_at' => '2026-12-06 11:15:00',
                'entry_body' => 'Audit Log Clinic diary 4 · Tariq Rahman Kindredandco · Kindredandco is a healthcare row for Kindredandco in Kathmandu, Nepal. The amount on this row is 1561.00 NPR. It belongs on the Diary · Kindredandco book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-clinic-open'],
            [
                'title' => 'How Kindredandco opens Audit Log Clinic',
                'excerpt' => 'Kathmandu is where Kindredandco put Audit Log Clinic. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Kindredandco in Kathmandu runs Audit Log Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-clinic-monday'],
            [
                'title' => 'Audit Log Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Audit Log Clinic, then Money · Kindredandco, then Diary · Kindredandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
