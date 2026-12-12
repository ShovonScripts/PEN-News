<?php

namespace App\Console\Commands;

use App\Mail\WeeklyDigest;
use App\Models\Article;
use App\Models\NewsletterSubscriber;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendWeeklyDigest extends Command
{
    protected $signature = 'newsletter:send-digest {--dry-run : Render and report without sending}';

    protected $description = 'Email the weekly digest of top published articles to active newsletter subscribers';

    public function handle(): int
    {
        $weekStart = now()->subWeek();

        $articles = Article::where('status', 'published')
            ->where('published_at', '>=', $weekStart)
            ->with(['category'])
            ->withCount('pageViews')
            ->orderByDesc('page_views_count')
            ->take(10)
            ->get();

        if ($articles->isEmpty()) {
            $this->warn('No published articles in the last week — nothing to send.');

            return self::SUCCESS;
        }

        $subscribers = NewsletterSubscriber::active()
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->cursor();
        $sent = $failed = 0;

        foreach ($subscribers as $subscriber) {
            if ($this->option('dry-run')) {
                $this->line("would send to {$subscriber->email}");
                $sent++;

                continue;
            }

            try {
                Mail::to($subscriber->email)->queue(
                    new WeeklyDigest($articles, $subscriber, $weekStart)
                );
                $sent++;
            } catch (\Throwable $e) {
                report($e);
                $failed++;
            }
        }

        $this->info("Digest queued for {$sent} subscriber(s)".($failed ? ", {$failed} failed" : '').'.');

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
