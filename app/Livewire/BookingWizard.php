<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Rule;

class BookingWizard extends Component
{
    public int $step = 1;
    public int $totalSteps = 4;

    // Step 1: Pilih Kendaraan
    public string $selectedCar = '';
    public string $carName = '';
    public int $carPrice = 0;

    // Step 2: Detail Sewa
    #[Rule('required|date|after_or_equal:today')]
    public string $startDate = '';

    #[Rule('required|date|after:startDate')]
    public string $endDate = '';

    public string $pickupLocation = '';
    public string $withDriver = '0';
    public string $notes = '';

    public int $totalDays = 0;
    public int $totalPrice = 0;

    // Step 3: Data Penyewa
    #[Rule('required|min:3')]
    public string $fullName = '';

    #[Rule('required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10')]
    public string $phone = '';

    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|min:16|max:16')]
    public string $idNumber = ''; // NIK

    // Step 4: Pembayaran
    public string $paymentMethod = 'transfer';

    // Armada data
    public array $cars = [];

    public function mount(): void
    {
        $this->cars = [
            ['id' => 'alphard',  'name' => 'Toyota Alphard',  'category' => 'MPV Premium', 'seat' => 7, 'price' => 850000, 'icon' => '🚐', 'features' => ['AC Dual Zone', 'Sunroof', 'Premium Audio'], 'available' => true],
            ['id' => 'crv',      'name' => 'Honda CR-V',      'category' => 'SUV',         'seat' => 5, 'price' => 450000, 'icon' => '🚙', 'features' => ['Turbo', 'Panoramic', 'Honda Sensing'], 'available' => true],
            ['id' => 'innova',   'name' => 'Toyota Innova',   'category' => 'MPV',         'seat' => 7, 'price' => 380000, 'icon' => '🚌', 'features' => ['Diesel', 'Captain Seat', 'Rear AC'], 'available' => true],
            ['id' => 'ertiga',   'name' => 'Suzuki Ertiga',   'category' => 'MPV',         'seat' => 7, 'price' => 280000, 'icon' => '🚐', 'features' => ['Hybrid', 'Android Auto', 'Cruise'], 'available' => true],
            ['id' => 'brio',     'name' => 'Honda Brio',      'category' => 'City Car',    'seat' => 4, 'price' => 180000, 'icon' => '🚗', 'features' => ['Irit BBM', 'Bluetooth', 'USB Port'], 'available' => true],
            ['id' => 'fortuner', 'name' => 'Toyota Fortuner', 'category' => 'SUV',         'seat' => 7, 'price' => 700000, 'icon' => '🚙', 'features' => ['4WD', 'Leather Seat', 'Power Gate'], 'available' => false],
        ];
    }

    public function selectCar(string $carId): void
    {
        $car = collect($this->cars)->firstWhere('id', $carId);
        if ($car && $car['available']) {
            $this->selectedCar = $carId;
            $this->carName     = $car['name'];
            $this->carPrice    = $car['price'];
        }
    }

    public function updatedStartDate(): void { $this->calculateTotal(); }
    public function updatedEndDate(): void   { $this->calculateTotal(); }
    public function updatedWithDriver(): void { $this->calculateTotal(); }

    private function calculateTotal(): void
    {
        if ($this->startDate && $this->endDate) {
            $start = \Carbon\Carbon::parse($this->startDate);
            $end   = \Carbon\Carbon::parse($this->endDate);
            $this->totalDays  = max(1, $start->diffInDays($end));
            $driverFee        = $this->withDriver === '1' ? 200000 : 0;
            $this->totalPrice = ($this->carPrice + $driverFee) * $this->totalDays;
        }
    }

    public function nextStep(): void
    {
        $this->validateStep();
        if ($this->step < $this->totalSteps) {
            $this->step++;
        }
    }

    public function prevStep(): void
    {
        if ($this->step > 1) $this->step--;
    }

    public function goToStep(int $s): void
    {
        if ($s < $this->step) $this->step = $s;
    }

    private function validateStep(): void
    {
        match ($this->step) {
            1 => $this->validate(['selectedCar' => 'required'], ['selectedCar.required' => 'Silakan pilih kendaraan.']),
            2 => $this->validate([
                'startDate'       => 'required|date|after_or_equal:today',
                'endDate'         => 'required|date|after:startDate',
                'pickupLocation'  => 'required',
            ], [
                'startDate.required'      => 'Tanggal mulai wajib diisi.',
                'endDate.required'        => 'Tanggal selesai wajib diisi.',
                'endDate.after'           => 'Tanggal selesai harus setelah tanggal mulai.',
                'pickupLocation.required' => 'Lokasi penjemputan wajib dipilih.',
            ]),
            3 => $this->validate([
                'fullName' => 'required|min:3',
                'phone'    => 'required|min:10',
                'email'    => 'required|email',
                'idNumber' => 'required|digits:16',
            ], [
                'fullName.required' => 'Nama lengkap wajib diisi.',
                'phone.required'    => 'Nomor WhatsApp wajib diisi.',
                'email.required'    => 'Email wajib diisi.',
                'idNumber.digits'   => 'NIK harus 16 digit.',
            ]),
            default => null,
        };
    }

    public function submitBooking(): void
    {
        // In real app: save to database, send notifications, etc.
        $bookingCode = 'DRV-' . strtoupper(substr(uniqid(), -6));

        $this->dispatch('toast', [
            'type'  => 'success',
            'title' => 'Pesanan Berhasil! 🎉',
            'msg'   => "Kode booking Anda: {$bookingCode}. Cek WhatsApp untuk konfirmasi.",
        ]);

        $this->step = 4; // Go to success
    }

    public function render()
    {
        return view('livewire.booking-wizard');
    }
}
