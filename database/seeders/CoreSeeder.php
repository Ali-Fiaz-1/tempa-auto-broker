<?php

namespace Database\Seeders;

use App\Models\Dealer;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Admin ----------------------------------------------------
        User::updateOrCreate(
            ['email' => 'admin@tampaautobroker.com'],
            [
                'name' => 'Martin',
                'role' => 'admin',
                'phone' => '(813) 408-0994',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // ---- Dealers ------------------------------------------------------
        $dealers = [
            ['Bayshore Motor Group', 'Dario Klein', 'dario@bayshoremotors.test', 'Tampa', 'approved'],
            ['Gulfview Auto Sales', 'Renee Okafor', 'renee@gulfviewauto.test', 'St. Petersburg', 'approved'],
            ['Suncoast Certified Cars', 'Marcus Bell', 'marcus@suncoastcars.test', 'Clearwater', 'approved'],
            ['Riverwalk Imports', 'Ivy Nakamura', 'ivy@riverwalkimports.test', 'Sarasota', 'approved'],
            ['Interbay Auto Outlet', 'Cole Vasquez', 'cole@interbayauto.test', 'Brandon', 'pending'],
        ];

        foreach ($dealers as [$business, $contact, $email, $city, $status]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $contact,
                    'role' => 'dealer',
                    'phone' => '(813) '.random_int(200, 899).'-'.random_int(1000, 9999),
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            Dealer::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $business,
                    'contact_name' => $contact,
                    'phone' => $user->phone,
                    'public_email' => $email,
                    'city' => $city,
                    'state' => 'Florida',
                    'license_no' => 'FL-'.random_int(100000, 999999),
                    'status' => $status,
                    'approved_at' => $status === 'approved' ? now() : null,
                    'bio' => "{$business} is a {$city}-area retailer partnering with Tampa Auto Broker for sourcing and financing.",
                ]
            );
        }

        // ---- Testimonials ----------------------------------------------
        $quotes = [
            ['Rahul Mehta', 'Business Consultant', 'Tampa', 'Told them the truck I wanted and my budget. Two days later I had three real options and a payment I could live with. No lot, no pressure.'],
            ['Priya Sharma', 'Marketing Manager', 'St. Petersburg', 'My credit was rough. Martin laid out a restoration plan, then got me approved on a lease a month later. Straight with me the whole way.'],
            ['Arjun Patel', 'Software Engineer', 'Brandon', 'They negotiated a deal I had already started at a dealership and knocked almost two grand off. Worth it just for that.'],
            ['Jenny Wilson', 'Operations Lead', 'Clearwater', 'Traded in my old sedan and they valued it fairly instead of lowballing me. The whole thing was handled over text and email.'],
            ['Andre Cole', 'Contractor', 'Sarasota', 'Needed a work truck fast. Submitted the form at night, had a call back before lunch the next day. Picked it up that week.'],
            ['Sofia Ramirez', 'Nurse', 'Tampa', 'First-time buyer and nervous about it. They explained every number. Never felt talked down to.'],
        ];
        foreach ($quotes as $i => [$name, $role, $loc, $quote]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                ['role' => $role, 'location' => $loc, 'quote' => $quote, 'rating' => 5, 'sort' => $i, 'is_active' => true]
            );
        }

        // ---- Settings ------------------------------------------------------
        foreach ([
            'business_name' => config('broker.business.name'),
            'business_phone' => config('broker.business.phone'),
            'business_email' => config('broker.business.email'),
            'business_email_alt' => config('broker.business.email_alt'),
            'business_address' => config('broker.business.address'),
            'business_hours' => config('broker.business.hours'),
            'business_years' => (string) config('broker.business.years'),
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'business']);
        }
    }
}
