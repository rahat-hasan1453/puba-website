<?php

/*
 * Events page content (Figma PUBA-Website › Events, 224:21590).
 * Plain data, no database: edit here to change what /events lists.
 * Images live in public/images/events/. `cat` drives the filter chips,
 * `tone` the tag colour (navy, amber, red, green, line).
 * `starts_at` (Dhaka time) picks the next event for the hero countdown.
 */

return [

    'featured' => [
        'day' => '15',
        'month' => 'Jan',
        'starts_at' => '2027-01-15T09:00:00+06:00',
        'ends_at' => '2027-01-15T22:00:00+06:00',
        'title' => 'PUBA Winter Fest & Cultural Evening 2027',
        'when' => 'Fri, 15 Jan 2027 · 9:00 AM – 10:00 PM',
        'where' => 'Dhaka · venue announced to ticket holders',
        'going' => 248,
        'photo' => 'images/home/event-career.webp',
        'photo_alt' => 'PUBA members on stage at the 3rd Reunion 2025',
        'chip' => 'Last year: 600+ members & families attended',
    ],

    'filters' => [
        'all' => 'All events',
        'reunion' => 'Reunions',
        'seminar' => 'Seminars',
        'blood' => 'Blood drives',
        'cultural' => 'Cultural',
        'agm' => 'General assembly',
    ],

    'upcoming' => [
        ['cat' => 'cultural', 'tag' => 'Cultural', 'tone' => 'amber', 'day' => '15', 'month' => 'Jan', 'title' => 'Winter Fest & Cultural Evening 2027', 'starts_at' => '2027-01-15T09:00:00+06:00', 'when' => 'Fri · 9:00 AM – 10:00 PM', 'where' => 'Dhaka', 'going' => 248, 'photo' => 'winter-fest.webp'],
        ['cat' => 'blood', 'tag' => 'Blood drive', 'tone' => 'red', 'day' => '24', 'month' => 'Jan', 'title' => 'Blood donation camp — Dhanmondi chapter', 'starts_at' => '2027-01-24T10:00:00+06:00', 'when' => 'Sun · 10:00 AM – 4:00 PM', 'where' => 'Dhanmondi, Dhaka', 'going' => 64, 'photo' => 'blood-camp.webp'],
        ['cat' => 'seminar', 'tag' => 'Seminar', 'tone' => 'navy', 'day' => '07', 'month' => 'Feb', 'title' => 'Career talk: breaking into fintech', 'starts_at' => '2027-02-07T18:30:00+06:00', 'when' => 'Sun · 6:30 PM – 8:30 PM', 'where' => 'Gulshan, Dhaka', 'going' => 112, 'photo' => 'fintech-talk.webp'],
        ['cat' => 'cultural', 'tag' => 'Cultural', 'tone' => 'amber', 'day' => '21', 'month' => 'Feb', 'title' => 'Language Day tribute & poetry evening', 'starts_at' => '2027-02-21T17:00:00+06:00', 'when' => 'Sat · 5:00 PM – 9:00 PM', 'where' => 'Dhaka', 'going' => 86, 'photo' => 'language-day.webp'],
        ['cat' => 'agm', 'tag' => 'General assembly', 'tone' => 'green', 'day' => '08', 'month' => 'Mar', 'title' => 'Annual general meeting & committee election', 'starts_at' => '2027-03-08T15:00:00+06:00', 'when' => 'Mon · 3:00 PM – 8:00 PM', 'where' => 'Dhaka', 'going' => 310, 'photo' => 'agm.webp'],
        ['cat' => 'reunion', 'tag' => 'Reunion', 'tone' => 'amber', 'day' => '14', 'month' => 'Mar', 'title' => 'Iftar mahfil 2027 with families', 'starts_at' => '2027-03-14T17:30:00+06:00', 'when' => 'Sun · 5:30 PM – 8:00 PM', 'where' => 'Banani, Dhaka', 'going' => 190, 'photo' => 'iftar.webp'],
    ],

    'past' => [
        ['tag' => 'Brotherhood', 'tone' => 'navy', 'title' => '3rd Grand Reunion', 'meta' => '2025 · 214 photos', 'photo' => 'album-reunion.webp'],
        ['tag' => 'Welfare', 'tone' => 'green', 'title' => 'Iftar mahfil 2026', 'meta' => 'Mar 2026 · 96 photos', 'photo' => 'iftar.webp'],
        ['tag' => 'Education', 'tone' => 'amber', 'title' => 'Career talk: AI at work', 'meta' => 'Sep 2026 · 48 photos', 'photo' => 'album-career-ai.webp'],
        ['tag' => 'AGM', 'tone' => 'line', 'title' => 'Annual general meeting', 'meta' => 'Dec 2025 · 64 photos', 'photo' => 'agm.webp'],
    ],

];
