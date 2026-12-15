<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class ApiDocsTest extends TestCase
{
    public function testApiDocsExpectEveryRouteAndBearerSecurity(): void
    {
        // La page n'est ouverte qu'en local : on lève la restriction pour ce test.
        Gate::define('viewApiDocs', fn ($user = null) => true);

        $docs = $this->getJson('/docs/api.json')->assertOk();

        $docs->assertJsonPath('components.securitySchemes.http.scheme', 'bearer')
            ->assertJsonStructure(['paths' => ['/login', '/operations', '/categories/{category}', '/budgets/batch']]);
        // Les routes publiques ne demandent pas de jeton.
        $this->assertSame([], $docs->json('paths./login.post.security'));
    }

    public function testApiDocsOutsideLocalExpectForbidden(): void
    {
        $this->getJson('/docs/api.json')->assertForbidden();
    }
}
