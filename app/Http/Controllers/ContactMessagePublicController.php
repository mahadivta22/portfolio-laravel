<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactMessagePublicController extends Controller
{
    /**
     * Store a new contact inquiry submitted from the portfolio contact form.
     */
    public function store(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $contactMessage = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Thank you! Your message has been received and saved.',
                'data' => [
                    'id' => $contactMessage->id,
                    'name' => $contactMessage->name,
                ],
            ], 201);
        }

        return redirect(route('home').'#contact')
            ->with('contact_success', 'Thank you! Your message has been received and I will get back to you soon.');
    }
}
