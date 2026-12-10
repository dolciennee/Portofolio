<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Verify the public Florence portfolio renders all 7 sections and
     * all 6 interactive animation hooks cleanly even in fallback mode.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('florence', false)
            ->assertSee('HELLO, I&rsquo;M', false)
            ->assertSee('FLORENCE.')
            ->assertSee('data-bubble-stage', false)
            ->assertSee('Curious')
            ->assertSee('Detail-oriented')
            ->assertSee('Inquisitive')
            ->assertSee('Personal side')
            ->assertSee('Professional side')
            ->assertSee('data-toolkit-reveal', false)
            ->assertSee('Laravel')
            ->assertSee('HTML, CSS, JavaScript')
            ->assertSee('data-folder-stage', false)
            ->assertSee('Code Prog.')
            ->assertSee('Mobile App')
            ->assertSee('florence-folders-data', false)
            ->assertSee('data-journey-timeline', false)
            ->assertSee('Started learning to code')
            ->assertSee('Big dreams. Big sacrifices.')
            ->assertSee('data-beyond-grid', false)
            ->assertSee('Moi favo hobby')
            ->assertSee('Music on repeat')
            ->assertSee('Comfy')
            ->assertSee('data-connect-section', false)
            ->assertSee('kharakaury@gmail.com')
            ->assertSee('Instagram')
            ->assertSee('GitHub')
            ->assertSee('Discord');
    }
}
