<?php

/*
 * Contact page details and form options (resources/views/contact/*,
 * App\Http\Requests\ContactMessageRequest). The form and its validation both
 * read the topic and university lists from here, so they can't drift apart.
 */

return [

    // TODO: the phone numbers are the placeholders from Figma; replace them with the real ones.
    'phone' => '+880 1XXX-XXXXXX',
    'hotline' => '+880 1XXX-XXXXXX',
    'email' => 'info@pubabd.org',

    // Topic chips: value => label
    'topics' => [
        'general' => 'General',
        'membership' => 'Membership',
        'events' => 'Events',
        'blood' => 'Blood support',
        'partnerships' => 'Partnerships',
        'media' => 'Media',
    ],

    // "Your university" options (optional field)
    'universities' => [
        'Ahsanullah University of Science and Technology',
        'American International University-Bangladesh',
        'Bangladesh University of Business and Technology',
        'BRAC University',
        'Daffodil International University',
        'East West University',
        'Eastern University',
        'Green University of Bangladesh',
        'Independent University, Bangladesh',
        'International Islamic University Chittagong',
        'Manarat International University',
        'North South University',
        'Northern University Bangladesh',
        'Premier University',
        'Southeast University',
        'Stamford University Bangladesh',
        'State University of Bangladesh',
        'United International University',
        'University of Asia Pacific',
        'University of Liberal Arts Bangladesh',
        'Uttara University',
        'World University of Bangladesh',
        'Other',
    ],

];
