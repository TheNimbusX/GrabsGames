<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ConfirmSubscription;
use App\Models\Subscriber;
use App\Support\Locale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true], 201);
        }

        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:190'],
            'consent' => ['accepted'],
            'source' => ['nullable', 'string', 'max:60'],
        ]);

        $email = Str::lower(trim($data['email']));
        $subscriber = Subscriber::firstOrNew(['email' => $email]);

        // Same answer for every case, so the form never reveals who is subscribed.
        if ($subscriber->exists && $subscriber->isActive()) {
            return response()->json(['ok' => true], 201);
        }

        $subscriber->fill([
            'locale' => app()->getLocale(),
            'source' => $data['source'] ?? $subscriber->source,
            'ip' => $request->ip(),
            'unsubscribed_at' => null,
            'confirmed_at' => null,
        ]);
        $subscriber->token = Str::random(48);
        $subscriber->save();

        try {
            Mail::to($subscriber->email)->locale($subscriber->locale)->send(new ConfirmSubscription($subscriber));
        } catch (\Throwable $e) {
            Log::error('Confirmation mail failed: '.$e->getMessage());
        }

        return response()->json(['ok' => true], 201);
    }

    public function confirm(string $token): RedirectResponse
    {
        $subscriber = Subscriber::where('token', $token)->first();
        if (! $subscriber) {
            return $this->toFrontend('invalid');
        }

        if ($subscriber->confirmed_at === null || $subscriber->unsubscribed_at !== null) {
            $subscriber->forceFill(['confirmed_at' => now(), 'unsubscribed_at' => null])->save();
        }

        return $this->toFrontend('confirmed', $subscriber->locale);
    }

    public function unsubscribe(string $token): RedirectResponse
    {
        $subscriber = Subscriber::where('token', $token)->first();
        if (! $subscriber) {
            return $this->toFrontend('invalid');
        }

        $subscriber->forceFill(['unsubscribed_at' => $subscriber->unsubscribed_at ?? now()])->save();

        return $this->toFrontend('unsubscribed', $subscriber->locale);
    }

    private function toFrontend(string $status, ?string $locale = null): RedirectResponse
    {
        $locale = Locale::normalize($locale ?? app()->getLocale());

        return redirect()->away(config('site.frontend_url').Locale::prefix($locale).'/subscription?status='.$status);
    }
}
