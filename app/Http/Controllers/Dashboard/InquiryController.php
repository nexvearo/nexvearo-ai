<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactInquiry::query();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return view('dashboard.inquiries.index', [
            'inquiries' => $query->latest()->paginate(15)->withQueryString(),
            'counts' => [
                'all' => ContactInquiry::count(),
                'new' => ContactInquiry::where('status', 'new')->count(),
                'contacted' => ContactInquiry::where('status', 'contacted')->count(),
                'qualified' => ContactInquiry::where('status', 'qualified')->count(),
            ],
        ]);
    }

    public function updateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'contacted', 'qualified', 'closed'])],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        ActivityLogger::log('inquiry.updated', "Updated inquiry from {$inquiry->company_name} to {$validated['status']}.", $inquiry);

        return back()->with('status', "Inquiry from {$inquiry->full_name} updated to " . ucfirst($validated['status']) . '.');
    }
}
