<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoiceSalonRecord;
use App\Models\InvoiceSalonParty;
use App\Models\InvoiceSalonCash;
use App\Models\InvoiceSalonCrew;
use App\Models\InvoiceSalonSupply;
use App\Models\InvoiceSalonDiary;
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
                'name' => 'Marrowfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000689',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-salon.test'],
            [
                'name' => 'Elena Costa Marrowfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000006891',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-salon.test'],
            [
                'name' => 'Jonas Moreau Marrowfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000006892',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowfield',
            'legal_name' => 'Marrowfield Invoice Salon',
            'tagline' => 'Invoice Salon in Sydney',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '789 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000689',
            'company_email' => 'hello@invoice-salon.test',
            'whatsapp' => '6100000689',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'MARR-0689',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoiceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Invoice Salon record 1 · Elena Costa Marrowfield · Marrowfield'],
            [
                'service_name' => 'Invoice Salon record 1 · Elena Costa Marrowfield · Marrowfield',
                'stylist_name' => 'Elena Costa Marrowfield',
                'service_price' => 3531.00,
                'due_on' => '2026-12-15',
                'money_amount' => 3531.00,
                'renewal_on' => '2026-12-15'
            ]
        );
        InvoiceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Invoice Salon record 2 · Jonas Moreau Marrowfield · Marrowfield'],
            [
                'service_name' => 'Invoice Salon record 2 · Jonas Moreau Marrowfield · Marrowfield',
                'stylist_name' => 'Jonas Moreau Marrowfield',
                'service_price' => 3555.00,
                'due_on' => '2026-12-16',
                'money_amount' => 3555.00,
                'renewal_on' => '2026-12-16'
            ]
        );
        InvoiceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Invoice Salon record 3 · Ines Costa Marrowfield · Marrowfield'],
            [
                'service_name' => 'Invoice Salon record 3 · Ines Costa Marrowfield · Marrowfield',
                'stylist_name' => 'Ines Costa Marrowfield',
                'service_price' => 3579.00,
                'due_on' => '2026-12-17',
                'money_amount' => 3579.00,
                'renewal_on' => '2026-12-17'
            ]
        );
        InvoiceSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Invoice Salon record 4 · Hugo Moreau Marrowfield · Marrowfield'],
            [
                'service_name' => 'Invoice Salon record 4 · Hugo Moreau Marrowfield · Marrowfield',
                'stylist_name' => 'Hugo Moreau Marrowfield',
                'service_price' => 3603.00,
                'due_on' => '2026-12-18',
                'money_amount' => 3603.00,
                'renewal_on' => '2026-12-18'
            ]
        );
        InvoiceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Salon party 1 · Greta Costa Marrowfield · Marrowfield'],
            [
                'account_name' => 'Invoice Salon party 1 · Greta Costa Marrowfield · Marrowfield',
                'contact_name' => 'Greta Costa Marrowfield',
                'owner_name' => 'Greta Costa Marrowfield',
                'window_end' => '2026-12-15 08:15:00',
                'external_ref' => 'Sydney External reference 1',
                'sequence_no' => 61
            ]
        );
        InvoiceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Salon party 2 · Luca Moreau Marrowfield · Marrowfield'],
            [
                'account_name' => 'Invoice Salon party 2 · Luca Moreau Marrowfield · Marrowfield',
                'contact_name' => 'Luca Moreau Marrowfield',
                'owner_name' => 'Luca Moreau Marrowfield',
                'window_end' => '2026-12-16 09:15:00',
                'external_ref' => 'Sydney External reference 2',
                'sequence_no' => 66
            ]
        );
        InvoiceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Salon party 3 · Freya Costa Marrowfield · Marrowfield'],
            [
                'account_name' => 'Invoice Salon party 3 · Freya Costa Marrowfield · Marrowfield',
                'contact_name' => 'Freya Costa Marrowfield',
                'owner_name' => 'Freya Costa Marrowfield',
                'window_end' => '2026-12-17 10:15:00',
                'external_ref' => 'Sydney External reference 3',
                'sequence_no' => 71
            ]
        );
        InvoiceSalonParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Salon party 4 · Mateo Moreau Marrowfield · Marrowfield'],
            [
                'account_name' => 'Invoice Salon party 4 · Mateo Moreau Marrowfield · Marrowfield',
                'contact_name' => 'Mateo Moreau Marrowfield',
                'owner_name' => 'Mateo Moreau Marrowfield',
                'window_end' => '2026-12-18 11:15:00',
                'external_ref' => 'Sydney External reference 4',
                'sequence_no' => 76
            ]
        );
        InvoiceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Invoice Salon cash 1 · Clara Costa Marrowfield · Marrowfield'],
            [
                'payer_name' => 'Invoice Salon cash 1 · Clara Costa Marrowfield · Marrowfield',
                'due_on' => '2026-12-15',
                'tax_amount' => 3553.00,
                'money_state' => 'draft',
                'reference_code' => 'Sydney Reference 1',
                'late_fee' => 3553.00
            ]
        );
        InvoiceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Invoice Salon cash 2 · Soren Moreau Marrowfield · Marrowfield'],
            [
                'payer_name' => 'Invoice Salon cash 2 · Soren Moreau Marrowfield · Marrowfield',
                'due_on' => '2026-12-16',
                'tax_amount' => 3577.00,
                'money_state' => 'sent',
                'reference_code' => 'Sydney Reference 2',
                'late_fee' => 3577.00
            ]
        );
        InvoiceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Invoice Salon cash 3 · Petra Costa Marrowfield · Marrowfield'],
            [
                'payer_name' => 'Invoice Salon cash 3 · Petra Costa Marrowfield · Marrowfield',
                'due_on' => '2026-12-17',
                'tax_amount' => 3601.00,
                'money_state' => 'partial',
                'reference_code' => 'Sydney Reference 3',
                'late_fee' => 3601.00
            ]
        );
        InvoiceSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Invoice Salon cash 4 · Nolan Moreau Marrowfield · Marrowfield'],
            [
                'payer_name' => 'Invoice Salon cash 4 · Nolan Moreau Marrowfield · Marrowfield',
                'due_on' => '2026-12-18',
                'tax_amount' => 3625.00,
                'money_state' => 'paid',
                'reference_code' => 'Sydney Reference 4',
                'late_fee' => 3625.00
            ]
        );
        InvoiceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Invoice Salon crew 1 · Elena Costa Marrowfield · Marrowfield'],
            [
                'role_title' => 'Invoice Salon crew 1 · Elena Costa Marrowfield · Marrowfield',
                'hourly_rate' => 3564.00,
                'hours_week' => 61,
                'overtime_ok' => true,
                'crew_note' => 'Invoice Salon crew 1 · Elena Costa Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3564.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'language_name' => 'Elena Costa Marrowfield'
            ]
        );
        InvoiceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Invoice Salon crew 2 · Jonas Moreau Marrowfield · Marrowfield'],
            [
                'role_title' => 'Invoice Salon crew 2 · Jonas Moreau Marrowfield · Marrowfield',
                'hourly_rate' => 3588.00,
                'hours_week' => 66,
                'overtime_ok' => false,
                'crew_note' => 'Invoice Salon crew 2 · Jonas Moreau Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3588.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'language_name' => 'Jonas Moreau Marrowfield'
            ]
        );
        InvoiceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Invoice Salon crew 3 · Ines Costa Marrowfield · Marrowfield'],
            [
                'role_title' => 'Invoice Salon crew 3 · Ines Costa Marrowfield · Marrowfield',
                'hourly_rate' => 3612.00,
                'hours_week' => 71,
                'overtime_ok' => true,
                'crew_note' => 'Invoice Salon crew 3 · Ines Costa Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3612.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'language_name' => 'Ines Costa Marrowfield'
            ]
        );
        InvoiceSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Invoice Salon crew 4 · Hugo Moreau Marrowfield · Marrowfield'],
            [
                'role_title' => 'Invoice Salon crew 4 · Hugo Moreau Marrowfield · Marrowfield',
                'hourly_rate' => 3636.00,
                'hours_week' => 76,
                'overtime_ok' => false,
                'crew_note' => 'Invoice Salon crew 4 · Hugo Moreau Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3636.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'language_name' => 'Hugo Moreau Marrowfield'
            ]
        );
        InvoiceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Invoice Salon supply 1 · Greta Costa Marrowfield · Marrowfield'],
            [
                'item_name' => 'Invoice Salon supply 1 · Greta Costa Marrowfield · Marrowfield',
                'pack_qty' => 61,
                'warehouse_name' => 'Greta Costa Marrowfield',
                'supply_note' => 'Invoice Salon supply 1 · Greta Costa Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3575.00 AUD. It belongs on the Suppliers · Invoice Salon book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 1',
                'currency_code' => 'Sydney Currency 1'
            ]
        );
        InvoiceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Invoice Salon supply 2 · Luca Moreau Marrowfield · Marrowfield'],
            [
                'item_name' => 'Invoice Salon supply 2 · Luca Moreau Marrowfield · Marrowfield',
                'pack_qty' => 66,
                'warehouse_name' => 'Luca Moreau Marrowfield',
                'supply_note' => 'Invoice Salon supply 2 · Luca Moreau Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3599.00 AUD. It belongs on the Suppliers · Invoice Salon book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 2',
                'currency_code' => 'Sydney Currency 2'
            ]
        );
        InvoiceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Invoice Salon supply 3 · Freya Costa Marrowfield · Marrowfield'],
            [
                'item_name' => 'Invoice Salon supply 3 · Freya Costa Marrowfield · Marrowfield',
                'pack_qty' => 71,
                'warehouse_name' => 'Freya Costa Marrowfield',
                'supply_note' => 'Invoice Salon supply 3 · Freya Costa Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3623.00 AUD. It belongs on the Suppliers · Invoice Salon book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 3',
                'currency_code' => 'Sydney Currency 3'
            ]
        );
        InvoiceSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Invoice Salon supply 4 · Mateo Moreau Marrowfield · Marrowfield'],
            [
                'item_name' => 'Invoice Salon supply 4 · Mateo Moreau Marrowfield · Marrowfield',
                'pack_qty' => 76,
                'warehouse_name' => 'Mateo Moreau Marrowfield',
                'supply_note' => 'Invoice Salon supply 4 · Mateo Moreau Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3647.00 AUD. It belongs on the Suppliers · Invoice Salon book and is not reused by another application.',
                'tax_number' => 'Sydney Tax number 4',
                'currency_code' => 'Sydney Currency 4'
            ]
        );
        InvoiceSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Invoice Salon diary 1 · Clara Costa Marrowfield · Marrowfield'],
            [
                'location_name' => 'Invoice Salon diary 1 · Clara Costa Marrowfield · Marrowfield',
                'closed_flag' => true,
                'entry_body' => 'Invoice Salon diary 1 · Clara Costa Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3586.00 AUD. It belongs on the Diary · Marrowfield book and is not reused by another application.',
                'witness_name' => 'Clara Costa Marrowfield',
                'public_flag' => true,
                'happened_on' => '2026-12-15'
            ]
        );
        InvoiceSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Invoice Salon diary 2 · Soren Moreau Marrowfield · Marrowfield'],
            [
                'location_name' => 'Invoice Salon diary 2 · Soren Moreau Marrowfield · Marrowfield',
                'closed_flag' => false,
                'entry_body' => 'Invoice Salon diary 2 · Soren Moreau Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3610.00 AUD. It belongs on the Diary · Marrowfield book and is not reused by another application.',
                'witness_name' => 'Soren Moreau Marrowfield',
                'public_flag' => false,
                'happened_on' => '2026-12-16'
            ]
        );
        InvoiceSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Invoice Salon diary 3 · Petra Costa Marrowfield · Marrowfield'],
            [
                'location_name' => 'Invoice Salon diary 3 · Petra Costa Marrowfield · Marrowfield',
                'closed_flag' => true,
                'entry_body' => 'Invoice Salon diary 3 · Petra Costa Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3634.00 AUD. It belongs on the Diary · Marrowfield book and is not reused by another application.',
                'witness_name' => 'Petra Costa Marrowfield',
                'public_flag' => true,
                'happened_on' => '2026-12-17'
            ]
        );
        InvoiceSalonDiary::query()->updateOrCreate(
            ['location_name' => 'Invoice Salon diary 4 · Nolan Moreau Marrowfield · Marrowfield'],
            [
                'location_name' => 'Invoice Salon diary 4 · Nolan Moreau Marrowfield · Marrowfield',
                'closed_flag' => false,
                'entry_body' => 'Invoice Salon diary 4 · Nolan Moreau Marrowfield · Marrowfield is a salon and wellness row for Marrowfield in Sydney, Australia. The amount on this row is 3658.00 AUD. It belongs on the Diary · Marrowfield book and is not reused by another application.',
                'witness_name' => 'Nolan Moreau Marrowfield',
                'public_flag' => false,
                'happened_on' => '2026-12-18'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-salon-open'],
            [
                'title' => 'How Marrowfield opens Invoice Salon',
                'excerpt' => 'Invoice Salon is the operating desk Marrowfield uses in Sydney for salon and wellness work: customers, stock, money, and the people on the salon.',
                'body' => 'Marrowfield in Sydney runs Invoice Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-salon-monday'],
            [
                'title' => 'Invoice Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Invoice Salon, then Money · Marrowfield, then Diary · Marrowfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
