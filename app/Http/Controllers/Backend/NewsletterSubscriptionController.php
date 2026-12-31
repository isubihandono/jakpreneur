<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Backend\BackendController;
use App\Jobs\SendNewsletterSubscriptionConfirmation;
use App\Models\NewsletterSubscription;

class NewsletterSubscriptionController extends BackendController
{
    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $data = $request->validate(['email'=>'required|email']);
        $existingSubscription = NewsletterSubscription::withTrashed()->whereEmail($data['email'])->first();

        if ($existingSubscription) {
            if ($existingSubscription->trashed()) {
                $existingSubscription->restore();
                SendNewsletterSubscriptionConfirmation::dispatch($existingSubscription);
            }
        } else {
            $subscription = NewsletterSubscription::create(['email'=>$data['email']]);
            SendNewsletterSubscriptionConfirmation::dispatch($subscription);
        }

        return $this->redirectResponse($request, trans('newsletter_subscription.subscribe', ['email' => $data['email']]));

        // return redirect()->back()
        //     ->with(config('newsletter_subscription.session_message_key'), trans('newsletter_subscription.subscribe', ['email' => $data['email']]));
    }

    /**
     * @param $hash
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($hash, Request $request)
    {
        $subscription = app('subscription-code-generator')->decode($hash);
        if ($subscription) $subscription->delete();

        // return $this->redirectResponse($request, trans('riverskies::newsletter_subscription.unsubscribe', ['email' => $subscription->email]));
        return redirect(url('/unsubscribe-me'));

        // return redirect()->back()
        //     ->with(config('newsletter_subscription.session_message_key'), trans('riverskies::newsletter_subscription.unsubscribe', ['email' => $subscription->email]));
    }
}
