<?php

namespace App\Console\Commands;

use App\Mail\ConfirmSubscription;
use App\Mail\ContactReceived;
use App\Mail\PostAnnouncement;
use App\Mail\StudioLetter;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use App\Support\Letter;
use Illuminate\Console\Command;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class MailSample extends Command
{
    protected $signature = 'mail:sample {kind : letter, confirm, post or contact} {--to= : send it to this address} {--file= : or write the HTML here} {--locale=ru} {--post= : slug of the news post}';

    protected $description = 'Send a sample of a site letter to one address, or save it as an HTML file. Nothing is written to the database';

    public function handle(): int
    {
        app()->setLocale($this->option('locale'));
        $letter = $this->letter($this->argument('kind'));
        if (! $letter) {
            $this->error('Unknown kind of letter, or there is no news post yet.');

            return self::FAILURE;
        }

        if ($file = $this->option('file')) {
            File::put($file, $letter->locale($this->option('locale'))->render());
            $this->info("Saved to $file");
        }

        if ($to = $this->option('to')) {
            Mail::to($to)->locale($this->option('locale'))->sendNow($letter);
            $this->info("Sent to $to");
        }

        return self::SUCCESS;
    }

    private function letter(string $kind): ?Mailable
    {
        $locale = $this->option('locale');
        // Not saved: the links of a sample lead to the "this link no longer works" page.
        $subscriber = new Subscriber(['email' => 'sample@example.com', 'locale' => $locale, 'token' => 'sample']);
        $slug = $this->option('post');
        $post = Post::query()->when($slug, fn ($q) => $q->where('slug', $slug))->latest('published_at')->first();

        return match ($kind) {
            'letter' => new StudioLetter(
                title: __('mail.sample.title'),
                paragraphs: [__('mail.sample.text'), __('mail.sample.more')],
                kicker: __('mail.sample.kicker'),
                button: __('mail.sample.button'),
                url: Letter::site('/news'),
            ),
            'confirm' => new ConfirmSubscription($subscriber),
            'post' => $post ? new PostAnnouncement($post, $subscriber) : null,
            'contact' => new ContactReceived(new ContactMessage([
                'name' => 'Alex', 'email' => 'alex@example.com', 'topic' => 'press', 'locale' => 'en',
                'message' => "Hi! We would like to write about your games.\nCould you send us a press kit?",
            ])),
            default => null,
        };
    }
}
