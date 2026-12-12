<?php

namespace Tests\Feature;

use Tests\TestCase;

class MembershipPageTest extends TestCase
{
    public function test_membership_page_renders_every_section(): void
    {
        $this->get('/membership')
            ->assertOk()
            ->assertSee('<title>Membership | PUBA</title>', false)
            ->assertSeeInOrder(['Belong to the brotherhood.', 'Membership that gives back.'])
            // Stats are a <dl>: label (dt) first in the markup, number (dd) shown above it
            ->assertSeeInOrder(['<dt>members across Bangladesh</dt><dd>2,000+</dd>', '<dt>private universities</dt><dd>40+</dd>', '<dt>verified blood donors</dt><dd>500+</dd>', '<dt>events a year</dt><dd>40+</dd>'], false)
            ->assertSee('Everything your membership unlocks')
            ->assertSeeInOrder(['Reunions &amp; family events', 'Priority access to the blood network', 'Career forums', 'Member directory', 'Welfare fund', 'Digital card &amp; offers'], false)
            ->assertSee('Four steps. About ten minutes.')
            ->assertSeeInOrder(['Check eligibility', 'Apply online', 'Verification', 'Pay &amp; get your card', 'Have these ready:'], false)
            ->assertSee('Why graduates join PUBA')
            ->assertSee('Questions, answered')
            ->assertSee('Ready to join 2,000+ graduates?');
    }

    public function test_apply_buttons_and_contact_links_have_real_targets(): void
    {
        $this->get('/membership')
            ->assertSee('id="how-to-join"', false)
            ->assertSee('href="#how-to-join"', false)
            ->assertSee('href="mailto:info@pubabd.org"', false)
            ->assertSee('href="'.route('contact').'"', false);
    }

    public function test_faq_is_an_accordion_with_the_first_item_open(): void
    {
        $html = $this->get('/membership')->getContent();

        $this->assertSame(6, substr_count($html, '<details'));
        $this->assertSame(1, preg_match_all('/<details[^>]*\bopen\b[^>]*>/', $html));
        $this->assertMatchesRegularExpression('/<details[^>]*\bopen\b[^>]*>\s*<summary>Who can become a member\?/', $html);
    }

    public function test_hero_runs_under_a_dark_header(): void
    {
        $this->get('/membership')
            ->assertSee('<body class="inner-page flush">', false)
            ->assertSee('<header class="header header-dark">', false)
            ->assertSee('images/home2/logo-mark.svg'); // white wordmark, from components/site-header
    }

    public function test_other_pages_keep_the_light_header_and_offset(): void
    {
        // Not /about: the About page (open PR) is flush too, with a light hero
        foreach (['/contact', '/events', '/programmes'] as $page) {
            $this->get($page)
                ->assertOk()
                ->assertSee('<body class="inner-page">', false)
                ->assertSee('<header class="header">', false)
                ->assertSee('images/home/logo.webp');
        }

        // The homepage opens on a photo, so the layout gives it the dark header
        $this->get('/')->assertSee('<body class="">', false)->assertSee('<header class="header header-dark">', false);
    }
}
