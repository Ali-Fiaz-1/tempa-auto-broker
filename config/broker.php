<?php

return [

    'business' => [
        'name' => env('TAB_BUSINESS_NAME', 'Tampa Auto Broker, LLC'),
        'short_name' => 'Tampa Auto Broker',
        'owner' => 'Martin',
        'phone' => env('TAB_BUSINESS_PHONE', '(813) 408-0994'),
        'phone_href' => 'tel:+18134080994',
        'email' => env('TAB_BUSINESS_EMAIL', 'info@tampaautobroker.com'),
        'email_alt' => env('TAB_BUSINESS_EMAIL_ALT', 'tampaautobroker@gmail.com'),
        'address' => env('TAB_BUSINESS_ADDRESS', 'Tampa Bay Area, Florida'),
        'hours' => env('TAB_BUSINESS_HOURS', '24/7'),
        'years' => (int) env('TAB_BUSINESS_YEARS', 15),
        'service_area' => 'Florida',
    ],

    /*
    | Services offered by the broker. Slug is used in routes + inquiry.service_type.
    */
    'services' => [
        'financing' => [
            'title' => 'Financing / Buy Here Pay Here',
            'blurb' => 'In-house and lender financing for every credit situation. Including Buy Here Pay Here approvals when the banks say no.',
            'icon' => 'wallet',
        ],
        'leasing' => [
            'title' => 'Car Leasing',
            'blurb' => 'Flexible lease structures on the make and model you actually want, with terms built around your mileage and budget.',
            'icon' => 'key',
        ],
        'credit-restoration' => [
            'title' => 'Credit Restoration',
            'blurb' => 'A guided plan to repair and rebuild your credit profile so your next approval comes on better terms.',
            'icon' => 'chart',
        ],
        'vehicle-purchase' => [
            'title' => 'Vehicle Purchasing',
            'blurb' => 'Tell us the vehicle you want. We source it, inspect it, and handle the paperwork end to end.',
            'icon' => 'car',
        ],
        'negotiation' => [
            'title' => 'Negotiation Services',
            'blurb' => '15 years of dealer-side experience working for you. We negotiate price, trade, and financing on your behalf.',
            'icon' => 'handshake',
        ],
    ],

    'service_type_options' => [
        'vehicle_purchase' => 'Buy a vehicle',
        'financing' => 'Financing / Buy Here Pay Here',
        'leasing' => 'Leasing',
        'credit_restoration' => 'Credit restoration',
        'negotiation' => 'Negotiation only',
    ],

    'body_types' => [
        'Sedan', 'SUV', 'Truck', 'Coupe', 'Hatchback', 'Convertible',
        'Van', 'Wagon', 'Minivan',
    ],

    'transmissions' => ['Automatic', 'Manual', 'CVT', 'Dual-Clutch'],

    'fuel_types' => ['Gasoline', 'Diesel', 'Hybrid', 'Plug-in Hybrid', 'Electric'],

    'drivetrains' => ['FWD', 'RWD', 'AWD', '4WD'],

    'conditions' => ['new' => 'New', 'used' => 'Used', 'certified' => 'Certified Pre-Owned'],

    'credit_bands' => [
        'excellent' => 'Excellent (720+)',
        'good' => 'Good (660-719)',
        'fair' => 'Fair (600-659)',
        'poor' => 'Poor (below 600)',
        'rebuilding' => 'Rebuilding / No credit',
    ],

    'employment_statuses' => [
        'employed_full_time' => 'Employed. Full time',
        'employed_part_time' => 'Employed. Part time',
        'self_employed' => 'Self-employed',
        'retired' => 'Retired',
        'benefits' => 'Fixed income / benefits',
        'other' => 'Other',
    ],

    'timeframes' => [
        'asap' => 'As soon as possible',
        '2_weeks' => 'Within 2 weeks',
        '1_month' => 'Within a month',
        '3_months' => 'Just researching (1-3 months)',
    ],

    'inquiry_statuses' => [
        'new', 'enriched', 'in_review', 'contacted', 'negotiating', 'won', 'lost',
    ],

    'vehicle_statuses' => ['draft', 'pending', 'published', 'sold', 'archived'],
];
