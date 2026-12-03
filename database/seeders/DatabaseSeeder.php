<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QuoteGeneratorManufacturingRecord;
use App\Models\QuoteGeneratorManufacturingParty;
use App\Models\QuoteGeneratorManufacturingCash;
use App\Models\QuoteGeneratorManufacturingCrew;
use App\Models\QuoteGeneratorManufacturingSupply;
use App\Models\QuoteGeneratorManufacturingDiary;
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
                'name' => 'Keelhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000187',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quote-generator-manufacturing.test'],
            [
                'name' => 'Amina Sultana Keelhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000001871',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quote-generator-manufacturing.test'],
            [
                'name' => 'Yusuf Hossain Keelhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000001872',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keelhouse',
            'legal_name' => 'Keelhouse Quote Generator Manufacturing',
            'tagline' => 'Quote Generator Manufacturing in Karachi',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '287 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000187',
            'company_email' => 'hello@quote-generator-manufacturing.test',
            'whatsapp' => '9200000187',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'KEEL-0187',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QuoteGeneratorManufacturingRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Generator Manufacturing record 1 · Amina Sultana Keelhouse · Keelhouse'],
            [
                'quote_no' => 'Quote Generator Manufacturing record 1 · Amina Sultana Keelhouse · Keelhouse',
                'prospect_name' => 'Amina Sultana Keelhouse',
                'valid_until' => '2026-12-26',
                'qty_good' => 9,
                'qty_scrap' => 9,
                'due_on' => '2026-12-26'
            ]
        );
        QuoteGeneratorManufacturingRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Generator Manufacturing record 2 · Yusuf Hossain Keelhouse · Keelhouse'],
            [
                'quote_no' => 'Quote Generator Manufacturing record 2 · Yusuf Hossain Keelhouse · Keelhouse',
                'prospect_name' => 'Yusuf Hossain Keelhouse',
                'valid_until' => '2026-12-27',
                'qty_good' => 14,
                'qty_scrap' => 14,
                'due_on' => '2026-12-27'
            ]
        );
        QuoteGeneratorManufacturingRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Generator Manufacturing record 3 · Noor Sultana Keelhouse · Keelhouse'],
            [
                'quote_no' => 'Quote Generator Manufacturing record 3 · Noor Sultana Keelhouse · Keelhouse',
                'prospect_name' => 'Noor Sultana Keelhouse',
                'valid_until' => '2026-12-01',
                'qty_good' => 19,
                'qty_scrap' => 19,
                'due_on' => '2026-12-01'
            ]
        );
        QuoteGeneratorManufacturingRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Generator Manufacturing record 4 · Farid Hossain Keelhouse · Keelhouse'],
            [
                'quote_no' => 'Quote Generator Manufacturing record 4 · Farid Hossain Keelhouse · Keelhouse',
                'prospect_name' => 'Farid Hossain Keelhouse',
                'valid_until' => '2026-12-02',
                'qty_good' => 24,
                'qty_scrap' => 24,
                'due_on' => '2026-12-02'
            ]
        );
        QuoteGeneratorManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Quote Generator Manufacturing party 1 · Hana Sultana Keelhouse · Keelhouse'],
            [
                'account_name' => 'Quote Generator Manufacturing party 1 · Hana Sultana Keelhouse · Keelhouse',
                'contact_name' => 'Hana Sultana Keelhouse',
                'city_name' => 'Hana Sultana Keelhouse',
                'reference_code' => 'Karachi Reference 1',
                'money_amount' => 3604.00,
                'balance_due' => 3604.00
            ]
        );
        QuoteGeneratorManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Quote Generator Manufacturing party 2 · Imran Hossain Keelhouse · Keelhouse'],
            [
                'account_name' => 'Quote Generator Manufacturing party 2 · Imran Hossain Keelhouse · Keelhouse',
                'contact_name' => 'Imran Hossain Keelhouse',
                'city_name' => 'Imran Hossain Keelhouse',
                'reference_code' => 'Karachi Reference 2',
                'money_amount' => 3628.00,
                'balance_due' => 3628.00
            ]
        );
        QuoteGeneratorManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Quote Generator Manufacturing party 3 · Sadia Sultana Keelhouse · Keelhouse'],
            [
                'account_name' => 'Quote Generator Manufacturing party 3 · Sadia Sultana Keelhouse · Keelhouse',
                'contact_name' => 'Sadia Sultana Keelhouse',
                'city_name' => 'Sadia Sultana Keelhouse',
                'reference_code' => 'Karachi Reference 3',
                'money_amount' => 3652.00,
                'balance_due' => 3652.00
            ]
        );
        QuoteGeneratorManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Quote Generator Manufacturing party 4 · Rahim Hossain Keelhouse · Keelhouse'],
            [
                'account_name' => 'Quote Generator Manufacturing party 4 · Rahim Hossain Keelhouse · Keelhouse',
                'contact_name' => 'Rahim Hossain Keelhouse',
                'city_name' => 'Rahim Hossain Keelhouse',
                'reference_code' => 'Karachi Reference 4',
                'money_amount' => 3676.00,
                'balance_due' => 3676.00
            ]
        );
        QuoteGeneratorManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Generator Manufacturing cash 1 · Lamia Sultana Keelhouse · Keelhouse'],
            [
                'payer_name' => 'Quote Generator Manufacturing cash 1 · Lamia Sultana Keelhouse · Keelhouse',
                'issued_on' => '2026-12-26',
                'tax_amount' => 3615.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'Karachi Reference 1'
            ]
        );
        QuoteGeneratorManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Generator Manufacturing cash 2 · Kabir Hossain Keelhouse · Keelhouse'],
            [
                'payer_name' => 'Quote Generator Manufacturing cash 2 · Kabir Hossain Keelhouse · Keelhouse',
                'issued_on' => '2026-12-27',
                'tax_amount' => 3639.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'Karachi Reference 2'
            ]
        );
        QuoteGeneratorManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Generator Manufacturing cash 3 · Nusrat Sultana Keelhouse · Keelhouse'],
            [
                'payer_name' => 'Quote Generator Manufacturing cash 3 · Nusrat Sultana Keelhouse · Keelhouse',
                'issued_on' => '2026-12-01',
                'tax_amount' => 3663.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'Karachi Reference 3'
            ]
        );
        QuoteGeneratorManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Quote Generator Manufacturing cash 4 · Tariq Hossain Keelhouse · Keelhouse'],
            [
                'payer_name' => 'Quote Generator Manufacturing cash 4 · Tariq Hossain Keelhouse · Keelhouse',
                'issued_on' => '2026-12-02',
                'tax_amount' => 3687.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'Karachi Reference 4'
            ]
        );
        QuoteGeneratorManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Generator Manufacturing crew 1 · Amina Sultana Keelhouse · Keelhouse'],
            [
                'role_title' => 'Quote Generator Manufacturing crew 1 · Amina Sultana Keelhouse · Keelhouse',
                'shift_name' => 'open',
                'hours_week' => 9,
                'station_name' => 'Amina Sultana Keelhouse',
                'crew_note' => 'Quote Generator Manufacturing crew 1 · Amina Sultana Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3626.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Amina Sultana Keelhouse'
            ]
        );
        QuoteGeneratorManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Generator Manufacturing crew 2 · Yusuf Hossain Keelhouse · Keelhouse'],
            [
                'role_title' => 'Quote Generator Manufacturing crew 2 · Yusuf Hossain Keelhouse · Keelhouse',
                'shift_name' => 'mid',
                'hours_week' => 14,
                'station_name' => 'Yusuf Hossain Keelhouse',
                'crew_note' => 'Quote Generator Manufacturing crew 2 · Yusuf Hossain Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3650.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Yusuf Hossain Keelhouse'
            ]
        );
        QuoteGeneratorManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Generator Manufacturing crew 3 · Noor Sultana Keelhouse · Keelhouse'],
            [
                'role_title' => 'Quote Generator Manufacturing crew 3 · Noor Sultana Keelhouse · Keelhouse',
                'shift_name' => 'close',
                'hours_week' => 19,
                'station_name' => 'Noor Sultana Keelhouse',
                'crew_note' => 'Quote Generator Manufacturing crew 3 · Noor Sultana Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3674.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Noor Sultana Keelhouse'
            ]
        );
        QuoteGeneratorManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Generator Manufacturing crew 4 · Farid Hossain Keelhouse · Keelhouse'],
            [
                'role_title' => 'Quote Generator Manufacturing crew 4 · Farid Hossain Keelhouse · Keelhouse',
                'shift_name' => 'night',
                'hours_week' => 24,
                'station_name' => 'Farid Hossain Keelhouse',
                'crew_note' => 'Quote Generator Manufacturing crew 4 · Farid Hossain Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3698.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.',
                'language_name' => 'Farid Hossain Keelhouse'
            ]
        );
        QuoteGeneratorManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Generator Manufacturing supply 1 · Hana Sultana Keelhouse · Keelhouse'],
            [
                'item_name' => 'Quote Generator Manufacturing supply 1 · Hana Sultana Keelhouse · Keelhouse',
                'sku_code' => 'Karachi Supplier SKU 1',
                'min_order' => 9,
                'contract_until' => '2026-12-26',
                'quality_ok' => true,
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        QuoteGeneratorManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Generator Manufacturing supply 2 · Imran Hossain Keelhouse · Keelhouse'],
            [
                'item_name' => 'Quote Generator Manufacturing supply 2 · Imran Hossain Keelhouse · Keelhouse',
                'sku_code' => 'Karachi Supplier SKU 2',
                'min_order' => 14,
                'contract_until' => '2026-12-27',
                'quality_ok' => false,
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        QuoteGeneratorManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Generator Manufacturing supply 3 · Sadia Sultana Keelhouse · Keelhouse'],
            [
                'item_name' => 'Quote Generator Manufacturing supply 3 · Sadia Sultana Keelhouse · Keelhouse',
                'sku_code' => 'Karachi Supplier SKU 3',
                'min_order' => 19,
                'contract_until' => '2026-12-01',
                'quality_ok' => true,
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        QuoteGeneratorManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Generator Manufacturing supply 4 · Rahim Hossain Keelhouse · Keelhouse'],
            [
                'item_name' => 'Quote Generator Manufacturing supply 4 · Rahim Hossain Keelhouse · Keelhouse',
                'sku_code' => 'Karachi Supplier SKU 4',
                'min_order' => 24,
                'contract_until' => '2026-12-02',
                'quality_ok' => false,
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        QuoteGeneratorManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Generator Manufacturing diary 1 · Lamia Sultana Keelhouse · Keelhouse'],
            [
                'owner_name' => 'Quote Generator Manufacturing diary 1 · Lamia Sultana Keelhouse · Keelhouse',
                'location_name' => 'Lamia Sultana Keelhouse',
                'entry_body' => 'Quote Generator Manufacturing diary 1 · Lamia Sultana Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3648.00 PKR. It belongs on the Diary · Keelhouse book and is not reused by another application.',
                'minutes_spent' => 9,
                'cost_impact' => 3648.00,
                'happened_on' => '2026-12-26'
            ]
        );
        QuoteGeneratorManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Generator Manufacturing diary 2 · Kabir Hossain Keelhouse · Keelhouse'],
            [
                'owner_name' => 'Quote Generator Manufacturing diary 2 · Kabir Hossain Keelhouse · Keelhouse',
                'location_name' => 'Kabir Hossain Keelhouse',
                'entry_body' => 'Quote Generator Manufacturing diary 2 · Kabir Hossain Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3672.00 PKR. It belongs on the Diary · Keelhouse book and is not reused by another application.',
                'minutes_spent' => 14,
                'cost_impact' => 3672.00,
                'happened_on' => '2026-12-27'
            ]
        );
        QuoteGeneratorManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Generator Manufacturing diary 3 · Nusrat Sultana Keelhouse · Keelhouse'],
            [
                'owner_name' => 'Quote Generator Manufacturing diary 3 · Nusrat Sultana Keelhouse · Keelhouse',
                'location_name' => 'Nusrat Sultana Keelhouse',
                'entry_body' => 'Quote Generator Manufacturing diary 3 · Nusrat Sultana Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3696.00 PKR. It belongs on the Diary · Keelhouse book and is not reused by another application.',
                'minutes_spent' => 19,
                'cost_impact' => 3696.00,
                'happened_on' => '2026-12-01'
            ]
        );
        QuoteGeneratorManufacturingDiary::query()->updateOrCreate(
            ['owner_name' => 'Quote Generator Manufacturing diary 4 · Tariq Hossain Keelhouse · Keelhouse'],
            [
                'owner_name' => 'Quote Generator Manufacturing diary 4 · Tariq Hossain Keelhouse · Keelhouse',
                'location_name' => 'Tariq Hossain Keelhouse',
                'entry_body' => 'Quote Generator Manufacturing diary 4 · Tariq Hossain Keelhouse · Keelhouse is a manufacturing row for Keelhouse in Karachi, Pakistan. The amount on this row is 3720.00 PKR. It belongs on the Diary · Keelhouse book and is not reused by another application.',
                'minutes_spent' => 24,
                'cost_impact' => 3720.00,
                'happened_on' => '2026-12-02'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quote-generator-manufacturing-open'],
            [
                'title' => 'How Keelhouse opens Quote Generator Manufacturing',
                'excerpt' => 'Keelhouse keeps Quote Generator Manufacturing on one screen so a manufacturing team in Karachi can see jobs, stock, and cash together.',
                'body' => 'Keelhouse in Karachi runs Quote Generator Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quote-generator-manufacturing-monday'],
            [
                'title' => 'Quote Generator Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Quote Generator Manufacturing, then Money · Keelhouse, then Diary · Keelhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
