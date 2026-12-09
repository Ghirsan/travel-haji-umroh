<?php

namespace App\Livewire\Jamaah;

use App\Actions\Travel\SubmitPaymentProofAction;
use App\Enums\PaymentType;
use App\Models\Booking;
use App\Models\Pilgrim;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts::app')]
#[Title('Portal Jamaah — Ibadah & Pembayaran')]
class Dashboard extends Component
{
    use WithFileUploads;

    public bool $showPaymentModal = false;

    public ?int $selectedBookingId = null;

    public int $paymentAmount = 5000000;

    public string $paymentType = 'dp';

    public string $bankName = 'Bank Syariah Indonesia (BSI)';

    public string $senderName = '';

    public string $paymentNotes = '';

    /** @var TemporaryUploadedFile|null */
    public $proofFile = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->senderName = $user !== null ? $user->name : '';
    }

    public function openPaymentModal(int $bookingId): void
    {
        $booking = Booking::query()
            ->where('user_id', Auth::id())
            ->findOrFail($bookingId);

        $this->selectedBookingId = $booking->id;
        $this->paymentAmount = $booking->paid_amount < $booking->dp_required
            ? max(100000, $booking->dp_required - $booking->paid_amount)
            : max(100000, $booking->remainingAmount());
        $this->paymentType = $booking->paid_amount < $booking->dp_required
            ? PaymentType::Dp->value
            : ($this->paymentAmount >= $booking->remainingAmount() ? PaymentType::Full->value : PaymentType::Installment->value);
        $user = Auth::user();
        $this->senderName = $user !== null ? $user->name : '';
        $this->paymentNotes = '';
        $this->proofFile = null;
        $this->showPaymentModal = true;
    }

    public function submitPayment(SubmitPaymentProofAction $submitAction): void
    {
        $this->validate([
            'selectedBookingId' => ['required', 'integer'],
            'paymentAmount' => ['required', 'integer', 'min:100000'],
            'paymentType' => ['required', 'in:dp,installment,full'],
            'bankName' => ['required', 'string', 'max:120'],
            'senderName' => ['required', 'string', 'max:120'],
            'proofFile' => ['nullable', 'image', 'max:4096'],
            'paymentNotes' => ['nullable', 'string', 'max:300'],
        ]);

        $booking = Booking::query()
            ->where('user_id', Auth::id())
            ->findOrFail((int) $this->selectedBookingId);

        $submitAction->execute(
            booking: $booking,
            amount: $this->paymentAmount,
            type: PaymentType::from($this->paymentType),
            bankName: $this->bankName,
            senderName: $this->senderName,
            proofFile: $this->proofFile,
            notes: $this->paymentNotes ?: null,
        );

        $this->showPaymentModal = false;
        Flux::toast(variant: 'success', text: 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }

    public function toggleDocument(int $pilgrimId, string $docKey): void
    {
        $pilgrim = Pilgrim::query()
            ->whereHas('booking', fn ($q) => $q->where('user_id', Auth::id()))
            ->findOrFail($pilgrimId);

        if (! array_key_exists($docKey, Pilgrim::documentLabels())) {
            return;
        }

        $checklist = $pilgrim->document_checklist;
        $checklist[$docKey] = ! ($checklist[$docKey] ?? false);

        $pilgrim->update([
            'document_checklist' => $checklist,
        ]);

        Flux::toast(variant: 'success', text: 'Checklist dokumen jamaah diperbarui.');
    }

    public function render(): View
    {
        $bookings = Booking::query()
            ->with(['departure.package', 'pilgrims', 'payments'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.jamaah.dashboard', [
            'bookings' => $bookings,
            'documentLabels' => Pilgrim::documentLabels(),
            'paymentTypes' => PaymentType::cases(),
        ]);
    }
}
