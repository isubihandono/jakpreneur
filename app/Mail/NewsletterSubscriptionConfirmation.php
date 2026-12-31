<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\NewsletterSubscription;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewsletterSubscriptionConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @var NewsletterSubscription
     */
    public $subscription;

    /**
     * Create a new message instance.
     *
     * @param NewsletterSubscription $subscription
     */
    public function __construct(NewsletterSubscription $subscription)
    {
        $this->subscription = $subscription;
        $this->subject('[Jakpreneur] Terimakasih telah berlangganan Newsletter Jakpreneur!');
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return config('newsletter_subscription.mail') == 'markdown'
            ? $this->markdown('emails.newsletter-subscription-confirmation')
            : $this->view('emails.newsletter-subscription-confirmation');
    }
}
