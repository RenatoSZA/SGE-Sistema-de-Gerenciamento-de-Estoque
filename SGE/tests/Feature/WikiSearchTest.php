<?php

namespace Tests\Feature;

use App\Http\Controllers\WikiController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WikiSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_wiki_portal_renders_search_inputs_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('wiki.index'));

        $response->assertStatus(200);
        $response->assertSee('id="wiki-sidebar-search"', false);
        $response->assertSee('id="wiki-main-search"', false);
        $response->assertSee('Tutoriais Disponíveis por Pasta');
    }

    public function test_wiki_search_finds_topics_accent_and_case_insensitively(): void
    {
        $user = User::factory()->create();

        // Search without accent for "matrícula"
        $response = $this->actingAs($user)->get(route('wiki.index', ['q' => 'matricula']));

        $response->assertStatus(200);
        $response->assertSee('Resultados da Pesquisa');
        $response->assertSee('login-por-matricula');
        $response->assertSee('cadastro-e-matricula-automatica');
    }

    public function test_wiki_search_finds_keywords_inside_article_body(): void
    {
        $user = User::factory()->create();

        // "Rate Limiting" appears inside the body of login-por-matricula.blade.php, not in its catalog title/summary
        $response = $this->actingAs($user)->get(route('wiki.index', ['q' => 'rate limiting']));

        $response->assertStatus(200);
        $response->assertSee('Resultados da Pesquisa');
        $response->assertSee('login-por-matricula');
    }

    public function test_wiki_search_filters_by_role(): void
    {
        $user = User::factory()->create();

        $results = WikiController::search('matricula', 'Gerente / Admin');
        $articleSlugs = array_column($results['articles'], 'pageSlug');

        $this->assertContains('cadastro-e-matricula-automatica', $articleSlugs);
        $this->assertNotContains('login-por-matricula', $articleSlugs);

        $response = $this->actingAs($user)->get(route('wiki.index', [
            'q' => 'matricula',
            'role' => 'Gerente / Admin',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Resultados da Pesquisa');
        $response->assertSee('Perfil: <strong>Gerente / Admin</strong>', false);
    }

    public function test_wiki_search_shows_empty_state_when_no_results_match(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('wiki.index', ['q' => 'termoinexistente12345']));

        $response->assertStatus(200);
        $response->assertSee('Nenhum resultado encontrado');
    }

    public function test_highlight_text_escapes_html_safely(): void
    {
        $highlighted = WikiController::highlightText('<script>alert("xss")</script> Matrícula', 'matricula');

        $this->assertStringNotContainsString('<script>', $highlighted);
        $this->assertStringContainsString('&lt;script&gt;', $highlighted);
        $this->assertStringContainsString('<mark', $highlighted);
        $this->assertStringContainsString('Matrícula</mark>', $highlighted);
    }
}
