<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use Exception;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    /**
     * Memeriksa kuota grooming pada tanggal tertentu.
     * Menggunakan lockForUpdate() untuk mencegah race condition.
     */
    public function hasGroomingSlot(string $date): bool
    {
        $maxQuota = 5;

        // Wrap in transaction for DB locking to be effective
        return DB::transaction(function () use ($date, $maxQuota) {
            $bookedCount = Reservation::where('service_type', 'grooming')
                ->whereDate('scheduled_date', $date)
                ->whereIn('status', ['confirmed', 'completed', 'ongoing'])
                ->lockForUpdate()
                ->count();

            return $bookedCount < $maxQuota;
        });
    }

    /**
     * Memeriksa apakah kamar tersedia pada rentang tanggal tertentu.
     * Rumus Overlap: (StartA <= EndB) AND (EndA >= StartB)
     */
    public function isRoomAvailable(int $roomId, string $checkIn, string $checkOut): bool
    {
        return !Reservation::where('room_id', $roomId)
            ->whereIn('status', ['pending', 'confirmed', 'ongoing']) // Added pending so it accurately counts unconfirmed too
            ->where(function ($query) use ($checkIn, $checkOut) {
                // If they check out before or exactly when the new checks in, no overlap.
                $query->where('check_in_at', '<', $checkOut)
                      ->where('check_out_at', '>', $checkIn);
            })
            ->exists();
    }

    /**
     * Memproses reservasi baru dengan validasi ulang di dalam transaksi.
     *
     * @param array $data Data reservasi (pet_id, service_type, dll.)
     * @return Reservation
     * @throws Exception
     */
    public function createBooking(array $data): Reservation
    {
        return DB::transaction(function () use ($data) {
            
            // Re-verify availability based on service type
            if ($data['service_type'] === 'grooming') {
                if (!$this->hasGroomingSlot($data['scheduled_date'])) {
                    throw new Exception('Maaf, kuota grooming untuk tanggal ini sudah penuh. Silakan pilih tanggal lain.');
                }
            } elseif ($data['service_type'] === 'hotel') {
                if (!$this->isRoomAvailable($data['room_id'], $data['check_in_at'], $data['check_out_at'])) {
                    throw new Exception('Maaf, kamar tersebut sudah dipesan pada tanggal yang dipilih. Silakan pilih kamar atau tanggal lain.');
                }
            } else {
                throw new Exception('Invalid service type.');
            }

            // Dapatkan customer_id dari pet_id agar relasi customer ke reservation terhubung
            $pet = \App\Models\Pet::findOrFail($data['pet_id']);
            $data['customer_id'] = $pet->customer_id;
            
            // Set status to pending initially
            if (!isset($data['status'])) {
                $data['status'] = 'pending';
            }

            // Buat record reservasi
            $reservation = Reservation::create($data);

            return $reservation;
        });
    }
}
