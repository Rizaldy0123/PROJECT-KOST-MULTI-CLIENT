<?php

namespace App\Console\Commands;

use App\Models\Contract;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[\Illuminate\Console\Attributes\Signature('app:kirim-pengingat-masa-sewa')]
#[\Illuminate\Console\Attributes\Description('Mengirim pengingat masa sewa kepada penghuni melalui dashboard dan email')]
class KirimPengingatMasaSewa extends Command
{
    public function handle(): int
    {
        $tanggalPengingat = [
            30 => Carbon::today()->addDays(30)->toDateString(),
            7  => Carbon::today()->addDays(7)->toDateString(),
            1  => Carbon::today()->addDay()->toDateString(),
        ];

        $hariBerdasarkanTanggal = array_flip($tanggalPengingat);

        $contracts = Contract::with(['user.user'])
            ->where('status', 'aktif')
            ->whereIn('end_date', array_values($tanggalPengingat))
            ->get();

        $jumlahNotifikasi = 0;
        $jumlahEmailBerhasil = 0;
        $jumlahEmailGagal = 0;

        foreach ($contracts as $contract) {
            $clientUser = $contract->user;

            if (
                ! $clientUser ||
                $clientUser->role !== 'penghuni' ||
                ! $clientUser->is_active ||
                ! $clientUser->user
            ) {
                continue;
            }

            $user = $clientUser->user;

            $tanggalBerakhir = Carbon::parse($contract->end_date)
                ->toDateString();

            $sisaHari = $hariBerdasarkanTanggal[$tanggalBerakhir];

            $pesan = "Pengingat masa sewa kontrak #{$contract->id} "
                . "Anda akan berakhir dalam {$sisaHari} hari, "
                . "yaitu pada tanggal "
                . Carbon::parse($contract->end_date)->format('d-m-Y')
                . ". Silakan hubungi pengelola untuk informasi perpanjangan.";

            $sudahAda = Notification::withoutGlobalScopes()
                ->where('client_id', $contract->client_id)
                ->where('user_id', $user->id)
                ->where('tipe_notifikasi', 'kontrak')
                ->where('pesan', $pesan)
                ->exists();

            if ($sudahAda) {
                continue;
            }

            // Simpan notifikasi ke database
            Notification::create([
                'client_id' => $contract->client_id,
                'user_id' => $user->id,
                'tipe_notifikasi' => 'kontrak',
                'pesan' => $pesan,
                'status_baca' => 0,
            ]);

            $jumlahNotifikasi++;

            // Kirim email kepada penghuni
            if (! empty($user->email)) {
                try {
                    Mail::raw(
                        $pesan,
                        function ($message) use ($user, $sisaHari) {
                            $message->to($user->email)
                                ->subject(
                                    "Pengingat Masa Sewa KostWangi - H-{$sisaHari}"
                                );
                        }
                    );

                    $jumlahEmailBerhasil++;
                } catch (\Throwable $e) {
                    $jumlahEmailGagal++;

                    $this->error(
                        "Gagal mengirim email ke {$user->email}: "
                        . $e->getMessage()
                    );
                }
            } else {
                $jumlahEmailGagal++;

                $this->warn(
                    "Penghuni {$user->nama} belum memiliki alamat email."
                );
            }
        }

        $this->info(
            "Berhasil membuat {$jumlahNotifikasi} notifikasi pengingat masa sewa."
        );

        $this->info(
            "Email berhasil dikirim: {$jumlahEmailBerhasil}"
        );

        $this->info(
            "Email gagal dikirim: {$jumlahEmailGagal}"
        );

        return self::SUCCESS;
    }
}
