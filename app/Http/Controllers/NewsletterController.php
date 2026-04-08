<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterConfirmation;
use App\Mail\NewsletterUnsubscribe;

class NewsletterController extends Controller
{
    /**
     * Subscribe to newsletter.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
            'name' => 'nullable|string|max:255'
        ]);

        $newsletter = Newsletter::create([
            'email' => $request->email,
            'name' => $request->name,
            'status' => false, // Inactive until confirmation
            'token' => Str::random(60)
        ]);

        // Send confirmation email
        Mail::to($newsletter->email)->send(new NewsletterConfirmation($newsletter));

        return back()->with('success', 'Veuillez confirmer votre inscription via l\'email que nous venons de vous envoyer.');
    }

    /**
     * Confirm newsletter subscription.
     *
     * @param  \App\Models\Newsletter  $newsletter
     * @return \Illuminate\Http\RedirectResponse
     */
    public function confirm(Newsletter $newsletter)
    {
        $newsletter->update(['status' => true]);

        return redirect()->route('home')->with('success', 'Votre inscription à la newsletter a été confirmée avec succès !');
    }

    /**
     * Unsubscribe from newsletter.
     *
     * @param  \App\Models\Newsletter  $newsletter
     * @return \Illuminate\Http\RedirectResponse
     */
    public function unsubscribe(Newsletter $newsletter)
    {
        $newsletter->delete();

        return redirect()->route('home')->with('success', 'Vous avez été désinscrit de notre newsletter.');
    }

    /**
     * Show unsubscribe form.
     *
     * @param  \App\Models\Newsletter  $newsletter
     * @return \Illuminate\Http\Response
     */
    public function showUnsubscribe(Newsletter $newsletter)
    {
        return view('newsletter.unsubscribe', compact('newsletter'));
    }

    /**
     * Send newsletter to all active subscribers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendNewsletter(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $subscribers = Newsletter::active()->get();
        $sentCount = 0;

        foreach ($subscribers as $subscriber) {
            Mail::to($subscriber->email)->send(new \App\Mail\NewsletterSend($request->subject, $request->content));
            $sentCount++;
        }

        return back()->with('success', "Newsletter envoyée à {$sentCount} abonnés.");
    }

    /**
     * Display newsletter management page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $subscribers = Newsletter::latest()->paginate(20);
        $activeCount = Newsletter::active()->count();
        $totalCount = Newsletter::count();

        return view('admin.newsletter', compact('subscribers', 'activeCount', 'totalCount'));
    }

    /**
     * Delete a subscriber.
     *
     * @param  \App\Models\Newsletter  $newsletter
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();

        return back()->with('success', 'Abonné supprimé avec succès.');
    }
}
