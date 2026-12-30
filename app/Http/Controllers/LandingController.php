<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryConfirmation;
use App\Mail\ContactInquiryNotification;
use App\Models\ContactInquiry;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function home(): View
    {
        return view('landing.home', [
            'modules' => config('nexvearo.modules'),
            'nvidiaStack' => config('nexvearo.nvidia_stack'),
            'perspectives' => config('nexvearo.perspectives'),
            'faqs' => config('nexvearo.faqs'),
            'briefings' => config('nexvearo.briefings'),
        ]);
    }

    public function platform(): View
    {
        return view('landing.platform', [
            'modules' => config('nexvearo.modules'),
        ]);
    }

    public function nvidiaShowcase(): View
    {
        return view('landing.nvidia-showcase', [
            'nvidiaStack' => config('nexvearo.nvidia_stack'),
        ]);
    }

    public function pricing(): View
    {
        return view('landing.pricing', [
            'plans' => config('nexvearo.pricing'),
            'faqs' => config('nexvearo.faqs'),
        ]);
    }

    public function about(): View
    {
        return view('landing.about', [
            'company' => config('nexvearo.company'),
            'offices' => config('nexvearo.offices'),
        ]);
    }

    public function contact(): View
    {
        return view('landing.contact', [
            'offices' => config('nexvearo.offices'),
        ]);
    }

    public function storeContact(Request $request, TurnstileService $turnstile): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'work_email' => ['required', 'email', 'max:160'],
            'company_name' => ['required', 'string', 'max:160'],
            'role_title' => ['nullable', 'string', 'max:120'],
            'gpu_fleet_size' => ['nullable', 'string', 'max:60'],
            'inquiry_type' => ['required', 'in:demo,enterprise,showcase,support,general'],
            'preferred_office' => ['required', 'in:global,usa,sl'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        if (!$turnstile->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return back()
                ->withInput()
                ->withErrors(['cf-turnstile-response' => 'Please complete the security verification check.']);
        }

        $inquiry = ContactInquiry::create($validated);

        try {
            $adminEmail = config('mail.from.address');
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new ContactInquiryNotification($inquiry));
            }
            Mail::to($inquiry->work_email)->send(new ContactInquiryConfirmation($inquiry));
        } catch (\Throwable $e) {
            Log::warning('SMTP contact notification failed: ' . $e->getMessage(), [
                'inquiry_id' => $inquiry->id,
            ]);
        }

        return redirect()
            ->to(route('contact') . '#contact-form')
            ->with('status', 'Thank you, ' . $validated['full_name'] . '. Your inquiry has been received by the Nexvearo team. We will respond within one business day.');
    }

    public function privacy(): View
    {
        return view('landing.legal-privacy', [
            'company' => config('nexvearo.company'),
            'offices' => config('nexvearo.offices'),
        ]);
    }

    public function terms(): View
    {
        return view('landing.legal-terms', [
            'company' => config('nexvearo.company'),
            'offices' => config('nexvearo.offices'),
        ]);
    }

    public function consolePreview(): View
    {
        return view('landing.console-preview', [
            'modules' => config('nexvearo.modules'),
        ]);
    }
}
