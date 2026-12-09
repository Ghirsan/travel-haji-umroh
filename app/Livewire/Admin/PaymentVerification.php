<?php

namespace App\Livewire\Admin;

use App\Actions\Travel\VerifyPaymentAction;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Verifikasi Pembayaran Jamaah')]
class PaymentVerification extends Component
{
    #[Url]
    public string $statusFilter = 'pending';

    public ?int $previewPaymentId = null;

    public bool $showPreviewModal = false;

    public function previewPayment(int $paymentId): void
    {
        $this->previewPaymentId = $paymentId;
        $this->showPreviewModal = true;
    }

    public function approve(int $paymentId, VerifyPaymentAction $verifyPayment): void
    {
        $verifier = Auth::user();
        if ($verifier === null) {
            return;
        }

        $payment = Payment::query()->findOrFail($paymentId);
        $verifyPayment->approve($payment, $verifier);

        $this->showPreviewModal = false;
        Flux::toast(variant: 'success', text: 'Pembayaran berhasil diverifikasi & saldo booking diperbarui.');
    }

    public function reject(int $paymentId, VerifyPaymentAction $verifyPayment): void
    {
        $verifier = Auth::user();
        if ($verifier === null) {
            return;
        }

        $payment = Payment::query()->findOrFail($paymentId);
        $verifyPayment->reject($payment, $verifier, 'Bukti transfer tidak sesuai atau belum masuk mutasi.');

        $this->showPreviewModal = false;
        Flux::toast(variant: 'warning', text: 'Pembayaran ditolak.');
    }

    public function render(): View
    {
        $query = Payment::query()
            ->with(['booking.user', 'booking.departure.package', 'booking.agentProfile.user'])
            ->latest();

        if (filled($this->statusFilter) && PaymentStatus::tryFrom($this->statusFilter) !== null) {
            $query->where('status', $this->statusFilter);
        }

        $previewPayment = $this->previewPaymentId
            ? Payment::query()->with(['booking.user', 'booking.departure.package'])->find($this->previewPaymentId)
            : null;

        return view('livewire.admin.payment-verification', [
            'payments' => $query->get(),
            'previewPayment' => $previewPayment,
            'pendingCount' => Payment::query()->where('status', PaymentStatus::Pending)->count(),
        ]);
    }
}
