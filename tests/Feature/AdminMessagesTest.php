<?php

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('unauthenticated guests are redirected from admin messages routes', function () {
    $message = ContactMessage::factory()->create();

    $this->get(route('admin.messages.index'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.messages.show', $message))->assertRedirect(route('admin.login'));
    $this->patch(route('admin.messages.toggle-read', $message))->assertRedirect(route('admin.login'));
    $this->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.login'));
});

test('public visitor can submit contact message via json and standard form post', function () {
    $jsonResponse = $this->postJson(route('contact.store'), [
        'name' => 'Andi Pratama',
        'email' => 'andi@example.com',
        'subject' => 'Web App Collaboration',
        'message' => 'Hello Maha, I would like to discuss a Laravel project with you.',
    ]);

    $jsonResponse->assertStatus(201)
        ->assertJsonPath('data.name', 'Andi Pratama');

    expect(ContactMessage::where('email', 'andi@example.com')->exists())->toBeTrue();

    $redirectResponse = $this->post(route('contact.store'), [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'subject' => 'Freelance Inquiry',
        'message' => 'Looking for a developer to build a company profile site.',
    ]);

    $redirectResponse->assertRedirect(route('home').'#contact');
    expect(ContactMessage::where('email', 'budi@example.com')->exists())->toBeTrue();
});

test('contact form validates required fields', function () {
    $response = $this->postJson(route('contact.store'), [
        'name' => '',
        'email' => 'not-an-email',
        'subject' => 'Hi',
        'message' => 'Too short',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
});

test('authenticated admin can view inbox, read message, toggle read status, and delete message', function () {
    $user = User::factory()->create();

    $unreadMsg = ContactMessage::factory()->create([
        'name' => 'Citra Dewi',
        'subject' => 'Project Opportunity',
        'is_read' => false,
    ]);

    $readMsg = ContactMessage::factory()->read()->create([
        'name' => 'Deni Saputra',
        'subject' => 'Already Read Subject',
    ]);

    $this->actingAs($user)->get(route('admin.messages.index'))
        ->assertStatus(200)
        ->assertSee('Messages Inbox')
        ->assertSee('Citra Dewi')
        ->assertSee('Deni Saputra');

    // Filter unread only
    $this->actingAs($user)->get(route('admin.messages.index', ['status' => 'unread']))
        ->assertStatus(200)
        ->assertSee('Citra Dewi')
        ->assertDontSee('Already Read Subject');

    // Opening message marks it as read
    $this->actingAs($user)->get(route('admin.messages.show', $unreadMsg))
        ->assertStatus(200)
        ->assertSee('Project Opportunity');

    $unreadMsg->refresh();
    expect($unreadMsg->is_read)->toBeTrue();
    expect($unreadMsg->read_at)->not->toBeNull();

    // Toggle back to unread
    $this->actingAs($user)->patch(route('admin.messages.toggle-read', $unreadMsg))
        ->assertRedirect();
    expect($unreadMsg->fresh()->is_read)->toBeFalse();

    // Delete message
    $this->actingAs($user)->delete(route('admin.messages.destroy', $readMsg))
        ->assertRedirect(route('admin.messages.index'));
    expect(ContactMessage::find($readMsg->id))->toBeNull();
});
