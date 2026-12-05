<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactClick;
use App\Models\Page;
use App\Models\PageContact;
use App\Models\PageView;
use App\Support\ShareCard;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    /**
     * The public plain page at /p/{slug}. The server records the view
     * before rendering the page.
     */
    public function show(string $slug): View
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        PageView::create(['page_id' => $page->id, 'viewed_at' => now()]);

        return view('pages.public', [
            'page' => $page,
            'views' => PageView::where('page_id', $page->id)->count(),
            'clicks' => ContactClick::where('page_id', $page->id)->count(),
        ]);
    }

    /**
     * Contact button: record the click, then open the mailto link.
     */
    public function contact(string $slug): RedirectResponse
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        ContactClick::create(['page_id' => $page->id, 'clicked_at' => now()]);

        return redirect('mailto:'.$page->contact);
    }

    /**
     * The 1200x630 share image for this page, generated from its headline.
     */
    public function shareCard(string $slug): Response
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return response(ShareCard::png($page), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Contact form: store the message so the owner's dashboard counts it,
     * then send the visitor back to the page.
     */
    public function message(Request $request, string $slug): RedirectResponse
    {
        $page = Page::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $contact = PageContact::create([
            'page_id' => $page->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);

        if ($page->owner?->email) {
            Mail::to($page->owner->email)
                ->send(new ContactMessageReceived($page, $contact));
        }

        return redirect()->route('page.public', $page->slug)
            ->with('status', 'Message sent.');
    }
}
