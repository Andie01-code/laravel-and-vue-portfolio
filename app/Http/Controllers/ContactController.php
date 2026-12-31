<?php

namespace App\Http\Controllers;

use App\Mail\PortfolioContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $recipient = config('mail.contact_to');

        if (
            ! is_string($recipient)
            || $recipient === ''
            || in_array(config('mail.default'), ['log', 'array'], true)
        ) {
            return response()->json([
                'message' => 'Email delivery is not configured yet. Please contact me on WhatsApp.',
            ], 503);
        }

        try {
            Mail::to($recipient)->send(new PortfolioContactMessage(
                $validated['name'],
                $validated['email'],
                $validated['message'],
            ));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return response()->json([
                'message' => 'Email delivery is temporarily unavailable. Please contact me on WhatsApp instead.',
            ], 503);
        }

        return response()->json([
            'message' => 'Thanks, your message has been sent.',
        ]);
    }
}
