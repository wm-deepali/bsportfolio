<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\Page;
use Illuminate\Http\Request;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Event;
use Illuminate\Support\Facades\Http;
use App\Models\CallbackEnquiry;
use App\Models\ServiceEnquiry;
use App\Models\ContactEnquiry;
use App\Models\EventEnquiry;

class FrontController extends Controller
{
    public function home(Request $request)
    {

        $services = Service::where('status', 1)
            ->where('show_home', 1)
            ->latest()
            ->take(6)
            ->get();

        return view('front-pages.home', compact('services'));
    }


    public function about(Request $request)
    {
        return view('front-pages.about-us');
    }


    public function gallery(Request $request)
    {
        return view('front-pages.gallery');
    }

    public function blogs(Request $request)
    {
        $blogs = Blog::where('status', 1)
            ->latest()
            ->paginate(9);

        return view('front-pages.blogs', compact('blogs'));
    }

    public function blogDetails($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $recentBlogs = Blog::where('status', 1)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        return view('front-pages.blog-details', compact('blog', 'recentBlogs'));
    }


    public function faq(Request $request)
    {
        $faqs = Faq::where('status', 1)->latest()->get();
        return view('front-pages.faq', compact('faqs'));
    }



    public function contact(Request $request)
    {
        return view('front-pages.contact-us');
    }



    public function dynamicPage($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('front-pages.dynamic-page', compact('page'));
    }


    public function events(Request $request)
    {
        $events = Event::where('status', 1)
            ->orderBy('event_date', 'desc')
            ->get();

        return view('front-pages.events', compact('events'));
    }

    public function fdInvestmentCalculator(Request $request)
    {
        return view('front-pages.fd-investment-calculator');
    }

    public function sipCalculator(Request $request)
    {
        return view('front-pages.sip-calculator');
    }

    public function services(Request $request)
    {
        $services = Service::where('status', 1)
            ->latest()
            ->get();

        return view('front-pages.services', compact('services'));
    }

    public function serviceDetails(Request $request, $slug)
    {
        $service = Service::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $otherServices = Service::where('status', 1)
            // ->where('id', '!=', $service->id)
            ->latest()
            ->get();

        return view('front-pages.service-details', compact('service', 'otherServices'));
    }

    public function callbackEnquiry(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits_between:10,15',
            'g-recaptcha-response' => 'required',
        ];

        if ($request->form_type == 'popup') {

            $rules['country'] = 'nullable|string|max:100';
            $rules['state'] = 'nullable|string|max:100';
            $rules['city'] = 'nullable|string|max:100';
            $rules['message'] = 'nullable|string|max:1000';
        }

        $request->validate($rules);

        // Verify Captcha
        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->get('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        $captcha = $response->json();

        if (!isset($captcha['success']) || !$captcha['success']) {

            return back()
                ->withErrors([
                    'g-recaptcha-response' => 'Captcha verification failed.'
                ])
                ->withInput();
        }

        CallbackEnquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'message' => $request->message,
            'form_type' => $request->form_type,
        ]);

        return back()->with(
            'success',
            'Thank you! We will contact you soon.'
        );
    }

    public function serviceEnquiry(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits_between:10,15',
            'message' => 'nullable|string|max:1000',
            'g-recaptcha-response' => 'required',
        ]);

        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->get('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        $captcha = $response->json();

        if (!isset($captcha['success']) || !$captcha['success']) {

            return back()
                ->withErrors([
                    'g-recaptcha-response' => 'Captcha verification failed.'
                ])
                ->withInput();
        }

        ServiceEnquiry::create([
            'service_id' => $request->service_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Thank you! Your enquiry has been submitted successfully.'
            );
    }


    public function contactEnquiry(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits_between:10,15',

            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',

            'message' => 'nullable|string|max:1000',

            'g-recaptcha-response' => 'required',
        ]);

        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->get('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        $captcha = $response->json();

        if (!isset($captcha['success']) || !$captcha['success']) {

            return back()
                ->withErrors([
                    'g-recaptcha-response' => 'Captcha verification failed.'
                ])
                ->withInput();
        }

        if ($request->filled('event_id')) {

            EventEnquiry::create([
                'event_id' => $request->event_id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'message' => $request->message,
            ]);

        } else {

            ContactEnquiry::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'message' => $request->message,
            ]);

        }


        return back()->with(
            'success',
            'Thank you! We will contact you shortly.'
        );
    }

}