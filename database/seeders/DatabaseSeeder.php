<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmDashboardRecord;
use App\Models\FarmDashboardParty;
use App\Models\FarmDashboardCash;
use App\Models\FarmDashboardCrew;
use App\Models\FarmDashboardSupply;
use App\Models\FarmDashboardDiary;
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
                'name' => 'Brightpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000506',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-dashboard.test'],
            [
                'name' => 'Elena Rossi Brightpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000005061',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-dashboard.test'],
            [
                'name' => 'Jonas Berg Brightpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000005062',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightpost',
            'legal_name' => 'Brightpost Farm Dashboard',
            'tagline' => 'Farm Dashboard in Auckland',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '606 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000506',
            'company_email' => 'hello@farm-dashboard.test',
            'whatsapp' => '6400000506',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'BRIG-0506',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Dashboard record 1 · Elena Rossi Brightpost · Brightpost'],
            [
                'field_code' => 'Farm Dashboard record 1 · Elena Rossi Brightpost · Brightpost',
                'crop_name' => 'Elena Rossi Brightpost',
                'irrigated' => true,
                'channel_name' => 'Elena Rossi Brightpost',
                'balance_due' => 54.00,
                'sequence_no' => 58
            ]
        );
        FarmDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Dashboard record 2 · Jonas Berg Brightpost · Brightpost'],
            [
                'field_code' => 'Farm Dashboard record 2 · Jonas Berg Brightpost · Brightpost',
                'crop_name' => 'Jonas Berg Brightpost',
                'irrigated' => false,
                'channel_name' => 'Jonas Berg Brightpost',
                'balance_due' => 78.00,
                'sequence_no' => 63
            ]
        );
        FarmDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Dashboard record 3 · Ines Rossi Brightpost · Brightpost'],
            [
                'field_code' => 'Farm Dashboard record 3 · Ines Rossi Brightpost · Brightpost',
                'crop_name' => 'Ines Rossi Brightpost',
                'irrigated' => true,
                'channel_name' => 'Ines Rossi Brightpost',
                'balance_due' => 102.00,
                'sequence_no' => 68
            ]
        );
        FarmDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Dashboard record 4 · Hugo Berg Brightpost · Brightpost'],
            [
                'field_code' => 'Farm Dashboard record 4 · Hugo Berg Brightpost · Brightpost',
                'crop_name' => 'Hugo Berg Brightpost',
                'irrigated' => false,
                'channel_name' => 'Hugo Berg Brightpost',
                'balance_due' => 126.00,
                'sequence_no' => 73
            ]
        );
        FarmDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Dashboard party 1 · Greta Rossi Brightpost · Brightpost'],
            [
                'account_name' => 'Farm Dashboard party 1 · Greta Rossi Brightpost · Brightpost',
                'contact_name' => 'Greta Rossi Brightpost',
                'credit_ok' => true,
                'quantity_count' => 58,
                'window_end' => '2026-12-21 08:15:00',
                'sequence_no' => 58
            ]
        );
        FarmDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Dashboard party 2 · Luca Berg Brightpost · Brightpost'],
            [
                'account_name' => 'Farm Dashboard party 2 · Luca Berg Brightpost · Brightpost',
                'contact_name' => 'Luca Berg Brightpost',
                'credit_ok' => false,
                'quantity_count' => 63,
                'window_end' => '2026-12-22 09:15:00',
                'sequence_no' => 63
            ]
        );
        FarmDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Dashboard party 3 · Freya Rossi Brightpost · Brightpost'],
            [
                'account_name' => 'Farm Dashboard party 3 · Freya Rossi Brightpost · Brightpost',
                'contact_name' => 'Freya Rossi Brightpost',
                'credit_ok' => true,
                'quantity_count' => 68,
                'window_end' => '2026-12-23 10:15:00',
                'sequence_no' => 68
            ]
        );
        FarmDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Dashboard party 4 · Mateo Berg Brightpost · Brightpost'],
            [
                'account_name' => 'Farm Dashboard party 4 · Mateo Berg Brightpost · Brightpost',
                'contact_name' => 'Mateo Berg Brightpost',
                'credit_ok' => false,
                'quantity_count' => 73,
                'window_end' => '2026-12-24 11:15:00',
                'sequence_no' => 73
            ]
        );
        FarmDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Dashboard cash 1 · Clara Rossi Brightpost · Brightpost'],
            [
                'money_title' => 'Farm Dashboard cash 1 · Clara Rossi Brightpost · Brightpost',
                'payer_name' => 'Clara Rossi Brightpost',
                'paid_amount' => 76.00,
                'money_state' => 'draft',
                'approved_flag' => true,
                'money_note' => 'Farm Dashboard cash 1 · Clara Rossi Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 76.00 NZD. It belongs on the Money · Brightpost book and is not reused by another application.'
            ]
        );
        FarmDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Dashboard cash 2 · Soren Berg Brightpost · Brightpost'],
            [
                'money_title' => 'Farm Dashboard cash 2 · Soren Berg Brightpost · Brightpost',
                'payer_name' => 'Soren Berg Brightpost',
                'paid_amount' => 100.00,
                'money_state' => 'sent',
                'approved_flag' => false,
                'money_note' => 'Farm Dashboard cash 2 · Soren Berg Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 100.00 NZD. It belongs on the Money · Brightpost book and is not reused by another application.'
            ]
        );
        FarmDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Dashboard cash 3 · Petra Rossi Brightpost · Brightpost'],
            [
                'money_title' => 'Farm Dashboard cash 3 · Petra Rossi Brightpost · Brightpost',
                'payer_name' => 'Petra Rossi Brightpost',
                'paid_amount' => 124.00,
                'money_state' => 'partial',
                'approved_flag' => true,
                'money_note' => 'Farm Dashboard cash 3 · Petra Rossi Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 124.00 NZD. It belongs on the Money · Brightpost book and is not reused by another application.'
            ]
        );
        FarmDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Dashboard cash 4 · Nolan Berg Brightpost · Brightpost'],
            [
                'money_title' => 'Farm Dashboard cash 4 · Nolan Berg Brightpost · Brightpost',
                'payer_name' => 'Nolan Berg Brightpost',
                'paid_amount' => 148.00,
                'money_state' => 'paid',
                'approved_flag' => false,
                'money_note' => 'Farm Dashboard cash 4 · Nolan Berg Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 148.00 NZD. It belongs on the Money · Brightpost book and is not reused by another application.'
            ]
        );
        FarmDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Dashboard crew 1 · Elena Rossi Brightpost · Brightpost'],
            [
                'crew_name' => 'Farm Dashboard crew 1 · Elena Rossi Brightpost · Brightpost',
                'role_title' => 'Auckland Role title 1',
                'skill_name' => 'Elena Rossi Brightpost',
                'review_on' => '2026-12-21',
                'badge_code' => 'Auckland Badge 1',
                'crew_note' => 'Farm Dashboard crew 1 · Elena Rossi Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 87.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        FarmDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Dashboard crew 2 · Jonas Berg Brightpost · Brightpost'],
            [
                'crew_name' => 'Farm Dashboard crew 2 · Jonas Berg Brightpost · Brightpost',
                'role_title' => 'Auckland Role title 2',
                'skill_name' => 'Jonas Berg Brightpost',
                'review_on' => '2026-12-22',
                'badge_code' => 'Auckland Badge 2',
                'crew_note' => 'Farm Dashboard crew 2 · Jonas Berg Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 111.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        FarmDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Dashboard crew 3 · Ines Rossi Brightpost · Brightpost'],
            [
                'crew_name' => 'Farm Dashboard crew 3 · Ines Rossi Brightpost · Brightpost',
                'role_title' => 'Auckland Role title 3',
                'skill_name' => 'Ines Rossi Brightpost',
                'review_on' => '2026-12-23',
                'badge_code' => 'Auckland Badge 3',
                'crew_note' => 'Farm Dashboard crew 3 · Ines Rossi Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 135.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        FarmDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Dashboard crew 4 · Hugo Berg Brightpost · Brightpost'],
            [
                'crew_name' => 'Farm Dashboard crew 4 · Hugo Berg Brightpost · Brightpost',
                'role_title' => 'Auckland Role title 4',
                'skill_name' => 'Hugo Berg Brightpost',
                'review_on' => '2026-12-24',
                'badge_code' => 'Auckland Badge 4',
                'crew_note' => 'Farm Dashboard crew 4 · Hugo Berg Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 159.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        FarmDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Dashboard supply 1 · Greta Rossi Brightpost · Brightpost'],
            [
                'supplier_name' => 'Farm Dashboard supply 1 · Greta Rossi Brightpost · Brightpost',
                'sku_code' => 'Auckland Supplier SKU 1',
                'pack_qty' => 58,
                'next_delivery' => '2026-12-21',
                'preferred' => true,
                'contact_name' => 'Greta Rossi Brightpost'
            ]
        );
        FarmDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Dashboard supply 2 · Luca Berg Brightpost · Brightpost'],
            [
                'supplier_name' => 'Farm Dashboard supply 2 · Luca Berg Brightpost · Brightpost',
                'sku_code' => 'Auckland Supplier SKU 2',
                'pack_qty' => 63,
                'next_delivery' => '2026-12-22',
                'preferred' => false,
                'contact_name' => 'Luca Berg Brightpost'
            ]
        );
        FarmDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Dashboard supply 3 · Freya Rossi Brightpost · Brightpost'],
            [
                'supplier_name' => 'Farm Dashboard supply 3 · Freya Rossi Brightpost · Brightpost',
                'sku_code' => 'Auckland Supplier SKU 3',
                'pack_qty' => 68,
                'next_delivery' => '2026-12-23',
                'preferred' => true,
                'contact_name' => 'Freya Rossi Brightpost'
            ]
        );
        FarmDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Dashboard supply 4 · Mateo Berg Brightpost · Brightpost'],
            [
                'supplier_name' => 'Farm Dashboard supply 4 · Mateo Berg Brightpost · Brightpost',
                'sku_code' => 'Auckland Supplier SKU 4',
                'pack_qty' => 73,
                'next_delivery' => '2026-12-24',
                'preferred' => false,
                'contact_name' => 'Mateo Berg Brightpost'
            ]
        );
        FarmDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Dashboard diary 1 · Clara Rossi Brightpost · Brightpost'],
            [
                'entry_title' => 'Farm Dashboard diary 1 · Clara Rossi Brightpost · Brightpost',
                'happened_at' => '2026-12-21 08:15:00',
                'location_name' => 'Clara Rossi Brightpost',
                'follow_up_on' => '2026-12-21',
                'entry_body' => 'Farm Dashboard diary 1 · Clara Rossi Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 109.00 NZD. It belongs on the Diary · Brightpost book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 1'
            ]
        );
        FarmDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Dashboard diary 2 · Soren Berg Brightpost · Brightpost'],
            [
                'entry_title' => 'Farm Dashboard diary 2 · Soren Berg Brightpost · Brightpost',
                'happened_at' => '2026-12-22 09:15:00',
                'location_name' => 'Soren Berg Brightpost',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Farm Dashboard diary 2 · Soren Berg Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 133.00 NZD. It belongs on the Diary · Brightpost book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 2'
            ]
        );
        FarmDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Dashboard diary 3 · Petra Rossi Brightpost · Brightpost'],
            [
                'entry_title' => 'Farm Dashboard diary 3 · Petra Rossi Brightpost · Brightpost',
                'happened_at' => '2026-12-23 10:15:00',
                'location_name' => 'Petra Rossi Brightpost',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Farm Dashboard diary 3 · Petra Rossi Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 157.00 NZD. It belongs on the Diary · Brightpost book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 3'
            ]
        );
        FarmDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Dashboard diary 4 · Nolan Berg Brightpost · Brightpost'],
            [
                'entry_title' => 'Farm Dashboard diary 4 · Nolan Berg Brightpost · Brightpost',
                'happened_at' => '2026-12-24 11:15:00',
                'location_name' => 'Nolan Berg Brightpost',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Farm Dashboard diary 4 · Nolan Berg Brightpost · Brightpost is a agriculture row for Brightpost in Auckland, New Zealand. The amount on this row is 181.00 NZD. It belongs on the Diary · Brightpost book and is not reused by another application.',
                'attachment_ref' => 'Auckland File reference 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-dashboard-open'],
            [
                'title' => 'How Brightpost opens Farm Dashboard',
                'excerpt' => 'In Auckland, Brightpost runs Farm Dashboard as the daily book of the farm, from the first quote to the paid invoice.',
                'body' => 'Brightpost in Auckland runs Farm Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-dashboard-monday'],
            [
                'title' => 'Farm Dashboard Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Dashboard, then Money · Brightpost, then Diary · Brightpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
