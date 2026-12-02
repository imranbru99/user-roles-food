<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesFoodRecord;
use App\Models\UserRolesFoodParty;
use App\Models\UserRolesFoodCash;
use App\Models\UserRolesFoodCrew;
use App\Models\UserRolesFoodSupply;
use App\Models\UserRolesFoodDiary;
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
                'name' => 'Nimbusdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000140',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-food.test'],
            [
                'name' => 'Amina Ali Nimbusdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000001401',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-food.test'],
            [
                'name' => 'Yusuf Akter Nimbusdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000001402',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbusdesk',
            'legal_name' => 'Nimbusdesk User Roles Food',
            'tagline' => 'User Roles Food in Mumbai',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '240 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000140',
            'company_email' => 'hello@user-roles-food.test',
            'whatsapp' => '9100000140',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'NIMB-0140',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'User Roles Food record 1 · Amina Ali Nimbusdesk · Nimbusdesk'],
            [
                'ticket_no' => 'User Roles Food record 1 · Amina Ali Nimbusdesk · Nimbusdesk',
                'table_code' => 'Mumbai Table 1',
                'course_name' => 'Amina Ali Nimbusdesk',
                'bill_total' => 2700.00,
                'reference_code' => 'Mumbai Reference 1',
                'owner_name' => 'Amina Ali Nimbusdesk'
            ]
        );
        UserRolesFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'User Roles Food record 2 · Yusuf Akter Nimbusdesk · Nimbusdesk'],
            [
                'ticket_no' => 'User Roles Food record 2 · Yusuf Akter Nimbusdesk · Nimbusdesk',
                'table_code' => 'Mumbai Table 2',
                'course_name' => 'Yusuf Akter Nimbusdesk',
                'bill_total' => 2724.00,
                'reference_code' => 'Mumbai Reference 2',
                'owner_name' => 'Yusuf Akter Nimbusdesk'
            ]
        );
        UserRolesFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'User Roles Food record 3 · Noor Ali Nimbusdesk · Nimbusdesk'],
            [
                'ticket_no' => 'User Roles Food record 3 · Noor Ali Nimbusdesk · Nimbusdesk',
                'table_code' => 'Mumbai Table 3',
                'course_name' => 'Noor Ali Nimbusdesk',
                'bill_total' => 2748.00,
                'reference_code' => 'Mumbai Reference 3',
                'owner_name' => 'Noor Ali Nimbusdesk'
            ]
        );
        UserRolesFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'User Roles Food record 4 · Farid Akter Nimbusdesk · Nimbusdesk'],
            [
                'ticket_no' => 'User Roles Food record 4 · Farid Akter Nimbusdesk · Nimbusdesk',
                'table_code' => 'Mumbai Table 4',
                'course_name' => 'Farid Akter Nimbusdesk',
                'bill_total' => 2772.00,
                'reference_code' => 'Mumbai Reference 4',
                'owner_name' => 'Farid Akter Nimbusdesk'
            ]
        );
        UserRolesFoodParty::query()->updateOrCreate(
            ['guest_name' => 'User Roles Food party 1 · Hana Ali Nimbusdesk · Nimbusdesk'],
            [
                'guest_name' => 'User Roles Food party 1 · Hana Ali Nimbusdesk · Nimbusdesk',
                'favourite_dish' => 'Mumbai Favourite dish 1',
                'cover_count' => 52,
                'account_name' => 'Hana Ali Nimbusdesk',
                'window_start' => '2026-12-06 08:15:00',
                'sequence_no' => 52
            ]
        );
        UserRolesFoodParty::query()->updateOrCreate(
            ['guest_name' => 'User Roles Food party 2 · Imran Akter Nimbusdesk · Nimbusdesk'],
            [
                'guest_name' => 'User Roles Food party 2 · Imran Akter Nimbusdesk · Nimbusdesk',
                'favourite_dish' => 'Mumbai Favourite dish 2',
                'cover_count' => 57,
                'account_name' => 'Imran Akter Nimbusdesk',
                'window_start' => '2026-12-07 09:15:00',
                'sequence_no' => 57
            ]
        );
        UserRolesFoodParty::query()->updateOrCreate(
            ['guest_name' => 'User Roles Food party 3 · Sadia Ali Nimbusdesk · Nimbusdesk'],
            [
                'guest_name' => 'User Roles Food party 3 · Sadia Ali Nimbusdesk · Nimbusdesk',
                'favourite_dish' => 'Mumbai Favourite dish 3',
                'cover_count' => 62,
                'account_name' => 'Sadia Ali Nimbusdesk',
                'window_start' => '2026-12-08 10:15:00',
                'sequence_no' => 62
            ]
        );
        UserRolesFoodParty::query()->updateOrCreate(
            ['guest_name' => 'User Roles Food party 4 · Rahim Akter Nimbusdesk · Nimbusdesk'],
            [
                'guest_name' => 'User Roles Food party 4 · Rahim Akter Nimbusdesk · Nimbusdesk',
                'favourite_dish' => 'Mumbai Favourite dish 4',
                'cover_count' => 67,
                'account_name' => 'Rahim Akter Nimbusdesk',
                'window_start' => '2026-12-09 11:15:00',
                'sequence_no' => 67
            ]
        );
        UserRolesFoodCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Food cash 1 · Lamia Ali Nimbusdesk · Nimbusdesk'],
            [
                'money_title' => 'User Roles Food cash 1 · Lamia Ali Nimbusdesk · Nimbusdesk',
                'tax_amount' => 2722.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'Mumbai Reference 1',
                'chase_on' => '2026-12-06'
            ]
        );
        UserRolesFoodCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Food cash 2 · Kabir Akter Nimbusdesk · Nimbusdesk'],
            [
                'money_title' => 'User Roles Food cash 2 · Kabir Akter Nimbusdesk · Nimbusdesk',
                'tax_amount' => 2746.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'Mumbai Reference 2',
                'chase_on' => '2026-12-07'
            ]
        );
        UserRolesFoodCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Food cash 3 · Nusrat Ali Nimbusdesk · Nimbusdesk'],
            [
                'money_title' => 'User Roles Food cash 3 · Nusrat Ali Nimbusdesk · Nimbusdesk',
                'tax_amount' => 2770.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'Mumbai Reference 3',
                'chase_on' => '2026-12-08'
            ]
        );
        UserRolesFoodCash::query()->updateOrCreate(
            ['money_title' => 'User Roles Food cash 4 · Tariq Akter Nimbusdesk · Nimbusdesk'],
            [
                'money_title' => 'User Roles Food cash 4 · Tariq Akter Nimbusdesk · Nimbusdesk',
                'tax_amount' => 2794.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'Mumbai Reference 4',
                'chase_on' => '2026-12-09'
            ]
        );
        UserRolesFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Food crew 1 · Amina Ali Nimbusdesk · Nimbusdesk'],
            [
                'crew_name' => 'User Roles Food crew 1 · Amina Ali Nimbusdesk · Nimbusdesk',
                'hours_week' => 52,
                'active_crew' => true,
                'station_name' => 'Amina Ali Nimbusdesk',
                'skill_name' => 'Amina Ali Nimbusdesk',
                'language_name' => 'Amina Ali Nimbusdesk'
            ]
        );
        UserRolesFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Food crew 2 · Yusuf Akter Nimbusdesk · Nimbusdesk'],
            [
                'crew_name' => 'User Roles Food crew 2 · Yusuf Akter Nimbusdesk · Nimbusdesk',
                'hours_week' => 57,
                'active_crew' => false,
                'station_name' => 'Yusuf Akter Nimbusdesk',
                'skill_name' => 'Yusuf Akter Nimbusdesk',
                'language_name' => 'Yusuf Akter Nimbusdesk'
            ]
        );
        UserRolesFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Food crew 3 · Noor Ali Nimbusdesk · Nimbusdesk'],
            [
                'crew_name' => 'User Roles Food crew 3 · Noor Ali Nimbusdesk · Nimbusdesk',
                'hours_week' => 62,
                'active_crew' => true,
                'station_name' => 'Noor Ali Nimbusdesk',
                'skill_name' => 'Noor Ali Nimbusdesk',
                'language_name' => 'Noor Ali Nimbusdesk'
            ]
        );
        UserRolesFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'User Roles Food crew 4 · Farid Akter Nimbusdesk · Nimbusdesk'],
            [
                'crew_name' => 'User Roles Food crew 4 · Farid Akter Nimbusdesk · Nimbusdesk',
                'hours_week' => 67,
                'active_crew' => false,
                'station_name' => 'Farid Akter Nimbusdesk',
                'skill_name' => 'Farid Akter Nimbusdesk',
                'language_name' => 'Farid Akter Nimbusdesk'
            ]
        );
        UserRolesFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Food supply 1 · Hana Ali Nimbusdesk · Nimbusdesk'],
            [
                'supplier_name' => 'User Roles Food supply 1 · Hana Ali Nimbusdesk · Nimbusdesk',
                'preferred' => true,
                'contact_name' => 'Hana Ali Nimbusdesk',
                'min_order' => 52,
                'warehouse_name' => 'Hana Ali Nimbusdesk',
                'tax_number' => 'Mumbai Tax number 1'
            ]
        );
        UserRolesFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Food supply 2 · Imran Akter Nimbusdesk · Nimbusdesk'],
            [
                'supplier_name' => 'User Roles Food supply 2 · Imran Akter Nimbusdesk · Nimbusdesk',
                'preferred' => false,
                'contact_name' => 'Imran Akter Nimbusdesk',
                'min_order' => 57,
                'warehouse_name' => 'Imran Akter Nimbusdesk',
                'tax_number' => 'Mumbai Tax number 2'
            ]
        );
        UserRolesFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Food supply 3 · Sadia Ali Nimbusdesk · Nimbusdesk'],
            [
                'supplier_name' => 'User Roles Food supply 3 · Sadia Ali Nimbusdesk · Nimbusdesk',
                'preferred' => true,
                'contact_name' => 'Sadia Ali Nimbusdesk',
                'min_order' => 62,
                'warehouse_name' => 'Sadia Ali Nimbusdesk',
                'tax_number' => 'Mumbai Tax number 3'
            ]
        );
        UserRolesFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'User Roles Food supply 4 · Rahim Akter Nimbusdesk · Nimbusdesk'],
            [
                'supplier_name' => 'User Roles Food supply 4 · Rahim Akter Nimbusdesk · Nimbusdesk',
                'preferred' => false,
                'contact_name' => 'Rahim Akter Nimbusdesk',
                'min_order' => 67,
                'warehouse_name' => 'Rahim Akter Nimbusdesk',
                'tax_number' => 'Mumbai Tax number 4'
            ]
        );
        UserRolesFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'User Roles Food diary 1 · Lamia Ali Nimbusdesk · Nimbusdesk'],
            [
                'owner_name' => 'User Roles Food diary 1 · Lamia Ali Nimbusdesk · Nimbusdesk',
                'location_name' => 'Lamia Ali Nimbusdesk',
                'closed_flag' => true,
                'cost_impact' => 2755.00,
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 08:15:00'
            ]
        );
        UserRolesFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'User Roles Food diary 2 · Kabir Akter Nimbusdesk · Nimbusdesk'],
            [
                'owner_name' => 'User Roles Food diary 2 · Kabir Akter Nimbusdesk · Nimbusdesk',
                'location_name' => 'Kabir Akter Nimbusdesk',
                'closed_flag' => false,
                'cost_impact' => 2779.00,
                'happened_on' => '2026-12-07',
                'happened_at' => '2026-12-07 09:15:00'
            ]
        );
        UserRolesFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'User Roles Food diary 3 · Nusrat Ali Nimbusdesk · Nimbusdesk'],
            [
                'owner_name' => 'User Roles Food diary 3 · Nusrat Ali Nimbusdesk · Nimbusdesk',
                'location_name' => 'Nusrat Ali Nimbusdesk',
                'closed_flag' => true,
                'cost_impact' => 2803.00,
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 10:15:00'
            ]
        );
        UserRolesFoodDiary::query()->updateOrCreate(
            ['owner_name' => 'User Roles Food diary 4 · Tariq Akter Nimbusdesk · Nimbusdesk'],
            [
                'owner_name' => 'User Roles Food diary 4 · Tariq Akter Nimbusdesk · Nimbusdesk',
                'location_name' => 'Tariq Akter Nimbusdesk',
                'closed_flag' => false,
                'cost_impact' => 2827.00,
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-food-open'],
            [
                'title' => 'How Nimbusdesk opens User Roles Food',
                'excerpt' => 'User Roles Food at Nimbusdesk is how a Mumbai kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Nimbusdesk in Mumbai runs User Roles Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-food-monday'],
            [
                'title' => 'User Roles Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open User Roles Food, then Money · Nimbusdesk, then Diary · Nimbusdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
