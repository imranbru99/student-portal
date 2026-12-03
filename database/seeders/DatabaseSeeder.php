<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentPortalRecord;
use App\Models\StudentPortalParty;
use App\Models\StudentPortalCash;
use App\Models\StudentPortalCrew;
use App\Models\StudentPortalSupply;
use App\Models\StudentPortalDiary;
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
                'name' => 'Civicroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000368',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@student-portal.test'],
            [
                'name' => 'Elena Lind Civicroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000003681',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@student-portal.test'],
            [
                'name' => 'Jonas Keller Civicroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000003682',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicroom',
            'legal_name' => 'Civicroom Student Portal',
            'tagline' => 'Student Portal in Auckland',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '468 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000368',
            'company_email' => 'hello@student-portal.test',
            'whatsapp' => '6400000368',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'CIVI-0368',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StudentPortalRecord::query()->updateOrCreate(
            ['student_code' => 'Student Portal record 1 · Elena Lind Civicroom · Civicroom'],
            [
                'student_code' => 'Student Portal record 1 · Elena Lind Civicroom · Civicroom',
                'course_name' => 'Elena Lind Civicroom',
                'enrolled_on' => '2026-12-18',
                'present_flag' => true,
                'opened_on' => '2026-12-18',
                'window_end' => '2026-12-18 08:15:00'
            ]
        );
        StudentPortalRecord::query()->updateOrCreate(
            ['student_code' => 'Student Portal record 2 · Jonas Keller Civicroom · Civicroom'],
            [
                'student_code' => 'Student Portal record 2 · Jonas Keller Civicroom · Civicroom',
                'course_name' => 'Jonas Keller Civicroom',
                'enrolled_on' => '2026-12-19',
                'present_flag' => false,
                'opened_on' => '2026-12-19',
                'window_end' => '2026-12-19 09:15:00'
            ]
        );
        StudentPortalRecord::query()->updateOrCreate(
            ['student_code' => 'Student Portal record 3 · Ines Lind Civicroom · Civicroom'],
            [
                'student_code' => 'Student Portal record 3 · Ines Lind Civicroom · Civicroom',
                'course_name' => 'Ines Lind Civicroom',
                'enrolled_on' => '2026-12-20',
                'present_flag' => true,
                'opened_on' => '2026-12-20',
                'window_end' => '2026-12-20 10:15:00'
            ]
        );
        StudentPortalRecord::query()->updateOrCreate(
            ['student_code' => 'Student Portal record 4 · Hugo Keller Civicroom · Civicroom'],
            [
                'student_code' => 'Student Portal record 4 · Hugo Keller Civicroom · Civicroom',
                'course_name' => 'Hugo Keller Civicroom',
                'enrolled_on' => '2026-12-21',
                'present_flag' => false,
                'opened_on' => '2026-12-21',
                'window_end' => '2026-12-21 11:15:00'
            ]
        );
        StudentPortalParty::query()->updateOrCreate(
            ['learner_name' => 'Student Portal party 1 · Greta Lind Civicroom · Civicroom'],
            [
                'learner_name' => 'Student Portal party 1 · Greta Lind Civicroom · Civicroom',
                'guardian_name' => 'Greta Lind Civicroom',
                'attendance_pct' => 10,
                'active_student' => true,
                'learner_note' => 'Student Portal party 1 · Greta Lind Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2243.00 NZD. It belongs on the Accounts · Student Portal book and is not reused by another application.',
                'location_name' => 'Greta Lind Civicroom'
            ]
        );
        StudentPortalParty::query()->updateOrCreate(
            ['learner_name' => 'Student Portal party 2 · Luca Keller Civicroom · Civicroom'],
            [
                'learner_name' => 'Student Portal party 2 · Luca Keller Civicroom · Civicroom',
                'guardian_name' => 'Luca Keller Civicroom',
                'attendance_pct' => 15,
                'active_student' => false,
                'learner_note' => 'Student Portal party 2 · Luca Keller Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2267.00 NZD. It belongs on the Accounts · Student Portal book and is not reused by another application.',
                'location_name' => 'Luca Keller Civicroom'
            ]
        );
        StudentPortalParty::query()->updateOrCreate(
            ['learner_name' => 'Student Portal party 3 · Freya Lind Civicroom · Civicroom'],
            [
                'learner_name' => 'Student Portal party 3 · Freya Lind Civicroom · Civicroom',
                'guardian_name' => 'Freya Lind Civicroom',
                'attendance_pct' => 20,
                'active_student' => true,
                'learner_note' => 'Student Portal party 3 · Freya Lind Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2291.00 NZD. It belongs on the Accounts · Student Portal book and is not reused by another application.',
                'location_name' => 'Freya Lind Civicroom'
            ]
        );
        StudentPortalParty::query()->updateOrCreate(
            ['learner_name' => 'Student Portal party 4 · Mateo Keller Civicroom · Civicroom'],
            [
                'learner_name' => 'Student Portal party 4 · Mateo Keller Civicroom · Civicroom',
                'guardian_name' => 'Mateo Keller Civicroom',
                'attendance_pct' => 25,
                'active_student' => false,
                'learner_note' => 'Student Portal party 4 · Mateo Keller Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2315.00 NZD. It belongs on the Accounts · Student Portal book and is not reused by another application.',
                'location_name' => 'Mateo Keller Civicroom'
            ]
        );
        StudentPortalCash::query()->updateOrCreate(
            ['reference_code' => 'Student Portal cash 1 · Clara Lind Civicroom · Civicroom'],
            [
                'reference_code' => 'Student Portal cash 1 · Clara Lind Civicroom · Civicroom',
                'money_note' => 'Student Portal cash 1 · Clara Lind Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2254.00 NZD. It belongs on the Money · Civicroom book and is not reused by another application.',
                'due_on' => '2026-12-18',
                'net_amount' => 2254.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        StudentPortalCash::query()->updateOrCreate(
            ['reference_code' => 'Student Portal cash 2 · Soren Keller Civicroom · Civicroom'],
            [
                'reference_code' => 'Student Portal cash 2 · Soren Keller Civicroom · Civicroom',
                'money_note' => 'Student Portal cash 2 · Soren Keller Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2278.00 NZD. It belongs on the Money · Civicroom book and is not reused by another application.',
                'due_on' => '2026-12-19',
                'net_amount' => 2278.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        StudentPortalCash::query()->updateOrCreate(
            ['reference_code' => 'Student Portal cash 3 · Petra Lind Civicroom · Civicroom'],
            [
                'reference_code' => 'Student Portal cash 3 · Petra Lind Civicroom · Civicroom',
                'money_note' => 'Student Portal cash 3 · Petra Lind Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2302.00 NZD. It belongs on the Money · Civicroom book and is not reused by another application.',
                'due_on' => '2026-12-20',
                'net_amount' => 2302.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        StudentPortalCash::query()->updateOrCreate(
            ['reference_code' => 'Student Portal cash 4 · Nolan Keller Civicroom · Civicroom'],
            [
                'reference_code' => 'Student Portal cash 4 · Nolan Keller Civicroom · Civicroom',
                'money_note' => 'Student Portal cash 4 · Nolan Keller Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2326.00 NZD. It belongs on the Money · Civicroom book and is not reused by another application.',
                'due_on' => '2026-12-21',
                'net_amount' => 2326.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        StudentPortalCrew::query()->updateOrCreate(
            ['skill_name' => 'Student Portal crew 1 · Elena Lind Civicroom · Civicroom'],
            [
                'skill_name' => 'Student Portal crew 1 · Elena Lind Civicroom · Civicroom',
                'crew_note' => 'Student Portal crew 1 · Elena Lind Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2265.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'hourly_rate' => 2265.00,
                'hired_on' => '2026-12-18',
                'hours_week' => 10,
                'active_crew' => true
            ]
        );
        StudentPortalCrew::query()->updateOrCreate(
            ['skill_name' => 'Student Portal crew 2 · Jonas Keller Civicroom · Civicroom'],
            [
                'skill_name' => 'Student Portal crew 2 · Jonas Keller Civicroom · Civicroom',
                'crew_note' => 'Student Portal crew 2 · Jonas Keller Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2289.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'hourly_rate' => 2289.00,
                'hired_on' => '2026-12-19',
                'hours_week' => 15,
                'active_crew' => false
            ]
        );
        StudentPortalCrew::query()->updateOrCreate(
            ['skill_name' => 'Student Portal crew 3 · Ines Lind Civicroom · Civicroom'],
            [
                'skill_name' => 'Student Portal crew 3 · Ines Lind Civicroom · Civicroom',
                'crew_note' => 'Student Portal crew 3 · Ines Lind Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2313.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'hourly_rate' => 2313.00,
                'hired_on' => '2026-12-20',
                'hours_week' => 20,
                'active_crew' => true
            ]
        );
        StudentPortalCrew::query()->updateOrCreate(
            ['skill_name' => 'Student Portal crew 4 · Hugo Keller Civicroom · Civicroom'],
            [
                'skill_name' => 'Student Portal crew 4 · Hugo Keller Civicroom · Civicroom',
                'crew_note' => 'Student Portal crew 4 · Hugo Keller Civicroom · Civicroom is a education row for Civicroom in Auckland, New Zealand. The amount on this row is 2337.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.',
                'hourly_rate' => 2337.00,
                'hired_on' => '2026-12-21',
                'hours_week' => 25,
                'active_crew' => false
            ]
        );
        StudentPortalSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Portal supply 1 · Greta Lind Civicroom · Civicroom'],
            [
                'contact_name' => 'Student Portal supply 1 · Greta Lind Civicroom · Civicroom',
                'min_order' => 10,
                'contract_until' => '2026-12-18',
                'warehouse_name' => 'Greta Lind Civicroom',
                'pack_qty' => 10,
                'lead_days' => 10
            ]
        );
        StudentPortalSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Portal supply 2 · Luca Keller Civicroom · Civicroom'],
            [
                'contact_name' => 'Student Portal supply 2 · Luca Keller Civicroom · Civicroom',
                'min_order' => 15,
                'contract_until' => '2026-12-19',
                'warehouse_name' => 'Luca Keller Civicroom',
                'pack_qty' => 15,
                'lead_days' => 15
            ]
        );
        StudentPortalSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Portal supply 3 · Freya Lind Civicroom · Civicroom'],
            [
                'contact_name' => 'Student Portal supply 3 · Freya Lind Civicroom · Civicroom',
                'min_order' => 20,
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Freya Lind Civicroom',
                'pack_qty' => 20,
                'lead_days' => 20
            ]
        );
        StudentPortalSupply::query()->updateOrCreate(
            ['contact_name' => 'Student Portal supply 4 · Mateo Keller Civicroom · Civicroom'],
            [
                'contact_name' => 'Student Portal supply 4 · Mateo Keller Civicroom · Civicroom',
                'min_order' => 25,
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Mateo Keller Civicroom',
                'pack_qty' => 25,
                'lead_days' => 25
            ]
        );
        StudentPortalDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Portal diary 1 · Clara Lind Civicroom · Civicroom'],
            [
                'owner_name' => 'Student Portal diary 1 · Clara Lind Civicroom · Civicroom',
                'closed_flag' => true,
                'severity' => 'info',
                'witness_name' => 'Clara Lind Civicroom',
                'minutes_spent' => 10,
                'public_flag' => true
            ]
        );
        StudentPortalDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Portal diary 2 · Soren Keller Civicroom · Civicroom'],
            [
                'owner_name' => 'Student Portal diary 2 · Soren Keller Civicroom · Civicroom',
                'closed_flag' => false,
                'severity' => 'watch',
                'witness_name' => 'Soren Keller Civicroom',
                'minutes_spent' => 15,
                'public_flag' => false
            ]
        );
        StudentPortalDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Portal diary 3 · Petra Lind Civicroom · Civicroom'],
            [
                'owner_name' => 'Student Portal diary 3 · Petra Lind Civicroom · Civicroom',
                'closed_flag' => true,
                'severity' => 'act',
                'witness_name' => 'Petra Lind Civicroom',
                'minutes_spent' => 20,
                'public_flag' => true
            ]
        );
        StudentPortalDiary::query()->updateOrCreate(
            ['owner_name' => 'Student Portal diary 4 · Nolan Keller Civicroom · Civicroom'],
            [
                'owner_name' => 'Student Portal diary 4 · Nolan Keller Civicroom · Civicroom',
                'closed_flag' => false,
                'severity' => 'stop',
                'witness_name' => 'Nolan Keller Civicroom',
                'minutes_spent' => 25,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'student-portal-open'],
            [
                'title' => 'How Civicroom opens Student Portal',
                'excerpt' => 'For education in Auckland, Civicroom uses Student Portal instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Civicroom in Auckland runs Student Portal from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'student-portal-monday'],
            [
                'title' => 'Student Portal Monday checklist',
                'category' => 'education',
                'body' => 'Open Student Portal, then Money · Civicroom, then Diary · Civicroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
