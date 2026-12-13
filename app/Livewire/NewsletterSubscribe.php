<?php

namespace App\Livewire;

use App\Models\NewsletterSubscriber;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class NewsletterSubscribe extends Component
{
    public string $email = '';

    public string $feedback = '';

    public bool $isSuccess = false;

    public function subscribe(): void
    {
        $this->feedback = '';
        $this->isSuccess = false;

        $validated = $this->validate(
            ['email' => 'required|email:rfc,strict|max:255'],
            [
                'email.required' => 'ইমেইল ঠিকানা লিখুন।',
                'email.email' => 'সঠিক ইমেইল ঠিকানা দিন।',
                'email.max' => 'ইমেইল ঠিকানা খুব দীর্ঘ।',
            ]
        );

        $existing = NewsletterSubscriber::where('email', $validated['email'])->first();

        if ($existing) {
            if ($existing->is_active && ! $existing->unsubscribed_at) {
                $this->feedback = 'আপনি ইতিমধ্যে সাবস্ক্রাইব করেছেন।';
                $this->isSuccess = true;

                return;
            }

            $existing->update(['is_active' => true, 'unsubscribed_at' => null]);
            $this->email = '';
            $this->feedback = 'আপনার সাবস্ক্রিপশন পুনরুদ্ধার করা হয়েছে।';
            $this->isSuccess = true;

            return;
        }

        NewsletterSubscriber::create([
            'email' => $validated['email'],
            'channel' => 'email',
            'is_active' => true,
        ]);

        $this->email = '';
        $this->feedback = 'সাবস্ক্রিপশন সফল! ধন্যবাদ।';
        $this->isSuccess = true;
    }

    public function render(): View
    {
        return view('livewire.newsletter-subscribe');
    }
}
