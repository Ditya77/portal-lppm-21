<?php

namespace Tests\Feature;

use App\Models\Grant;
use App\Models\GrantCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrantCrudTest extends TestCase
{
    use RefreshDatabase;

    private function payload(GrantCategory $category, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $category->id,
            'title' => 'Hibah Penelitian Terapan 2026',
            'type' => 'penelitian',
            'year' => 2026,
            'quota' => 15,
            'status' => 'dibuka',
            'summary' => 'Ringkasan skema hibah terapan.',
        ], $overrides);
    }

    public function test_editor_can_create_grant_with_unique_slug(): void
    {
        $editor = User::factory()->editor()->create();
        $category = GrantCategory::factory()->create();

        $this->actingAs($editor)
            ->post(route('admin.grants.store'), $this->payload($category))
            ->assertRedirect(route('admin.grants.index'));

        $this->assertDatabaseHas('grants', [
            'title' => 'Hibah Penelitian Terapan 2026',
            'slug' => 'hibah-penelitian-terapan-2026',
            'category_id' => $category->id,
            'quota' => 15,
            'status' => 'dibuka',
        ]);
    }

    public function test_grant_store_rejects_invalid_and_duplicate_slug(): void
    {
        $admin = User::factory()->admin()->create();
        $category = GrantCategory::factory()->create();
        Grant::factory()->create(['slug' => 'skema-sudah-ada']);

        $this->actingAs($admin)
            ->post(route('admin.grants.store'), $this->payload($category, [
                'title' => '',
                'slug' => 'skema-sudah-ada',
                'type' => 'invalid',
                'year' => 1990,
            ]))
            ->assertSessionHasErrors(['title', 'slug', 'type', 'year']);

        $this->assertDatabaseCount('grants', 1);
    }

    public function test_editor_can_update_grant_and_keep_own_slug(): void
    {
        $editor = User::factory()->editor()->create();
        $category = GrantCategory::factory()->create();
        $grant = Grant::factory()->create([
            'category_id' => $category->id,
            'slug' => 'skema-lama',
        ]);

        $this->actingAs($editor)
            ->put(route('admin.grants.update', $grant), $this->payload($category, [
                'title' => 'Skema Hibah Diperbarui',
                'slug' => 'skema-lama',
                'status' => 'ditutup',
            ]))
            ->assertRedirect(route('admin.grants.index'));

        $this->assertDatabaseHas('grants', [
            'id' => $grant->id,
            'title' => 'Skema Hibah Diperbarui',
            'slug' => 'skema-lama',
            'status' => 'ditutup',
        ]);
    }

    public function test_admin_can_delete_grant(): void
    {
        $admin = User::factory()->admin()->create();
        $grant = Grant::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.grants.destroy', $grant))
            ->assertRedirect(route('admin.grants.index'));

        $this->assertDatabaseMissing('grants', ['id' => $grant->id]);
    }

    public function test_admin_can_view_create_and_edit_forms(): void
    {
        $admin = User::factory()->admin()->create();
        $grant = Grant::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.grants.index'))->assertOk()
            ->assertSee($grant->title);

        $this->actingAs($admin)
            ->get(route('admin.grants.create'))->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.grants.edit', $grant))->assertOk();
    }
}
