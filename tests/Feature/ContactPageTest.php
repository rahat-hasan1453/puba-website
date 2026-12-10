<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactPageTest extends TestCase
{
    /** @return array<string, string> */
    private function validMessage(array $overrides = []): array
    {
        return array_merge([
            'topic' => 'membership',
            'name' => 'Rahim Uddin',
            'email' => 'rahim@example.com',
            'phone' => '01712-345678',
            'university' => 'BRAC University',
            'message' => 'Assalamu alaikum — I graduated in 2018 and live in Chattogram. Can I join as a General member?',
            'consent' => '1',
        ], $overrides);
    }

    public function test_contact_page_renders_every_section(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('<body class="inner-page">', false)
            ->assertSee('Let’s talk')
            ->assertSee('Need blood urgently?')
            ->assertSee('Send us a message')
            ->assertSee('action="'.route('contact.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSeeInOrder(['General', 'Membership', 'Events', 'Blood support', 'Partnerships', 'Media'])
            ->assertSee('value="general" checked', false)
            ->assertSee('The PUBA secretariat')
            ->assertSee('href="mailto:info@pubabd.org"', false)
            ->assertSee('You might not need to write')
            ->assertSee('href="'.route('membership').'"', false)
            ->assertSee('href="'.route('events').'"', false)
            ->assertDontSee('figma.com');
    }

    public function test_topic_can_be_preselected_from_the_query_string(): void
    {
        $this->get('/contact?topic=partnerships')->assertSee('value="partnerships" checked', false);
        $this->get('/contact?topic=nonsense')->assertSee('value="general" checked', false);
    }

    public function test_empty_submission_fails_validation(): void
    {
        $this->post('/contact', [])
            ->assertRedirect(route('contact').'#send-message')
            ->assertSessionHasErrors(['topic', 'name', 'email', 'message', 'consent'])
            ->assertSessionDoesntHaveErrors(['phone', 'university']);
    }

    public function test_invalid_fields_show_errors_and_keep_old_input(): void
    {
        $this->followingRedirects()
            ->post('/contact', $this->validMessage(['phone' => '01712-34', 'university' => 'Not a university']))
            ->assertOk()
            ->assertSee('Your message wasn’t sent.')
            ->assertSee('Enter an 11-digit number, e.g. 01712345678.')
            ->assertSee('Choose a university from the list.')
            ->assertSee('aria-invalid="true" aria-describedby="cp-phone-error"', false)
            ->assertSee('value="Rahim Uddin"', false)
            ->assertSee('value="01712-34"', false)
            ->assertSee('value="membership" checked', false);
    }

    public function test_valid_submission_redirects_with_a_success_message(): void
    {
        $this->post('/contact', $this->validMessage())
            ->assertRedirect(route('contact').'#send-message')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('contact_sent', 'Rahim Uddin');

        $this->get('/contact')
            ->assertSee('Message sent.')
            ->assertSee('Thank you, Rahim Uddin.');
    }

    public function test_optional_fields_can_be_left_empty(): void
    {
        $this->post('/contact', $this->validMessage(['phone' => '', 'university' => '']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('contact_sent');
    }
}
