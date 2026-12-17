<?php

namespace App\Jobs;

use App\Mail\PostAnnouncement;
use App\Models\Post;
use App\Models\Subscriber;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendPostToSubscribers implements ShouldQueue
{
    use Queueable;

    public function __construct(public Post $post) {}

    public function handle(): void
    {
        Subscriber::active()->chunkById(100, function ($subscribers) {
            foreach ($subscribers as $subscriber) {
                Mail::to($subscriber->email)
                    ->locale($subscriber->locale)
                    ->queue(new PostAnnouncement($this->post, $subscriber));
            }
        });

        $this->post->forceFill(['notified_at' => now()])->save();
    }
}
