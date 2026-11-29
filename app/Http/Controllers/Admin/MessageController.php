<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Display a listing of incoming contact messages.
     */
    public function index(Request $request): View
    {
        $query = ContactMessage::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if ($status === 'unread') {
                $query->unread();
            } elseif ($status === 'read') {
                $query->read();
            }
        }

        $messages = $query->latestFirst()->paginate(12)->withQueryString();

        $counts = [
            'all' => ContactMessage::count(),
            'unread' => ContactMessage::unread()->count(),
            'read' => ContactMessage::read()->count(),
        ];

        return view('admin.messages.index', compact('messages', 'counts'));
    }

    /**
     * Display a single contact message and automatically mark it as read.
     */
    public function show(ContactMessage $message): View
    {
        $message->markAsRead();

        return view('admin.messages.show', compact('message'));
    }

    /**
     * Toggle the read/unread status of the specified message.
     */
    public function toggleRead(ContactMessage $message): RedirectResponse
    {
        if ($message->is_read) {
            $message->markAsUnread();
            $statusText = 'marked as unread';
        } else {
            $message->markAsRead();
            $statusText = 'marked as read';
        }

        return back()->with('success', "Message from '{$message->name}' was {$statusText}.");
    }

    /**
     * Remove the specified message from storage.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $senderName = $message->name;
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', "Message from '{$senderName}' was deleted.");
    }
}
