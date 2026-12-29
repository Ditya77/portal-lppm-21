<?php

namespace Tests\Feature;

use App\Models\Grant;
use App\Models\GrantCategory;
use App\Models\InstitutionProfile;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederAndRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_populate_core_tables_and_relations(): void
    {
        $this->seed();

        $this->assertGreaterThan(0, GrantCategory::count());
        $this->assertGreaterThan(0, Grant::count());
        $this->assertGreaterThan(0, Post::count());
        $this->assertDatabaseHas('institution_profiles', ['key' => 'lppm']);

        $grant = Grant::with('category')->firstOrFail();
        $this->assertInstanceOf(GrantCategory::class, $grant->category);
        $this->assertIsArray(InstitutionProfile::firstOrFail()->missions);
    }
}
