<?php

namespace Tests\Feature;

use App\Models\Grant;
use App\Models\GrantCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicGrantListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_grants_list_supports_filter_and_pagination(): void
    {
        $category = GrantCategory::factory()->create(['slug' => 'penelitian-dasar']);
        Grant::factory()->count(12)->create([
            'category_id' => $category->id,
            'type' => 'penelitian',
            'title' => 'Skema Riset Unggulan',
        ]);
        Grant::factory()->create([
            'type' => 'pengabdian',
            'title' => 'Skema Pengabdian Desa',
        ]);

        $response = $this->get(route('grants.index', ['q' => 'Unggulan', 'kategori' => 'penelitian-dasar', 'jenis' => 'penelitian']));

        $response->assertOk()->assertSee('Skema Riset Unggulan');
        $response->assertViewHas('grants', fn ($grants) => $grants->total() === 12 && $grants->perPage() === 9);
        $response->assertDontSee('Skema Pengabdian Desa');
    }

    public function test_public_grant_detail_uses_unique_slug(): void
    {
        $grant = Grant::factory()->create(['slug' => 'hibah-penelitian-2026']);

        $this->get(route('grants.show', $grant))
            ->assertOk()
            ->assertSee($grant->title);
    }
}
