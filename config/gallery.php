<?php

/*
 * Gallery page content. Plain data, no database: add a photo by dropping it in
 * public/images/gallery/ and listing it here. `span` is the tile shape in the grid
 * ('', 'wide', 'tall' or 'big'). A row without `photo` shows as a placeholder.
 */

return [

    'photos' => [
        ['photo' => 'photo-14.webp', 'span' => 'big', 'alt' => 'Members and guests in a large group photo in front of an event banner'],
        ['photo' => 'photo-01.webp', 'alt' => 'Members seated in rows at an indoor gathering'],
        ['photo' => 'photo-02.webp', 'alt' => 'Members posing together in a banquet hall'],
        ['photo' => 'photo-05.webp', 'span' => 'tall', 'alt' => 'A member in a panjabi standing beside a decorated entrance'],
        ['photo' => 'photo-10.webp', 'alt' => 'Members on stage with a 3rd reunion display'],
        ['photo' => 'photo-08.webp', 'span' => 'wide', 'alt' => 'Members lined up on stage behind the reunion podium'],
        ['photo' => 'photo-12.webp', 'alt' => 'A presentation on stage'],
        ['photo' => 'photo-09.webp', 'span' => 'big', 'alt' => 'Members sharing a meal around a long table'],
        ['photo' => 'photo-03.webp', 'alt' => 'A group photo under warm hall lights'],
        ['photo' => 'photo-04.webp', 'alt' => 'Members standing in rows for a group photo'],
        ['photo' => 'photo-17.webp', 'span' => 'tall', 'alt' => 'A member standing at the entrance of the venue'],
        ['photo' => 'photo-06.webp', 'alt' => 'A full dining hall during an event'],
        ['photo' => 'photo-13.webp', 'span' => 'wide', 'alt' => 'A large gathering dining under a decorated tent'],
        ['photo' => 'photo-07.webp', 'alt' => 'Members posing for a group photo at a reunion'],
        ['photo' => 'photo-11.webp', 'alt' => 'Guests seated at tables facing the stage'],
        ['photo' => 'photo-15.webp', 'alt' => 'Members crouching and standing for a group photo'],
        ['photo' => 'photo-16.webp', 'alt' => 'Three members seated in the audience'],
        [], [], [], [], [],
    ],

    // Albums still waiting for photos; the finished ones come from config/events.php (`past`)
    'coming' => [
        ['tag' => 'Blood drive', 'tone' => 'red', 'title' => 'Blood donation camps'],
        ['tag' => 'Cultural', 'tone' => 'amber', 'title' => 'Language Day evening'],
        ['tag' => 'Brotherhood', 'tone' => 'navy', 'title' => 'Family day'],
        ['tag' => 'Welfare', 'tone' => 'green', 'title' => 'Winter relief drive'],
    ],

];
