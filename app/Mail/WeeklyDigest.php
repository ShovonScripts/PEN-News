<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class WeeklyDigest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Article>  $articles
     */
    public function __construct(
        public Collection $articles,
        public NewsletterSubscriber $subscriber,
        public Carbon $weekStart,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'সাপ্তাহিক নিউজলেটার ডাইজেস্ট',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.weekly-digest',
            with: [
                'unsubscribeUrl' => URL::signedRoute('newsletter.unsubscribe', ['subscriber' => $this->subscriber->id]),
            ],
        );
    }
}
