<?php

return [
    'plans' => [
        'single' => ['name' => 'Single Masterclass', 'price' => 200, 'credits' => 1, 'icon' => 'ticket', 'description' => 'One session and one free guest'],
        'growth' => ['name' => 'Growth Pass', 'price' => 1000, 'credits' => 6, 'icon' => 'layer-group', 'description' => 'Six credits for a year of learning'],
        'group' => ['name' => 'Group Impact Pass', 'price' => 200, 'credits' => null, 'icon' => 'users', 'description' => 'For schools, employers and associations'],
    ],
    'group_discount' => 40,
    'methods' => ['mpesa' => 'M-Pesa', 'card' => 'Card', 'bank' => 'Bank Transfer'],
    'sessions' => [
        'digital-parenting' => [
            'title' => 'Parenting in the Digital Age',
            'description' => 'Are screens raising your child more than you are?',
            'image' => 'images/matching-hero.webp',
            'start' => '2027-01-07 20:00:00',
            'end' => '2027-01-07 21:00:00',
            'live_url' => env('MASTERCLASS_DIGITAL_LIVE_URL'),
            'recording_url' => env('MASTERCLASS_DIGITAL_RECORDING_URL'),
            'outcomes' => ['Understand how screen time affects behaviour and learning.', 'Set healthy and realistic digital boundaries.', 'Reduce conflict and build cooperation at home.', 'Build a digital-use plan for your family.'],
        ],
        'academic-potential' => [
            'title' => 'Unlocking Your Child’s Academic Potential',
            'description' => 'Understand what may be holding your child back and how you can help.',
            'image' => 'images/about/family.png',
            'start' => '2026-12-30 20:00:00',
            'end' => '2026-12-30 21:15:00',
            'live_url' => env('MASTERCLASS_ACADEMIC_LIVE_URL'),
            'recording_url' => env('MASTERCLASS_ACADEMIC_RECORDING_URL'),
            'outcomes' => ['Identify common barriers to school performance.', 'Help your child build effective study habits.', 'Encourage self-drive through practical routines.'],
        ],
    ],
];
