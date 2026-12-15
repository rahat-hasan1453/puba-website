<?php

namespace Tests\Feature;

use Tests\TestCase;

class GalleryPageTest extends TestCase
{
    public function test_the_gallery_lists_every_photo_and_is_linked_from_the_homepage(): void
    {
        $response = $this->get('/gallery')->assertOk()->assertSee('Photo coming soon');

        foreach (array_filter(array_column(config('gallery.photos'), 'photo')) as $photo) {
            $this->assertFileExists(public_path('images/gallery/'.$photo));
            $response->assertSee($photo);
        }

        $this->get('/')->assertSee('href="'.route('gallery').'"', false);
    }
}
