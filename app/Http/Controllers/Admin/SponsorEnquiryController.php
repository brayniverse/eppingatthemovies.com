<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\PresentsPublishingWorkflow;
use App\Enums\SponsorEnquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\SponsorEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SponsorEnquiryController extends Controller
{
    use PresentsPublishingWorkflow;

    /**
     * List enquiries, new ones by default, oldest first so none are left waiting.
     */
    public function index(Request $request): Response
    {
        $status = $request->validate(['status' => ['nullable', Rule::enum(SponsorEnquiryStatus::class)]])['status'] ?? SponsorEnquiryStatus::New->value;

        $enquiries = SponsorEnquiry::query()
            ->where('status', $status)
            ->when($status === SponsorEnquiryStatus::New->value, fn ($query) => $query->oldest(), fn ($query) => $query->latest('updated_at'))
            ->paginate(25)
            ->withQueryString()
            ->through(fn (SponsorEnquiry $enquiry) => [
                'id' => $enquiry->id,
                'name' => $enquiry->name,
                'email' => $enquiry->email,
                'organisation' => $enquiry->organisation,
                'created_at' => $this->displayTime($enquiry->created_at, 'j M Y'),
            ]);

        return Inertia::render('admin/sponsor-enquiries/index', [
            'enquiries' => $enquiries,
            'status' => $status,
            'statuses' => $this->statusOptions(),
        ]);
    }

    /**
     * Show an enquiry with the enquirer's details.
     */
    public function show(SponsorEnquiry $enquiry): Response
    {
        return Inertia::render('admin/sponsor-enquiries/show', [
            'enquiry' => [
                'id' => $enquiry->id,
                'status' => $enquiry->status,
                'status_label' => $enquiry->status->label(),
                'name' => $enquiry->name,
                'email' => $enquiry->email,
                'organisation' => $enquiry->organisation,
                'phone' => $enquiry->phone,
                'message' => $enquiry->message,
                'notes' => $enquiry->notes,
                'created_at' => $this->displayTime($enquiry->created_at),
                'closed_at' => $this->displayTime($enquiry->closed_at),
            ],
            'statuses' => $this->statusOptions(),
            'retentionMonths' => SponsorEnquiry::CLOSED_RETENTION_MONTHS,
        ]);
    }

    /**
     * Update the status and internal notes. Closing starts the retention clock; reopening stops it.
     */
    public function update(Request $request, SponsorEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(SponsorEnquiryStatus::class)],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $status = SponsorEnquiryStatus::from($validated['status']);

        $enquiry->update([
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
            'closed_at' => match (true) {
                $status !== SponsorEnquiryStatus::Closed => null,
                $enquiry->status === SponsorEnquiryStatus::Closed => $enquiry->closed_at,
                default => now(),
            },
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Enquiry updated.')]);

        return to_route('admin.sponsor-enquiries.show', $enquiry);
    }

    /**
     * Delete the enquiry, for spam or when someone asks for their details to be removed.
     */
    public function destroy(SponsorEnquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Enquiry deleted.')]);

        return to_route('admin.sponsor-enquiries.index');
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function statusOptions(): array
    {
        return array_map(fn (SponsorEnquiryStatus $status) => ['value' => $status->value, 'label' => $status->label()], SponsorEnquiryStatus::cases());
    }
}
