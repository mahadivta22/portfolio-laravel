<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('unauthenticated guests are redirected from admin projects routes', function () {
    $project = Project::factory()->create();

    $this->get(route('admin.projects.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.projects.create'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.projects.store'), [])->assertRedirect(route('admin.login'));
    $this->get(route('admin.projects.edit', $project))->assertRedirect(route('admin.login'));
    $this->put(route('admin.projects.update', $project), [])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.login'));
});

test('authenticated admin sees enabled projects link in sidebar and can access index and create views', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.dashboard'))
        ->assertStatus(200)
        ->assertSee(route('admin.projects.index'));

    $this->actingAs($user)->get(route('admin.projects.index'))
        ->assertStatus(200)
        ->assertSee('Projects Management');

    $this->actingAs($user)->get(route('admin.projects.create'))
        ->assertStatus(200)
        ->assertSee('Add New Project');
});

test('admin can create a project with thumbnail and gallery uploads', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $thumbnail = UploadedFile::fake()->image('thumb.png', 1200, 750);
    $galleryOne = UploadedFile::fake()->image('shot-1.jpg', 1000, 600);
    $galleryTwo = UploadedFile::fake()->image('shot-2.webp', 1000, 600);

    $response = $this->actingAs($user)->post(route('admin.projects.store'), [
        'title' => 'Senaraya Commerce',
        'slug' => '',
        'category' => 'E-Commerce Platform',
        'role' => 'Full-Stack Developer',
        'project_date' => '2026-11',
        'short_description' => 'Modern music store built with Laravel.',
        'description' => 'Complete e-commerce architecture with Midtrans checkout.',
        'technologies' => 'Laravel, PHP, Tailwind CSS, MySQL',
        'github_url' => 'https://github.com/mahadivta/senaraya',
        'demo_url' => 'https://senaraya.example.com',
        'thumbnail' => $thumbnail,
        'gallery' => [$galleryOne, $galleryTwo],
        'featured' => '1',
        'status' => 'published',
        'sort_order' => 1,
    ]);

    $response->assertRedirect(route('admin.projects.index'));

    $project = Project::where('slug', 'senaraya-commerce')->first();
    expect($project)->not->toBeNull();
    expect($project->featured)->toBeTrue();
    expect($project->technologies)->toBe(['Laravel', 'PHP', 'Tailwind CSS', 'MySQL']);
    expect($project->galleries)->toHaveCount(2);

    Storage::disk('public')->assertExists($project->thumbnail);
    foreach ($project->galleries as $gallery) {
        Storage::disk('public')->assertExists($gallery->image_path);
    }
});

test('project slug must be unique', function () {
    $user = User::factory()->create();
    Project::factory()->create(['slug' => 'unique-slug']);

    $response = $this->actingAs($user)->post(route('admin.projects.store'), [
        'title' => 'Another Project',
        'slug' => 'unique-slug',
        'category' => 'Web Application',
        'status' => 'draft',
    ]);

    $response->assertSessionHasErrors(['slug']);
});

test('admin can edit a project, delete a single gallery image, and delete the project', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $oldThumb = UploadedFile::fake()->image('old-thumb.jpg')->store('projects/thumbnails', 'public');
    $galleryPath = UploadedFile::fake()->image('gallery.png')->store('projects/gallery', 'public');

    $project = Project::factory()->create([
        'title' => 'Initial Project',
        'slug' => 'initial-project',
        'thumbnail' => $oldThumb,
        'status' => 'draft',
    ]);

    $gallery = $project->galleries()->create([
        'image_path' => $galleryPath,
        'sort_order' => 0,
    ]);

    $this->actingAs($user)->get(route('admin.projects.edit', $project))
        ->assertStatus(200)
        ->assertSee('Initial Project');

    $newThumb = UploadedFile::fake()->image('new-thumb.png');
    $this->actingAs($user)->put(route('admin.projects.update', $project), [
        'title' => 'Updated Project',
        'slug' => 'updated-project',
        'category' => 'Full-Stack Development',
        'technologies' => 'Laravel, Alpine.js',
        'thumbnail' => $newThumb,
        'status' => 'published',
        'sort_order' => 3,
    ])->assertRedirect(route('admin.projects.index'));

    $project->refresh();
    expect($project->title)->toBe('Updated Project');
    expect($project->status)->toBe('published');
    Storage::disk('public')->assertMissing($oldThumb);
    Storage::disk('public')->assertExists($project->thumbnail);

    $this->actingAs($user)
        ->delete(route('admin.projects.gallery.destroy', [$project, $gallery]))
        ->assertRedirect();
    Storage::disk('public')->assertMissing($galleryPath);
    expect($project->galleries()->count())->toBe(0);

    $this->actingAs($user)->delete(route('admin.projects.destroy', $project))
        ->assertRedirect(route('admin.projects.index'));
    expect(Project::find($project->id))->toBeNull();
    Storage::disk('public')->assertMissing($project->thumbnail);
});

test('public projects pages and home section display only published projects', function () {
    $published = Project::factory()->published()->featured()->create([
        'title' => 'Published Portfolio CMS',
        'slug' => 'published-portfolio-cms',
    ]);

    $draft = Project::factory()->draft()->create([
        'title' => 'Secret Draft Build',
        'slug' => 'secret-draft-build',
    ]);

    $this->get(route('home'))
        ->assertStatus(200)
        ->assertSee('Published Portfolio CMS')
        ->assertDontSee('Secret Draft Build');

    $this->get(route('projects.index'))
        ->assertStatus(200)
        ->assertSee('Published Portfolio CMS')
        ->assertDontSee('Secret Draft Build');

    $this->get(route('projects.show', $published))
        ->assertStatus(200)
        ->assertSee('Published Portfolio CMS');

    $this->get(route('projects.show', $draft))
        ->assertStatus(404);
});
