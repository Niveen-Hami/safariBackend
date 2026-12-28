<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private const MESSAGE = ['name' => 'Shilan', 'email' => 'shilan@example.com', 'message' => 'The pin for the dam is on the wrong side.'];

    public function test_a_message_is_kept_with_its_language(): void
    {
        $this->post('/ckb/contact', self::MESSAGE)->assertRedirect('/ckb/contact#form')->assertSessionHas('sent');

        $this->assertDatabaseHas('contact_messages', self::MESSAGE + ['locale' => 'ckb', 'status' => 'new']);
    }

    public function test_mistakes_are_explained_in_the_visitors_language(): void
    {
        $this->post('/ar/contact', ['email' => 'nope'] + self::MESSAGE)
            ->assertRedirect('/ar/contact#form')
            ->assertSessionHasErrors(['email' => __('site.contact.errors.email', locale: 'ar')]);

        $this->assertDatabaseEmpty('contact_messages');
    }

    public function test_bots_that_fill_the_hidden_field_are_dropped(): void
    {
        $this->post('/en/contact', self::MESSAGE + ['website' => 'https://spam.example'])->assertSessionHas('sent');

        $this->assertDatabaseEmpty('contact_messages');
    }

    public function test_the_form_is_rate_limited(): void
    {
        foreach (range(1, 5) as $ignored) {
            $this->post('/en/contact', self::MESSAGE);
        }

        $this->post('/en/contact', self::MESSAGE)->assertTooManyRequests();
    }
}
