<?php

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('unauthenticated users are redirected from admin certificates routes', function () {
    $certificate = Certificate::create([
        'title' => 'Test Certificate',
        'slug' => 'test-certificate',
        'issuer' => 'Test Issuer',
        'status' => 'draft',
        'sort_order' => 0,
    ]);

    $this->get(route('admin.certificates.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.certificates.create'))->assertRedirect(route('admin.login'));
    $this->post(route('admin.certificates.store'), [])->assertRedirect(route('admin.login'));
    $this->get(route('admin.certificates.edit', $certificate))->assertRedirect(route('admin.login'));
    $this->put(route('admin.certificates.update', $certificate), [])->assertRedirect(route('admin.login'));
    $this->delete(route('admin.certificates.destroy', $certificate))->assertRedirect(route('admin.login'));
});

test('authenticated admin sees enabled certificates link in sidebar and can access index and create pages', function () {
    $user = User::factory()->create();

    $dashboardResponse = $this->actingAs($user)->get(route('admin.dashboard'));
    $dashboardResponse->assertStatus(200);
    $dashboardResponse->assertSee(route('admin.certificates.index'));

    $indexResponse = $this->actingAs($user)->get(route('admin.certificates.index'));
    $indexResponse->assertStatus(200);
    $indexResponse->assertSee('Certificates Management');

    $createResponse = $this->actingAs($user)->get(route('admin.certificates.create'));
    $createResponse->assertStatus(200);
    $createResponse->assertSee('Add New Certificate');
});

test('admin can create a certificate with image and pdf upload', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $image = UploadedFile::fake()->image('aws-cert.png', 800, 600);
    $pdf = UploadedFile::fake()->create('aws-cert.pdf', 512, 'application/pdf');

    $response = $this->actingAs($user)->post(route('admin.certificates.store'), [
        'title' => 'AWS Certified Solutions Architect',
        'slug' => '',
        'issuer' => 'Amazon Web Services',
        'description' => 'Cloud architecture certification.',
        'issue_date' => '2026-05-01',
        'credential_id' => 'AWS-12345',
        'credential_url' => 'https://aws.amazon.com/verification/AWS-12345',
        'certificate_image' => $image,
        'certificate_file' => $pdf,
        'status' => 'published',
        'sort_order' => 1,
    ]);

    $response->assertRedirect(route('admin.certificates.index'));

    $certificate = Certificate::where('slug', 'aws-certified-solutions-architect')->first();
    expect($certificate)->not->toBeNull();
    expect($certificate->issuer)->toBe('Amazon Web Services');
    expect($certificate->status)->toBe('published');
    expect($certificate->certificate_image)->toStartWith('certificates/images/');
    expect($certificate->certificate_file)->toStartWith('certificates/files/');

    Storage::disk('public')->assertExists($certificate->certificate_image);
    Storage::disk('public')->assertExists($certificate->certificate_file);
});

test('certificate slug must be unique', function () {
    $user = User::factory()->create();

    Certificate::create([
        'title' => 'Existing Cert',
        'slug' => 'existing-cert',
        'issuer' => 'Google',
        'status' => 'published',
        'sort_order' => 0,
    ]);

    $response = $this->actingAs($user)->post(route('admin.certificates.store'), [
        'title' => 'Existing Cert',
        'slug' => 'existing-cert',
        'issuer' => 'Google',
        'status' => 'draft',
    ]);

    $response->assertSessionHasErrors(['slug']);
});

test('admin can edit and delete a certificate along with uploaded files', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $oldImage = UploadedFile::fake()->image('old.jpg')->store('certificates/images', 'public');
    $oldPdf = UploadedFile::fake()->create('old.pdf', 100, 'application/pdf')->store('certificates/files', 'public');

    $certificate = Certificate::create([
        'title' => 'Old Cert',
        'slug' => 'old-cert',
        'issuer' => 'Dicoding',
        'certificate_image' => $oldImage,
        'certificate_file' => $oldPdf,
        'status' => 'draft',
        'sort_order' => 0,
    ]);

    $this->actingAs($user)->get(route('admin.certificates.edit', $certificate))
        ->assertStatus(200)
        ->assertSee('Old Cert');

    $newImage = UploadedFile::fake()->image('new.png');

    $updateResponse = $this->actingAs($user)->put(route('admin.certificates.update', $certificate), [
        'title' => 'Updated Cert',
        'slug' => 'updated-cert',
        'issuer' => 'Dicoding Indonesia',
        'certificate_image' => $newImage,
        'status' => 'published',
        'sort_order' => 2,
    ]);

    $updateResponse->assertRedirect(route('admin.certificates.index'));

    $certificate->refresh();
    expect($certificate->title)->toBe('Updated Cert');
    expect($certificate->slug)->toBe('updated-cert');
    expect($certificate->status)->toBe('published');
    Storage::disk('public')->assertMissing($oldImage);
    Storage::disk('public')->assertExists($certificate->certificate_image);

    $deleteResponse = $this->actingAs($user)->delete(route('admin.certificates.destroy', $certificate));
    $deleteResponse->assertRedirect(route('admin.certificates.index'));

    expect(Certificate::find($certificate->id))->toBeNull();
    Storage::disk('public')->assertMissing($certificate->certificate_image);
    Storage::disk('public')->assertMissing($oldPdf);
});

test('public certificates page only displays published certificates and detail page resolves by slug', function () {
    $published = Certificate::create([
        'title' => 'Published Laravel Cert',
        'slug' => 'published-laravel-cert',
        'issuer' => 'Laracasts',
        'status' => 'published',
        'sort_order' => 1,
    ]);

    $draft = Certificate::create([
        'title' => 'Hidden Draft Cert',
        'slug' => 'hidden-draft-cert',
        'issuer' => 'Internal',
        'status' => 'draft',
        'sort_order' => 2,
    ]);

    $indexResponse = $this->get(route('certificates.index'));
    $indexResponse->assertStatus(200);
    $indexResponse->assertSee('Published Laravel Cert');
    $indexResponse->assertDontSee('Hidden Draft Cert');

    $showPublished = $this->get(route('certificates.show', $published));
    $showPublished->assertStatus(200);
    $showPublished->assertSee('Published Laravel Cert');

    $showDraft = $this->get(route('certificates.show', $draft));
    $showDraft->assertStatus(404);
});
