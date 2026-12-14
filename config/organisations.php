<?php

return [
    'modules' => [
        'sponsorships' => ['label' => 'Sponsorships', 'record' => 'sponsorship request', 'icon' => 'hand-holding-heart',
            'description' => 'Describe the support you want to fund, the intended audience and the programme scope.', 'quantity' => 'Proposed seats'],
        'beneficiaries' => ['label' => 'Beneficiaries', 'record' => 'beneficiary nomination', 'icon' => 'people-group',
            'description' => 'Nominate a group for development support using a cohort name or internal reference.', 'quantity' => 'Estimated cohort size'],
        'assessments' => ['label' => 'Assessment Pathways', 'record' => 'assessment request', 'icon' => 'clipboard-check',
            'description' => 'Ask VALYNK to advise on assessment needs for a group. Keep personal findings and learner details out of the request.'],
        'programmes' => ['label' => 'Programme Delivery', 'record' => 'programme request', 'icon' => 'calendar-check',
            'description' => 'Outline the development goals, preferred timing and delivery format for your group.', 'quantity' => 'Estimated participants'],
        'webinars' => ['label' => 'Parent Webinars', 'record' => 'webinar request', 'icon' => 'video',
            'description' => 'Propose a private webinar topic and describe the audience you want to reach.', 'quantity' => 'Estimated attendees'],
        'attribution' => ['label' => 'Attribution', 'record' => 'campaign proposal', 'icon' => 'link',
            'description' => 'Propose a referral campaign and describe who it should reach. Campaign links and attribution decisions require separate review.'],
        'support' => ['label' => 'Support', 'record' => 'support request', 'icon' => 'headset',
            'description' => 'Ask VALYNK for help with your organisation workspace or an existing programme request.'],
    ],
    'workspace_pages' => [
        'impact' => ['label' => 'Impact Reporting', 'icon' => 'chart-column'],
        'rewards' => ['label' => 'Partnership Rewards', 'icon' => 'award'],
        'finance' => ['label' => 'Financial Transactions', 'icon' => 'receipt'],
        'notifications' => ['label' => 'Notifications', 'icon' => 'bell'],
    ],
];
