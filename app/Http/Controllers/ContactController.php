<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function send(ContactMessageRequest $request): JsonResponse
    {
        $success = response()->json([
            'ok' => true,
            'message' => 'Thanks! Your message has been sent.',
        ]);

        // Pretend it worked so bots get no signal, but send nothing.
        if ($request->looksLikeSpam()) {
            Log::info('Contact form: spam submission ignored.', ['ip' => $request->ip()]);

            return $success;
        }

        $recipient = config('services.contact.to') ?: config('mail.from.address');

        try {
            Mail::to($recipient)->send(new ContactMessage(
                senderName: $request->validated('name'),
                senderEmail: $request->validated('email'),
                messageSubject: $request->validated('subject'),
                body: $request->validated('message'),
                ip: $request->ip(),
            ));
        } catch (Throwable $e) {
            Log::error('Contact form: sending failed.', ['error' => $e->getMessage()]);

            return response()->json([
                'ok' => false,
                'message' => "Sorry, your message couldn't be sent right now. Please try again.",
            ], 502);
        }

        return $success;
    }
}
