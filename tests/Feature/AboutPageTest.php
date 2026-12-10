<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    public function test_about_page_renders_every_section(): void
    {
        $this->get('/about')
            ->assertOk()
            ->assertSee('<body class="inner-page flush">', false)
            ->assertSee('brotherhood')
            ->assertSee('It started with friends who didn’t want to lose touch after graduation.')
            ->assertSee('Four things we do, every day')
            ->assertSee('What we stand for')
            ->assertSee('From a circle of friends to a nationwide network')
            ->assertSee('The 2025–27 executive committee')
            ->assertSeeInOrder(['Mehedi Hasan', 'President', 'BBA, MBA, Stamford University'])
            ->assertSeeInOrder(['Hasan Md. Yousuf', 'General Secretary', 'BSc in Textile Engineering, AUST', 'MBA, MIU'])
            ->assertSeeInOrder(['Abduj Zawad', 'Organising Secretary', 'BSc in CSE, AIUB'])
            ->assertSee('Governance, in the open')
            ->assertSee('Are you?', false);
    }

    public function test_about_is_the_current_nav_item(): void
    {
        $this->get('/about')->assertSee('aria-current="page" >About</a>', false);
    }

    public function test_other_inner_pages_keep_the_header_offset(): void
    {
        $this->get('/contact')->assertOk()->assertSee('<body class="inner-page">', false);
    }
}
