<?php

namespace Tests\Feature;

use App\Models\GalleryImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_upload_a_gallery_image(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $response = $this->actingAs($owner)->post('http://admin.localhost/gallery', [
            'category' => GalleryImage::CATEGORY_SOLO,
            'image' => UploadedFile::fake()->image('portrait.jpg'),
        ]);

        $response->assertRedirect('http://admin.localhost/gallery');
        $image = GalleryImage::first();
        $this->assertSame(GalleryImage::CATEGORY_SOLO, $image->category);
        Storage::disk('public')->assertExists($image->path);
    }

    public function test_upload_rejects_a_non_image_file(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $response = $this->actingAs($owner)->post('http://admin.localhost/gallery', [
            'category' => GalleryImage::CATEGORY_SOLO,
            'image' => UploadedFile::fake()->create('not-an-image.pdf', 100),
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertSame(0, GalleryImage::count());
    }

    public function test_owner_can_delete_a_gallery_image_and_its_file(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('group.jpg')->store('gallery', 'public');
        $image = GalleryImage::create(['category' => GalleryImage::CATEGORY_GROUP, 'path' => $path]);
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $response = $this->actingAs($owner)->delete("http://admin.localhost/gallery/{$image->id}");

        $response->assertRedirect('http://admin.localhost/gallery');
        $this->assertSame(0, GalleryImage::count());
        Storage::disk('public')->assertMissing($path);
    }

    public function test_staff_cannot_manage_gallery(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $this->actingAs($staff)
            ->get('http://admin.localhost/gallery')
            ->assertForbidden();
    }

    public function test_admin_gallery_index_renders_with_uploaded_images(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('solo.jpg')->store('gallery', 'public');
        GalleryImage::create(['category' => GalleryImage::CATEGORY_SOLO, 'path' => $path]);
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $this->actingAs($owner)
            ->get('http://admin.localhost/gallery')
            ->assertOk()
            ->assertSee('Solo Photography');
    }

    public function test_public_homepage_shows_uploaded_gallery_images(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('solo.jpg')->store('gallery', 'public');
        $image = GalleryImage::create(['category' => GalleryImage::CATEGORY_SOLO, 'path' => $path]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($image->path, false);
    }

    public function test_public_homepage_falls_back_to_placeholder_when_a_category_is_empty(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sample 1');
    }
}
