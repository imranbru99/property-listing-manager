<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyListingManagerRecord;
use App\Models\PropertyListingManagerParty;
use App\Models\PropertyListingManagerCash;
use App\Models\PropertyListingManagerCrew;
use App\Models\PropertyListingManagerSupply;
use App\Models\PropertyListingManagerDiary;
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
                'name' => 'Northtable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2700000401',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-listing-manager.test'],
            [
                'name' => 'Amara Okeke Northtable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+27000004011',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-listing-manager.test'],
            [
                'name' => 'Chika Mwangi Northtable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+27000004012',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northtable',
            'legal_name' => 'Northtable Property Listing Manager',
            'tagline' => 'Property Listing Manager in Johannesburg',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Africa',
            'city' => 'Johannesburg',
            'currency' => 'ZAR',
            'address' => '501 Rivonia Road, Johannesburg, South Africa',
            'timezone' => 'Africa/Johannesburg',
            'locale' => 'en_ZA',
            'company_phone' => '+2700000401',
            'company_email' => 'hello@property-listing-manager.test',
            'whatsapp' => '2700000401',
            'service_area' => 'Johannesburg, South Africa',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'NORT-0401',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyListingManagerRecord::query()->updateOrCreate(
            ['property_code' => 'Property Listing Manager record 1 · Amara Okeke Northtable · Northtable'],
            [
                'property_code' => 'Property Listing Manager record 1 · Amara Okeke Northtable · Northtable',
                'address_line' => 'Johannesburg Address 1',
                'unit_count' => 43,
                'handler_name' => 'Amara Okeke Northtable',
                'external_ref' => 'Johannesburg External reference 1',
                'condition_note' => 'Property Listing Manager record 1 · Amara Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2859.00 ZAR. It belongs on the Property Listing Manager book and is not reused by another application.'
            ]
        );
        PropertyListingManagerRecord::query()->updateOrCreate(
            ['property_code' => 'Property Listing Manager record 2 · Chika Mwangi Northtable · Northtable'],
            [
                'property_code' => 'Property Listing Manager record 2 · Chika Mwangi Northtable · Northtable',
                'address_line' => 'Johannesburg Address 2',
                'unit_count' => 48,
                'handler_name' => 'Chika Mwangi Northtable',
                'external_ref' => 'Johannesburg External reference 2',
                'condition_note' => 'Property Listing Manager record 2 · Chika Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2883.00 ZAR. It belongs on the Property Listing Manager book and is not reused by another application.'
            ]
        );
        PropertyListingManagerRecord::query()->updateOrCreate(
            ['property_code' => 'Property Listing Manager record 3 · Kwame Okeke Northtable · Northtable'],
            [
                'property_code' => 'Property Listing Manager record 3 · Kwame Okeke Northtable · Northtable',
                'address_line' => 'Johannesburg Address 3',
                'unit_count' => 53,
                'handler_name' => 'Kwame Okeke Northtable',
                'external_ref' => 'Johannesburg External reference 3',
                'condition_note' => 'Property Listing Manager record 3 · Kwame Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2907.00 ZAR. It belongs on the Property Listing Manager book and is not reused by another application.'
            ]
        );
        PropertyListingManagerRecord::query()->updateOrCreate(
            ['property_code' => 'Property Listing Manager record 4 · Amina Mwangi Northtable · Northtable'],
            [
                'property_code' => 'Property Listing Manager record 4 · Amina Mwangi Northtable · Northtable',
                'address_line' => 'Johannesburg Address 4',
                'unit_count' => 58,
                'handler_name' => 'Amina Mwangi Northtable',
                'external_ref' => 'Johannesburg External reference 4',
                'condition_note' => 'Property Listing Manager record 4 · Amina Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2931.00 ZAR. It belongs on the Property Listing Manager book and is not reused by another application.'
            ]
        );
        PropertyListingManagerParty::query()->updateOrCreate(
            ['account_name' => 'Property Listing Manager party 1 · Jelani Okeke Northtable · Northtable'],
            [
                'account_name' => 'Property Listing Manager party 1 · Jelani Okeke Northtable · Northtable',
                'contact_name' => 'Jelani Okeke Northtable',
                'since_on' => '2026-12-24',
                'opened_on' => '2026-12-24',
                'tax_amount' => 2870.00,
                'renewal_on' => '2026-12-24'
            ]
        );
        PropertyListingManagerParty::query()->updateOrCreate(
            ['account_name' => 'Property Listing Manager party 2 · Zuri Mwangi Northtable · Northtable'],
            [
                'account_name' => 'Property Listing Manager party 2 · Zuri Mwangi Northtable · Northtable',
                'contact_name' => 'Zuri Mwangi Northtable',
                'since_on' => '2026-12-25',
                'opened_on' => '2026-12-25',
                'tax_amount' => 2894.00,
                'renewal_on' => '2026-12-25'
            ]
        );
        PropertyListingManagerParty::query()->updateOrCreate(
            ['account_name' => 'Property Listing Manager party 3 · Kofi Okeke Northtable · Northtable'],
            [
                'account_name' => 'Property Listing Manager party 3 · Kofi Okeke Northtable · Northtable',
                'contact_name' => 'Kofi Okeke Northtable',
                'since_on' => '2026-12-26',
                'opened_on' => '2026-12-26',
                'tax_amount' => 2918.00,
                'renewal_on' => '2026-12-26'
            ]
        );
        PropertyListingManagerParty::query()->updateOrCreate(
            ['account_name' => 'Property Listing Manager party 4 · Ayo Mwangi Northtable · Northtable'],
            [
                'account_name' => 'Property Listing Manager party 4 · Ayo Mwangi Northtable · Northtable',
                'contact_name' => 'Ayo Mwangi Northtable',
                'since_on' => '2026-12-27',
                'opened_on' => '2026-12-27',
                'tax_amount' => 2942.00,
                'renewal_on' => '2026-12-27'
            ]
        );
        PropertyListingManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Property Listing Manager cash 1 · Imani Okeke Northtable · Northtable'],
            [
                'currency_code' => 'Property Listing Manager cash 1 · Imani Okeke Northtable · Northtable',
                'late_fee' => 2881.00,
                'approved_flag' => true,
                'money_note' => 'Property Listing Manager cash 1 · Imani Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2881.00 ZAR. It belongs on the Money · Northtable book and is not reused by another application.',
                'due_on' => '2026-12-24',
                'money_state' => 'draft'
            ]
        );
        PropertyListingManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Property Listing Manager cash 2 · Thabo Mwangi Northtable · Northtable'],
            [
                'currency_code' => 'Property Listing Manager cash 2 · Thabo Mwangi Northtable · Northtable',
                'late_fee' => 2905.00,
                'approved_flag' => false,
                'money_note' => 'Property Listing Manager cash 2 · Thabo Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2905.00 ZAR. It belongs on the Money · Northtable book and is not reused by another application.',
                'due_on' => '2026-12-25',
                'money_state' => 'sent'
            ]
        );
        PropertyListingManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Property Listing Manager cash 3 · Nia Okeke Northtable · Northtable'],
            [
                'currency_code' => 'Property Listing Manager cash 3 · Nia Okeke Northtable · Northtable',
                'late_fee' => 2929.00,
                'approved_flag' => true,
                'money_note' => 'Property Listing Manager cash 3 · Nia Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2929.00 ZAR. It belongs on the Money · Northtable book and is not reused by another application.',
                'due_on' => '2026-12-26',
                'money_state' => 'partial'
            ]
        );
        PropertyListingManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Property Listing Manager cash 4 · Sefu Mwangi Northtable · Northtable'],
            [
                'currency_code' => 'Property Listing Manager cash 4 · Sefu Mwangi Northtable · Northtable',
                'late_fee' => 2953.00,
                'approved_flag' => false,
                'money_note' => 'Property Listing Manager cash 4 · Sefu Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2953.00 ZAR. It belongs on the Money · Northtable book and is not reused by another application.',
                'due_on' => '2026-12-27',
                'money_state' => 'paid'
            ]
        );
        PropertyListingManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Listing Manager crew 1 · Amara Okeke Northtable · Northtable'],
            [
                'phone_no' => 'Property Listing Manager crew 1 · Amara Okeke Northtable · Northtable',
                'hired_on' => '2026-12-24',
                'active_crew' => true,
                'skill_name' => 'Amara Okeke Northtable',
                'review_on' => '2026-12-24',
                'language_name' => 'Amara Okeke Northtable'
            ]
        );
        PropertyListingManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Listing Manager crew 2 · Chika Mwangi Northtable · Northtable'],
            [
                'phone_no' => 'Property Listing Manager crew 2 · Chika Mwangi Northtable · Northtable',
                'hired_on' => '2026-12-25',
                'active_crew' => false,
                'skill_name' => 'Chika Mwangi Northtable',
                'review_on' => '2026-12-25',
                'language_name' => 'Chika Mwangi Northtable'
            ]
        );
        PropertyListingManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Listing Manager crew 3 · Kwame Okeke Northtable · Northtable'],
            [
                'phone_no' => 'Property Listing Manager crew 3 · Kwame Okeke Northtable · Northtable',
                'hired_on' => '2026-12-26',
                'active_crew' => true,
                'skill_name' => 'Kwame Okeke Northtable',
                'review_on' => '2026-12-26',
                'language_name' => 'Kwame Okeke Northtable'
            ]
        );
        PropertyListingManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Listing Manager crew 4 · Amina Mwangi Northtable · Northtable'],
            [
                'phone_no' => 'Property Listing Manager crew 4 · Amina Mwangi Northtable · Northtable',
                'hired_on' => '2026-12-27',
                'active_crew' => false,
                'skill_name' => 'Amina Mwangi Northtable',
                'review_on' => '2026-12-27',
                'language_name' => 'Amina Mwangi Northtable'
            ]
        );
        PropertyListingManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Property Listing Manager supply 1 · Jelani Okeke Northtable · Northtable'],
            [
                'warehouse_name' => 'Property Listing Manager supply 1 · Jelani Okeke Northtable · Northtable',
                'supply_note' => 'Property Listing Manager supply 1 · Jelani Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2903.00 ZAR. It belongs on the Suppliers · Property Listing Manager book and is not reused by another application.',
                'last_cost' => 2903.00,
                'next_delivery' => '2026-12-24',
                'preferred' => true,
                'min_order' => 43
            ]
        );
        PropertyListingManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Property Listing Manager supply 2 · Zuri Mwangi Northtable · Northtable'],
            [
                'warehouse_name' => 'Property Listing Manager supply 2 · Zuri Mwangi Northtable · Northtable',
                'supply_note' => 'Property Listing Manager supply 2 · Zuri Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2927.00 ZAR. It belongs on the Suppliers · Property Listing Manager book and is not reused by another application.',
                'last_cost' => 2927.00,
                'next_delivery' => '2026-12-25',
                'preferred' => false,
                'min_order' => 48
            ]
        );
        PropertyListingManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Property Listing Manager supply 3 · Kofi Okeke Northtable · Northtable'],
            [
                'warehouse_name' => 'Property Listing Manager supply 3 · Kofi Okeke Northtable · Northtable',
                'supply_note' => 'Property Listing Manager supply 3 · Kofi Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2951.00 ZAR. It belongs on the Suppliers · Property Listing Manager book and is not reused by another application.',
                'last_cost' => 2951.00,
                'next_delivery' => '2026-12-26',
                'preferred' => true,
                'min_order' => 53
            ]
        );
        PropertyListingManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Property Listing Manager supply 4 · Ayo Mwangi Northtable · Northtable'],
            [
                'warehouse_name' => 'Property Listing Manager supply 4 · Ayo Mwangi Northtable · Northtable',
                'supply_note' => 'Property Listing Manager supply 4 · Ayo Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2975.00 ZAR. It belongs on the Suppliers · Property Listing Manager book and is not reused by another application.',
                'last_cost' => 2975.00,
                'next_delivery' => '2026-12-27',
                'preferred' => false,
                'min_order' => 58
            ]
        );
        PropertyListingManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Property Listing Manager diary 1 · Imani Okeke Northtable · Northtable'],
            [
                'location_name' => 'Property Listing Manager diary 1 · Imani Okeke Northtable · Northtable',
                'entry_body' => 'Property Listing Manager diary 1 · Imani Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2914.00 ZAR. It belongs on the Diary · Northtable book and is not reused by another application.',
                'witness_name' => 'Imani Okeke Northtable',
                'attachment_ref' => 'Johannesburg File reference 1',
                'minutes_spent' => 43,
                'cost_impact' => 2914.00
            ]
        );
        PropertyListingManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Property Listing Manager diary 2 · Thabo Mwangi Northtable · Northtable'],
            [
                'location_name' => 'Property Listing Manager diary 2 · Thabo Mwangi Northtable · Northtable',
                'entry_body' => 'Property Listing Manager diary 2 · Thabo Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2938.00 ZAR. It belongs on the Diary · Northtable book and is not reused by another application.',
                'witness_name' => 'Thabo Mwangi Northtable',
                'attachment_ref' => 'Johannesburg File reference 2',
                'minutes_spent' => 48,
                'cost_impact' => 2938.00
            ]
        );
        PropertyListingManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Property Listing Manager diary 3 · Nia Okeke Northtable · Northtable'],
            [
                'location_name' => 'Property Listing Manager diary 3 · Nia Okeke Northtable · Northtable',
                'entry_body' => 'Property Listing Manager diary 3 · Nia Okeke Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2962.00 ZAR. It belongs on the Diary · Northtable book and is not reused by another application.',
                'witness_name' => 'Nia Okeke Northtable',
                'attachment_ref' => 'Johannesburg File reference 3',
                'minutes_spent' => 53,
                'cost_impact' => 2962.00
            ]
        );
        PropertyListingManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Property Listing Manager diary 4 · Sefu Mwangi Northtable · Northtable'],
            [
                'location_name' => 'Property Listing Manager diary 4 · Sefu Mwangi Northtable · Northtable',
                'entry_body' => 'Property Listing Manager diary 4 · Sefu Mwangi Northtable · Northtable is a real estate row for Northtable in Johannesburg, South Africa. The amount on this row is 2986.00 ZAR. It belongs on the Diary · Northtable book and is not reused by another application.',
                'witness_name' => 'Sefu Mwangi Northtable',
                'attachment_ref' => 'Johannesburg File reference 4',
                'minutes_spent' => 58,
                'cost_impact' => 2986.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-listing-manager-open'],
            [
                'title' => 'How Northtable opens Property Listing Manager',
                'excerpt' => 'Property Listing Manager is the operating desk Northtable uses in Johannesburg for real estate work: customers, stock, money, and the people on the portfolio.',
                'body' => 'Northtable in Johannesburg runs Property Listing Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-listing-manager-monday'],
            [
                'title' => 'Property Listing Manager Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Listing Manager, then Money · Northtable, then Diary · Northtable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
