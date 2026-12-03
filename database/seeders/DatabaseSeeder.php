<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QuoteSalonRecord;
use App\Models\QuoteSalonParty;
use App\Models\QuoteSalonCash;
use App\Models\QuoteSalonCrew;
use App\Models\QuoteSalonSupply;
use App\Models\QuoteSalonDiary;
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
                'name' => 'Summitloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000710',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quote-salon.test'],
            [
                'name' => 'Elena Horvat Summitloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000007101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quote-salon.test'],
            [
                'name' => 'Jonas Silva Summitloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000007102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitloft',
            'legal_name' => 'Summitloft Quote Salon',
            'tagline' => 'Quote Salon in Amsterdam',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '810 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000710',
            'company_email' => 'hello@quote-salon.test',
            'whatsapp' => '3100000710',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'SUMM-0710',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QuoteSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Quote Salon record 1 · Elena Horvat Summitloft · Summitloft'],
            [
                'service_name' => 'Quote Salon record 1 · Elena Horvat Summitloft · Summitloft',
                'stylist_name' => 'Elena Horvat Summitloft',
                'service_price' => 3930.00,
                'product_used' => true,
                'margin_pct' => 82,
                'handler_name' => 'Elena Horvat Summitloft'
            ]
        );
        QuoteSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Quote Salon record 2 · Jonas Silva Summitloft · Summitloft'],
            [
                'service_name' => 'Quote Salon record 2 · Jonas Silva Summitloft · Summitloft',
                'stylist_name' => 'Jonas Silva Summitloft',
                'service_price' => 3954.00,
                'product_used' => false,
                'margin_pct' => 87,
                'handler_name' => 'Jonas Silva Summitloft'
            ]
        );
        QuoteSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Quote Salon record 3 · Ines Horvat Summitloft · Summitloft'],
            [
                'service_name' => 'Quote Salon record 3 · Ines Horvat Summitloft · Summitloft',
                'stylist_name' => 'Ines Horvat Summitloft',
                'service_price' => 3978.00,
                'product_used' => true,
                'margin_pct' => 2,
                'handler_name' => 'Ines Horvat Summitloft'
            ]
        );
        QuoteSalonRecord::query()->updateOrCreate(
            ['service_name' => 'Quote Salon record 4 · Hugo Silva Summitloft · Summitloft'],
            [
                'service_name' => 'Quote Salon record 4 · Hugo Silva Summitloft · Summitloft',
                'stylist_name' => 'Hugo Silva Summitloft',
                'service_price' => 4002.00,
                'product_used' => false,
                'margin_pct' => 7,
                'handler_name' => 'Hugo Silva Summitloft'
            ]
        );
        QuoteSalonParty::query()->updateOrCreate(
            ['account_name' => 'Quote Salon party 1 · Greta Horvat Summitloft · Summitloft'],
            [
                'account_name' => 'Quote Salon party 1 · Greta Horvat Summitloft · Summitloft',
                'contact_name' => 'Greta Horvat Summitloft',
                'opened_on' => '2026-12-09',
                'channel_name' => 'Greta Horvat Summitloft',
                'tax_amount' => 3941.00,
                'sequence_no' => 82
            ]
        );
        QuoteSalonParty::query()->updateOrCreate(
            ['account_name' => 'Quote Salon party 2 · Luca Silva Summitloft · Summitloft'],
            [
                'account_name' => 'Quote Salon party 2 · Luca Silva Summitloft · Summitloft',
                'contact_name' => 'Luca Silva Summitloft',
                'opened_on' => '2026-12-10',
                'channel_name' => 'Luca Silva Summitloft',
                'tax_amount' => 3965.00,
                'sequence_no' => 87
            ]
        );
        QuoteSalonParty::query()->updateOrCreate(
            ['account_name' => 'Quote Salon party 3 · Freya Horvat Summitloft · Summitloft'],
            [
                'account_name' => 'Quote Salon party 3 · Freya Horvat Summitloft · Summitloft',
                'contact_name' => 'Freya Horvat Summitloft',
                'opened_on' => '2026-12-11',
                'channel_name' => 'Freya Horvat Summitloft',
                'tax_amount' => 3989.00,
                'sequence_no' => 2
            ]
        );
        QuoteSalonParty::query()->updateOrCreate(
            ['account_name' => 'Quote Salon party 4 · Mateo Silva Summitloft · Summitloft'],
            [
                'account_name' => 'Quote Salon party 4 · Mateo Silva Summitloft · Summitloft',
                'contact_name' => 'Mateo Silva Summitloft',
                'opened_on' => '2026-12-12',
                'channel_name' => 'Mateo Silva Summitloft',
                'tax_amount' => 4013.00,
                'sequence_no' => 7
            ]
        );
        QuoteSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Salon cash 1 · Clara Horvat Summitloft · Summitloft'],
            [
                'payer_name' => 'Quote Salon cash 1 · Clara Horvat Summitloft · Summitloft',
                'net_amount' => 3952.00,
                'tax_amount' => 3952.00,
                'reference_code' => 'Amsterdam Reference 1',
                'currency_code' => 'Amsterdam Currency 1',
                'late_fee' => 3952.00
            ]
        );
        QuoteSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Salon cash 2 · Soren Silva Summitloft · Summitloft'],
            [
                'payer_name' => 'Quote Salon cash 2 · Soren Silva Summitloft · Summitloft',
                'net_amount' => 3976.00,
                'tax_amount' => 3976.00,
                'reference_code' => 'Amsterdam Reference 2',
                'currency_code' => 'Amsterdam Currency 2',
                'late_fee' => 3976.00
            ]
        );
        QuoteSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Salon cash 3 · Petra Horvat Summitloft · Summitloft'],
            [
                'payer_name' => 'Quote Salon cash 3 · Petra Horvat Summitloft · Summitloft',
                'net_amount' => 4000.00,
                'tax_amount' => 4000.00,
                'reference_code' => 'Amsterdam Reference 3',
                'currency_code' => 'Amsterdam Currency 3',
                'late_fee' => 4000.00
            ]
        );
        QuoteSalonCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Salon cash 4 · Nolan Silva Summitloft · Summitloft'],
            [
                'payer_name' => 'Quote Salon cash 4 · Nolan Silva Summitloft · Summitloft',
                'net_amount' => 4024.00,
                'tax_amount' => 4024.00,
                'reference_code' => 'Amsterdam Reference 4',
                'currency_code' => 'Amsterdam Currency 4',
                'late_fee' => 4024.00
            ]
        );
        QuoteSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Salon crew 1 · Elena Horvat Summitloft · Summitloft'],
            [
                'role_title' => 'Quote Salon crew 1 · Elena Horvat Summitloft · Summitloft',
                'phone_no' => 'Amsterdam Phone 1',
                'active_crew' => true,
                'skill_name' => 'Elena Horvat Summitloft',
                'review_on' => '2026-12-09',
                'overtime_ok' => true
            ]
        );
        QuoteSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Salon crew 2 · Jonas Silva Summitloft · Summitloft'],
            [
                'role_title' => 'Quote Salon crew 2 · Jonas Silva Summitloft · Summitloft',
                'phone_no' => 'Amsterdam Phone 2',
                'active_crew' => false,
                'skill_name' => 'Jonas Silva Summitloft',
                'review_on' => '2026-12-10',
                'overtime_ok' => false
            ]
        );
        QuoteSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Salon crew 3 · Ines Horvat Summitloft · Summitloft'],
            [
                'role_title' => 'Quote Salon crew 3 · Ines Horvat Summitloft · Summitloft',
                'phone_no' => 'Amsterdam Phone 3',
                'active_crew' => true,
                'skill_name' => 'Ines Horvat Summitloft',
                'review_on' => '2026-12-11',
                'overtime_ok' => true
            ]
        );
        QuoteSalonCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Salon crew 4 · Hugo Silva Summitloft · Summitloft'],
            [
                'role_title' => 'Quote Salon crew 4 · Hugo Silva Summitloft · Summitloft',
                'phone_no' => 'Amsterdam Phone 4',
                'active_crew' => false,
                'skill_name' => 'Hugo Silva Summitloft',
                'review_on' => '2026-12-12',
                'overtime_ok' => false
            ]
        );
        QuoteSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Salon supply 1 · Greta Horvat Summitloft · Summitloft'],
            [
                'item_name' => 'Quote Salon supply 1 · Greta Horvat Summitloft · Summitloft',
                'lead_days' => 82,
                'next_delivery' => '2026-12-09',
                'preferred' => true,
                'supply_note' => 'Quote Salon supply 1 · Greta Horvat Summitloft · Summitloft is a salon and wellness row for Summitloft in Amsterdam, Netherlands. The amount on this row is 3974.00 EUR. It belongs on the Suppliers · Quote Salon book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 1'
            ]
        );
        QuoteSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Salon supply 2 · Luca Silva Summitloft · Summitloft'],
            [
                'item_name' => 'Quote Salon supply 2 · Luca Silva Summitloft · Summitloft',
                'lead_days' => 87,
                'next_delivery' => '2026-12-10',
                'preferred' => false,
                'supply_note' => 'Quote Salon supply 2 · Luca Silva Summitloft · Summitloft is a salon and wellness row for Summitloft in Amsterdam, Netherlands. The amount on this row is 3998.00 EUR. It belongs on the Suppliers · Quote Salon book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 2'
            ]
        );
        QuoteSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Salon supply 3 · Freya Horvat Summitloft · Summitloft'],
            [
                'item_name' => 'Quote Salon supply 3 · Freya Horvat Summitloft · Summitloft',
                'lead_days' => 2,
                'next_delivery' => '2026-12-11',
                'preferred' => true,
                'supply_note' => 'Quote Salon supply 3 · Freya Horvat Summitloft · Summitloft is a salon and wellness row for Summitloft in Amsterdam, Netherlands. The amount on this row is 4022.00 EUR. It belongs on the Suppliers · Quote Salon book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 3'
            ]
        );
        QuoteSalonSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Salon supply 4 · Mateo Silva Summitloft · Summitloft'],
            [
                'item_name' => 'Quote Salon supply 4 · Mateo Silva Summitloft · Summitloft',
                'lead_days' => 7,
                'next_delivery' => '2026-12-12',
                'preferred' => false,
                'supply_note' => 'Quote Salon supply 4 · Mateo Silva Summitloft · Summitloft is a salon and wellness row for Summitloft in Amsterdam, Netherlands. The amount on this row is 4046.00 EUR. It belongs on the Suppliers · Quote Salon book and is not reused by another application.',
                'currency_code' => 'Amsterdam Currency 4'
            ]
        );
        QuoteSalonDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Quote Salon diary 1 · Clara Horvat Summitloft · Summitloft'],
            [
                'attachment_ref' => 'Quote Salon diary 1 · Clara Horvat Summitloft · Summitloft',
                'minutes_spent' => 82,
                'next_step' => 'Amsterdam Next step 1',
                'happened_on' => '2026-12-09',
                'follow_up_on' => '2026-12-09',
                'severity' => 'info'
            ]
        );
        QuoteSalonDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Quote Salon diary 2 · Soren Silva Summitloft · Summitloft'],
            [
                'attachment_ref' => 'Quote Salon diary 2 · Soren Silva Summitloft · Summitloft',
                'minutes_spent' => 87,
                'next_step' => 'Amsterdam Next step 2',
                'happened_on' => '2026-12-10',
                'follow_up_on' => '2026-12-10',
                'severity' => 'watch'
            ]
        );
        QuoteSalonDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Quote Salon diary 3 · Petra Horvat Summitloft · Summitloft'],
            [
                'attachment_ref' => 'Quote Salon diary 3 · Petra Horvat Summitloft · Summitloft',
                'minutes_spent' => 2,
                'next_step' => 'Amsterdam Next step 3',
                'happened_on' => '2026-12-11',
                'follow_up_on' => '2026-12-11',
                'severity' => 'act'
            ]
        );
        QuoteSalonDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Quote Salon diary 4 · Nolan Silva Summitloft · Summitloft'],
            [
                'attachment_ref' => 'Quote Salon diary 4 · Nolan Silva Summitloft · Summitloft',
                'minutes_spent' => 7,
                'next_step' => 'Amsterdam Next step 4',
                'happened_on' => '2026-12-12',
                'follow_up_on' => '2026-12-12',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quote-salon-open'],
            [
                'title' => 'How Summitloft opens Quote Salon',
                'excerpt' => 'Amsterdam is where Summitloft put Quote Salon. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Summitloft in Amsterdam runs Quote Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quote-salon-monday'],
            [
                'title' => 'Quote Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Quote Salon, then Money · Summitloft, then Diary · Summitloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
