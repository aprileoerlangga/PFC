<?php

namespace App\Http\Controllers;

use App\Events\LapakSent;
use App\Models\Lapak;
use App\Models\Member;
use App\Models\Pendaftaran;
use App\Models\StrikeList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PendaftaranController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {

            Pendaftaran::where('id_pendaftaran_perlombaan', $request->id)
                ->delete();
            Lapak::where('id_pendaftaran_perlombaan', $request->id)
                ->delete();

            DB::commit();
            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function daftar(Request $request)
    {
        // Check if this is a "tanpa peserta" request
        if ($request->has('tanpa_peserta') && $request->tanpa_peserta) {
            return $this->daftarTanpaPeserta($request);
        }

        // Handle simpan tanpa peserta action
        if ($request->has('action') && $request->action === 'simpan_tanpa_peserta') {
            return $this->simpanPendaftaranTanpaPeserta($request);
        }

        // Handle update tanpa peserta action
        if ($request->has('action') && $request->action === 'update_tanpa_peserta') {
            return $this->updateTanpaPeserta($request);
        }

        DB::beginTransaction();
        try {
        $lapakNotRandom = Lapak::NOT_LAPAK_RANDOM;
        $maxLapak = Lapak::JUMLAH_LAPAK;
        $count_lapak = Lapak::whereHas('get_list_Pendaftaran', function ($query) use ($request) {
            $query->where('id_perlombaan', $request->id_event);
        })->count();
        $count_lapak = $count_lapak + count($lapakNotRandom);

            // --- INI LOGIKA PENTING UNTUK MEMBLOKIR ---

            // Pengecekan untuk pendaftaran Individu
            if ($request->tipe_pendaftaran == Pendaftaran::TIPE_PENDAFTARAN['Individu']) {
            if ($count_lapak >= $maxLapak) {
                DB::rollBack(); // Batalkan transaksi
                return response()->json([
                    'status' => 400, // Status error
                    'message' => 'Lapak sudah penuh. Pendaftaran tidak dapat dilanjutkan.',
                    'lapak_status' => 'penuh' // Penanda untuk frontend
                ], 400);
            }
        }

            // Pengecekan untuk pendaftaran Tim
            if ($request->tipe_pendaftaran == Pendaftaran::TIPE_PENDAFTARAN['Tim']) {
            $jumlah_peserta_baru = array_sum($request->jumlah_anggota);
            if (($count_lapak + $jumlah_peserta_baru) > $maxLapak) {
                DB::rollBack(); // Batalkan transaksi
                return response()->json([
                    'status' => 400, // Status error
                    'message' => 'Jumlah anggota yang didaftarkan melebihi sisa kuota lapak.',
                    'lapak_status' => 'penuh' // Penanda untuk frontend
                ], 400);
            }
        }

            // Jika lolos dari pengecekan di atas, maka proses penyimpanan dijalankan
            $member = Member::where('id_member', $request->id_member)
            ->orWhere('no_telpon', $request->id_member)
            ->first();

            if ($member && $member->jenis_member != Member::JENIS_MEMBER['kusus']) {
                // Check if member is already registered in this event
                $existingRegistration = Pendaftaran::where('id_member', $member->id_member)
                    ->where('id_perlombaan', $request->id_event)
                    ->exists();

                if ($existingRegistration) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 400,
                        'message' => 'Member ini sudah terdaftar di event yang sama',
                    ], 400);
                }

                $request->merge(['id_member' => $member->id_member]);
                if ($request->tipe_pendaftaran == Pendaftaran::TIPE_PENDAFTARAN['Individu']) {

                    // simpan pendaftaran
                    $pendaftaranModel = new Pendaftaran();
                    $pendaftaranModel->id_perlombaan = $request->id_event;
                    $pendaftaranModel->id_member = $request->id_member;
                    $pendaftaranModel->tipe = $request->tipe_pendaftaran;
                    $pendaftaranModel->jumlah_stik_pancing = 1;
                    $pendaftaranModel->jumlah_kelompok = 0;
                    $pendaftaranModel->status_pendaftaran = 1;
                    $pendaftaranModel->tanggal_pendaftaran = $request->tanggal_pendaftaran . ' ' . date('H:i:s');
                    $pendaftaranModel->no_pendaftaran = $request->no_pendaftaran;
                    $pendaftaranModel->save();

                    // simpan lapak
                    $penentuanLapakModel = new Lapak();
                    $penentuanLapakModel->id_pendaftaran_perlombaan = $pendaftaranModel->id_pendaftaran_perlombaan;
                    $penentuanLapakModel->no_lapak  = null;
                    $penentuanLapakModel->no_kelompok  = 0;
                    $penentuanLapakModel->status_lapak  = Lapak::STATUS_LAPAK['non_vip'];
                    $penentuanLapakModel->tanggal_undian = null;
                    $penentuanLapakModel->save();
                } else {

                    // simpan pendaftaran
                    $pendaftaranModel = new Pendaftaran();
                    $pendaftaranModel->id_perlombaan = $request->id_event;
                    $pendaftaranModel->id_member = $request->id_member;
                    $pendaftaranModel->tipe = $request->tipe_pendaftaran;
                    $pendaftaranModel->jumlah_stik_pancing = array_sum($request->jumlah_anggota);
                    $pendaftaranModel->jumlah_kelompok = $request->jumlah_kelompok;
                    $pendaftaranModel->status_pendaftaran = 1;
                    $pendaftaranModel->tanggal_pendaftaran = $request->tanggal_pendaftaran . ' ' . date('H:i:s');
                    $pendaftaranModel->no_pendaftaran = $request->no_pendaftaran;
                    $pendaftaranModel->save();

                    // simpan lapak
                    $array_jumlah_anggota = $request->jumlah_anggota;
                    foreach ($array_jumlah_anggota as $key => $value) {
                        for ($i = 1; $i <= (int) $value; $i++) {
                            $penentuanLapakModel = new Lapak();
                            $penentuanLapakModel->id_pendaftaran_perlombaan = $pendaftaranModel->id_pendaftaran_perlombaan;
                            $penentuanLapakModel->no_lapak = null;
                            $penentuanLapakModel->no_kelompok = $key + 1;
                            $penentuanLapakModel->status_lapak  = Lapak::STATUS_LAPAK['non_vip'];
                            $penentuanLapakModel->tanggal_undian = null;
                            $penentuanLapakModel->save();
                        }
                    }
                }
            } else {

                if (in_array($request->no_lapak, $lapakNotRandom)) {
                    return response()->json([
                        'status' => 400,
                        'message' => "No Lapak {$request->no_lapak} tidak bisa ditempati",
                    ]);
                }

                $lapakModel = Lapak::whereHas('get_list_Pendaftaran', function ($query) use ($request) {
                    $query->where('id_perlombaan', $request->id_event);
                })->where('no_lapak', $request->no_lapak)
                    ->first();

                if ($lapakModel) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Lapak sudah ditempati',
                    ]);
                }

                if (!$member) {

                    $member = Member::where('nama_member', 'ilike', "{$request->nama_member}")
                        ->where('jenis_member', Member::JENIS_MEMBER['kusus'])
                        ->where('status', Member::STATUS_MEMBER['aktif'])
                        ->first();

                    if ($member) {

                        $pendaftaran = Pendaftaran::where('id_member', $member->id_member)
                            ->where('id_perlombaan', $request->id_event)
                            ->first();

                        if ($pendaftaran) {
                            return response()->json([
                                'status' => 400,
                                'message' => 'Member sudah terdaftar',
                            ]);
                        }

                        $request->merge(['id_member' => $member->id_member]);
                    }
                }

                if (!$member) {
                    $memberModel = new Member();
                    $memberModel->id_member = $request->id_member;
                    $memberModel->nama_member = $request->nama_member;
                    $memberModel->no_telpon = 0;
                    // $memberModel->jenis_member = Member::JENIS_MEMBER['biasa']; // Set as regular member
                    $memberModel->status = Member::STATUS_MEMBER['aktif'];
                    $memberModel->tanggal_input =  date('Y-m-d H:i:s');
                    $memberModel->save();
                    $request->merge(['id_member' => $memberModel->id_member]);
                }

                // simpan pendaftaran
                $pendaftaranModel = new Pendaftaran();
                $pendaftaranModel->id_perlombaan = $request->id_event;
                $pendaftaranModel->id_member = $request->id_member;
                $pendaftaranModel->tipe = 1;
                $pendaftaranModel->jumlah_stik_pancing = 1;
                $pendaftaranModel->jumlah_kelompok = 0;
                $pendaftaranModel->status_pendaftaran = 1;
                $pendaftaranModel->tanggal_pendaftaran = $request->tanggal_pendaftaran . ' ' . date('H:i:s');
                $pendaftaranModel->no_pendaftaran = $request->no_pendaftaran;
                $pendaftaranModel->save();

                // simpan lapak
                $penentuanLapakModel = new Lapak();
                $penentuanLapakModel->id_pendaftaran_perlombaan = $pendaftaranModel->id_pendaftaran_perlombaan;
                $penentuanLapakModel->no_lapak  = $request->no_lapak;
                $penentuanLapakModel->no_kelompok  = 0;
                $penentuanLapakModel->status_lapak  = Lapak::STATUS_LAPAK['vip'];
                $penentuanLapakModel->tanggal_undian = date('Y-m-d H:i:s');
                $penentuanLapakModel->save();

                event(new LapakSent('Lapak'));
            }

            DB::commit();

            // Respons ini hanya akan dikirim jika pendaftaran BERHASIL
            return response()->json([
            'status' => 200,
            'message' => 'Berhasil',
            'lapak_status' => 'tersedia' // Jika berhasil, lapak pasti tersedia
        ]);
        } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json([
            'status' => 400,
            'message' => $e->getMessage(),
        ], 400);
    }
}

    public function getPendaftaranMember(Request $request)
    {
        try {
            $pendaftaran = Pendaftaran::with('getLisNoLapak', 'getMember')
                ->where('id_member', $request->id_member)
                ->where('id_perlombaan', $request->id_event)
                ->first();

            return response()->json([
                'status' => 200,
                'message' => 'Member ditemukan',
                'data' => $pendaftaran
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 400,
                'message' => 'Error ' . $e->getMessage() . ' Line ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Handle registration without participants
     */
    private function daftarTanpaPeserta(Request $request)
    {
        DB::beginTransaction();
        try {
            $idEvent = $request->id_event;
            $jumlahAnggota = (int) $request->jumlah_anggota;

            if (empty($idEvent) || $jumlahAnggota < 1) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Data event atau jumlah anggota tidak valid',
                ]);
            }

            // Check available lapaks
            $lapakNotRandom = Lapak::NOT_LAPAK_RANDOM;
            $maxLapak = Lapak::JUMLAH_LAPAK;
            $count_lapak = Lapak::whereHas('get_list_Pendaftaran', function ($query) use ($request) {
                $query->where('id_perlombaan', $request->id_event);
            })->count();
            $count_lapak = $count_lapak + count($lapakNotRandom);

            if ($count_lapak + $jumlahAnggota > $maxLapak) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Lapak sudah tidak tersedia untuk jumlah anggota yang diminta.',
                ]);
            }

            // Get available lapak numbers
            $occupiedLapaks = Lapak::whereHas('get_list_Pendaftaran', function ($query) use ($request) {
                $query->where('id_perlombaan', $request->id_event);
            })->pluck('no_lapak')->toArray();

            $allLapaks = range(1, $maxLapak);
            $availableLapaks = array_diff($allLapaks, $occupiedLapaks, $lapakNotRandom);

            if (count($availableLapaks) < $jumlahAnggota) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Lapak tersedia tidak mencukupi.',
                ]);
            }

            // Randomly select lapaks
            $selectedLapaks = array_rand(array_flip($availableLapaks), $jumlahAnggota);
            if ($jumlahAnggota == 1) {
                $selectedLapaks = [$selectedLapaks];
            }

            // Create a temporary member for "tanpa peserta" registration
            $tempMember = new Member();
            $tempMember->id_member = 'TEMP_' . time() . '_' . rand(1000, 9999);
            $tempMember->nama_member = 'Peserta Tanpa Data';
            $tempMember->no_telpon = '';
            $tempMember->jenis_member = Member::JENIS_MEMBER['biasa']; // Set as regular member, not VIP
            $tempMember->status = Member::STATUS_MEMBER['aktif']; // Active status
            $tempMember->tanggal_input = now();
            $tempMember->save();

            // Create pendaftaran
            $pendaftaranModel = new Pendaftaran();
            $pendaftaranModel->id_perlombaan = $idEvent;
            $pendaftaranModel->id_member = $tempMember->id_member;
            $pendaftaranModel->tipe = count($selectedLapaks) > 1 ? Pendaftaran::TIPE_PENDAFTARAN['Tim'] : Pendaftaran::TIPE_PENDAFTARAN['Individu'];
            $pendaftaranModel->jumlah_stik_pancing = count($selectedLapaks);
            $pendaftaranModel->jumlah_kelompok = count($selectedLapaks) > 1 ? 1 : 0;
            $pendaftaranModel->status_pendaftaran = 1;
            $pendaftaranModel->tanggal_pendaftaran = now();
            $pendaftaranModel->no_pendaftaran = 'TP' . str_pad(Pendaftaran::where('id_perlombaan', $idEvent)->count() + 1, 3, '0', STR_PAD_LEFT);
            $pendaftaranModel->save();

            // Create lapak entries with special status
            foreach ($selectedLapaks as $lapakNumber) {
                $lapakModel = new Lapak();
                $lapakModel->id_pendaftaran_perlombaan = $pendaftaranModel->id_pendaftaran_perlombaan;
                $lapakModel->no_lapak = $lapakNumber;
                $lapakModel->no_kelompok = count($selectedLapaks) > 1 ? 1 : 0;
                $lapakModel->status_lapak = Lapak::STATUS_LAPAK['tanpa_peserta']; // Status 3 = Tanpa Peserta
                $lapakModel->tanggal_undian = now();
                $lapakModel->save();
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil mendaftarkan lapak tanpa peserta di nomor: ' . implode(', ', $selectedLapaks),
                'data' => [
                    'lapak_numbers' => $selectedLapaks,
                    'pendaftaran_id' => $pendaftaranModel->id_pendaftaran_perlombaan,
                    'jumlah_anggota' => $jumlahAnggota
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error: ' . $e->getMessage() . ' Line: ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Save pendaftaran tanpa peserta with specific lapak numbers
     */
    public function simpanPendaftaranTanpaPeserta(Request $request)
    {
        DB::beginTransaction();
        try {
            $idEvent = $request->id_event;
            $lapakNumbers = $request->lapak_numbers;
            $namaPeserta = $request->nama_peserta;

            if (empty($idEvent) || empty($lapakNumbers) || !is_array($lapakNumbers)) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Data event atau nomor lapak tidak valid',
                ]);
            }

            $jumlahAnggota = count($lapakNumbers);

            // Validate that lapak numbers are still available
            $id_pendaftaran = Pendaftaran::where('id_perlombaan', $idEvent)
                ->pluck('id_pendaftaran_perlombaan');

            $occupiedLapaks = Lapak::whereIn('id_pendaftaran_perlombaan', $id_pendaftaran)
                ->where('no_lapak', '!=', null)
                ->pluck('no_lapak')->toArray();

            $notRandomLapak = Lapak::getNotRandomLapaks();
            $conflictLapaks = array_intersect($lapakNumbers, array_merge($occupiedLapaks, $notRandomLapak));

            if (!empty($conflictLapaks)) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Lapak nomor ' . implode(', ', $conflictLapaks) . ' sudah tidak tersedia',
                ]);
            }

            // Create member with proper name
            $memberName = $namaPeserta ? $namaPeserta : 'Peserta Tanpa Data';
            $tempMember = new Member();
            $tempMember->id_member = 'TP_' . time() . '_' . rand(1000, 9999);
            $tempMember->nama_member = $memberName;
            $tempMember->no_telpon = '';
            // $tempMember->jenis_member = Member::JENIS_MEMBER['biasa']; // Set as regular member, not VIP
            $tempMember->status = Member::STATUS_MEMBER['aktif']; // Active status
            $tempMember->tanggal_input = now();
            $tempMember->save();

            // Create pendaftaran
            $pendaftaranModel = new Pendaftaran();
            $pendaftaranModel->id_perlombaan = $idEvent;
            $pendaftaranModel->id_member = $tempMember->id_member;
            $pendaftaranModel->tipe = $jumlahAnggota > 1 ? Pendaftaran::TIPE_PENDAFTARAN['Tim'] : Pendaftaran::TIPE_PENDAFTARAN['Individu'];
            $pendaftaranModel->jumlah_stik_pancing = $jumlahAnggota;
            $pendaftaranModel->jumlah_kelompok = $jumlahAnggota > 1 ? 1 : 0;
            $pendaftaranModel->status_pendaftaran = 1;
            $pendaftaranModel->tanggal_pendaftaran = now();
            $pendaftaranModel->no_pendaftaran = Pendaftaran::where('id_perlombaan', $idEvent)->count() + 1;
            $pendaftaranModel->save();

            // Create lapak entries with special status
            foreach ($lapakNumbers as $lapakNumber) {
                $lapakModel = new Lapak();
                $lapakModel->id_pendaftaran_perlombaan = $pendaftaranModel->id_pendaftaran_perlombaan;
                $lapakModel->no_lapak = $lapakNumber;
                $lapakModel->no_kelompok = $jumlahAnggota > 1 ? 1 : 0;
                $lapakModel->status_lapak = Lapak::STATUS_LAPAK['tanpa_peserta']; // Status 3 = Tanpa Peserta
                $lapakModel->tanggal_undian = now();
                $lapakModel->save();

                event(new LapakSent('Lapak'));
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'Berhasil menyimpan pendaftaran tanpa peserta di lapak nomor: ' . implode(', ', $lapakNumbers),
                'data' => [
                    'lapak_numbers' => $lapakNumbers,
                    'pendaftaran_id' => $pendaftaranModel->id_pendaftaran_perlombaan,
                    'member_name' => $memberName,
                    'jumlah_anggota' => $jumlahAnggota
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error: ' . $e->getMessage() . ' Line: ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Update participant data
     */
    public function updateParticipantData(Request $request)
    {
        DB::beginTransaction();
        try {
            // Check if this is an update tanpa peserta request
            if ($request->has('action') && $request->action === 'update_tanpa_peserta') {
                return $this->updateTanpaPeserta($request);
            }

            // Handle other update actions here if needed
            return response()->json([
                'status' => 400,
                'message' => 'Action tidak dikenali',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error: ' . $e->getMessage() . ' Line: ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Update tanpa peserta data - Public method for complete edit
     */
    public function updateTanpaPeserta(Request $request)
    {
        DB::beginTransaction();
        try {
            // Log incoming request for debugging
            Log::info('updateTanpaPeserta Request:', $request->all());

            $idPendaftaran = $request->id_pendaftaran;
            $idEvent = $request->id_event;
            $idMember = $request->id_member;
            $idTanpaPeserta = $request->get('id_tanpa_peserta'); // Get the old member ID to be deleted
            $jumlahAnggota = $request->jumlah_anggota;
            $tanggalPendaftaran = $request->tanggal_pendaftaran;
            $statusPendaftaran = $request->status_pendaftaran;
            $lapakNumbers = $request->lapak_numbers ?? [];

            // Debug logging
            Log::info('Update Tanpa Peserta - Input Data:', [
                'id_pendaftaran' => $idPendaftaran,
                'id_member_baru' => $idMember,
                'id_tanpa_peserta_lama' => $idTanpaPeserta,
                'jumlah_anggota' => $jumlahAnggota
            ]);

            // Handle old format for backwards compatibility
            if ($request->has('selected_member_id') || $request->has('nama_manual') || $request->has('nama_peserta')) {
                return $this->updateTanpaPesertaOld($request);
            }

            // Set default values for optional fields
            $jumlahAnggota = $jumlahAnggota ?? 1;
            $tanggalPendaftaran = $tanggalPendaftaran ?? now()->format('Y-m-d H:i:s');
            $statusPendaftaran = $statusPendaftaran ?? 1;

            // Validate required fields (reduced validation for flexibility)
            if (empty($idPendaftaran) || empty($idMember)) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Data yang diperlukan tidak lengkap (ID Pendaftaran, Member)',
                ]);
            }

            // If id_event is not provided, try to get it from pendaftaran
            if (empty($idEvent)) {
                $pendaftaranCheck = Pendaftaran::where('id_pendaftaran_perlombaan', $idPendaftaran)->first();
                if ($pendaftaranCheck) {
                    $idEvent = $pendaftaranCheck->id_perlombaan;
                } else {
                    return response()->json([
                        'status' => 400,
                        'message' => 'ID Event tidak ditemukan',
                    ]);
                }
            }

            // Check if member exists
            $member = Member::where('id_member', $idMember)->first();
            if (!$member) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Member tidak ditemukan',
                ]);
            }

            // Check if this member is already registered in this event (excluding current pendaftaran)
            $existingRegistration = Pendaftaran::where('id_perlombaan', $idEvent)
                ->where('id_member', $idMember)
                ->where('id_pendaftaran_perlombaan', '!=', $idPendaftaran)
                ->exists();

            if ($existingRegistration) {
                DB::rollBack();
                return response()->json([
                    'status' => 400,
                    'message' => 'Member ini sudah terdaftar di event yang sama',
                ]);
            }

            // Find the pendaftaran
            $pendaftaran = Pendaftaran::where('id_pendaftaran_perlombaan', $idPendaftaran)->first();

            if (!$pendaftaran) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Data pendaftaran tidak ditemukan',
                ]);
            }

            // Determine if this should be converted from "tanpa peserta" to "normal peserta"
            // Logic: If member has complete data (nama, proper id_member) and is not kusus type
            $shouldConvertToNormal = (
                $member->nama_member &&
                $member->nama_member !== 'Peserta Tanpa Data' &&
                $member->jenis_member != Member::JENIS_MEMBER['kusus']
            );

            // Update pendaftaran data
            $pendaftaran->id_member = $idMember;
            // Note: jumlah_anggota is tracked via jumlah_stik_pancing for teams
            if ($jumlahAnggota > 1) {
                $pendaftaran->jumlah_stik_pancing = $jumlahAnggota;
                $pendaftaran->tipe = 2; // Tim
            } else {
                $pendaftaran->jumlah_stik_pancing = 1;
                $pendaftaran->tipe = 1; // Individu
            }
            $pendaftaran->tanggal_pendaftaran = $tanggalPendaftaran;
            $pendaftaran->status_pendaftaran = $statusPendaftaran;

            // If converting to normal, also update member type if it was kusus
            if ($shouldConvertToNormal && $member->jenis_member == Member::JENIS_MEMBER['kusus']) {
                $member->jenis_member = Member::JENIS_MEMBER['biasa']; // Change to regular member
                $member->status = Member::STATUS_MEMBER['aktif']; // Activate member
                $member->save();
            }

            $pendaftaran->save();

            // PERBAIKAN: Update Strike List untuk menghindari kehilangan data
            if (!empty($idTanpaPeserta) && $idTanpaPeserta !== $idMember) {
                Log::info('Attempting to migrate strike list and update member: ' . $idTanpaPeserta);

                // First, migrate all strike list entries from old member to new member
                $migratedStrikeCount = StrikeList::where('id_member', $idTanpaPeserta)
                    ->update(['id_member' => $idMember]);

                Log::info('Migrated strike list entries:', [
                    'count' => $migratedStrikeCount,
                    'from_member' => $idTanpaPeserta,
                    'to_member' => $idMember
                ]);

                // Then handle member deletion/update
                $oldTanpaPesertaMember = Member::withTrashed()->where('id_member', $idTanpaPeserta)->first();

                if ($oldTanpaPesertaMember) {
                    Log::info('Found old member:', [
                        'id_member' => $oldTanpaPesertaMember->id_member,
                        'nama_member' => $oldTanpaPesertaMember->nama_member,
                        'jenis_member' => $oldTanpaPesertaMember->jenis_member ?? 'not set'
                    ]);

                    // Check if this old member is a temporary "tanpa peserta" member
                    $isTempMember = (
                        strpos($oldTanpaPesertaMember->id_member, 'TEMP_') === 0 ||
                        strpos($oldTanpaPesertaMember->id_member, 'TP_') === 0 ||
                        $oldTanpaPesertaMember->nama_member === 'Peserta Tanpa Data' ||
                        (isset($oldTanpaPesertaMember->jenis_member) && $oldTanpaPesertaMember->jenis_member == Member::JENIS_MEMBER['kusus']) ||
                        empty($oldTanpaPesertaMember->no_telpon) ||
                        $oldTanpaPesertaMember->no_telpon === '' ||
                        $oldTanpaPesertaMember->no_telpon === '0'
                    );

                    if ($isTempMember) {
                        // Check if this temp member is used in other pendaftarans
                        $otherPendaftarans = Pendaftaran::where('id_member', $idTanpaPeserta)
                            ->where('id_pendaftaran_perlombaan', '!=', $idPendaftaran)
                            ->exists();

                        // Only delete if not used elsewhere and no strike list remains
                        $remainingStrikeList = StrikeList::where('id_member', $idTanpaPeserta)->exists();

                        if (!$otherPendaftarans && !$remainingStrikeList) {
                            try {
                                $deleteResult = $oldTanpaPesertaMember->forceDelete();
                                Log::info('Successfully deleted old temp member: ' . $idTanpaPeserta);
                            } catch (\Exception $e) {
                                Log::error('Exception during member deletion: ' . $e->getMessage());
                                // Don't fail the update if deletion fails - just log it
                            }
                        } else {
                            Log::info('Cannot delete - member has other dependencies (pendaftarans: ' . 
                                     ($otherPendaftarans ? 'yes' : 'no') . ', strike list: ' . 
                                     ($remainingStrikeList ? 'yes' : 'no') . ')');
                        }
                    } else {
                        Log::info('Cannot delete - not identified as temporary member');
                    }
                } else {
                    Log::info('Old tanpa peserta member not found: ' . $idTanpaPeserta);
                }
            } else {
                Log::info('Skip member migration - same member ID or empty old ID');
            }


            // Update lapak numbers if provided
            if (!empty($lapakNumbers)) {
                // Delete existing lapak for this pendaftaran
                Lapak::where('id_pendaftaran_perlombaan', $idPendaftaran)->delete();

                // Determine lapak status based on conversion
                $lapakStatus = $shouldConvertToNormal ? 1 : 3; // 1 = Normal, 3 = Tanpa Peserta

                // Create new lapak entries
                foreach ($lapakNumbers as $lapakNumber) {
                    $lapakModel = new Lapak();
                    $lapakModel->id_pendaftaran_perlombaan = $idPendaftaran;
                    $lapakModel->no_lapak = $lapakNumber;
                    $lapakModel->status_lapak = $lapakStatus;
                    $lapakModel->tanggal_undian = now();
                    $lapakModel->save();
                }
            } else {
                // If no lapak numbers provided, still update existing lapaks status if converting
                if ($shouldConvertToNormal) {
                    Lapak::where('id_pendaftaran_perlombaan', $idPendaftaran)
                          ->update([
                              'status_lapak' => 1 // Convert from tanpa peserta to normal
                          ]);
                }
            }

            DB::commit();

            $statusMessage = $shouldConvertToNormal ?
                'Data berhasil diperbarui dan dikonversi menjadi peserta normal (data lengkap)' :
                'Data tanpa peserta berhasil diperbarui';

            return response()->json([
                'status' => 200,
                'message' => $statusMessage,
                'data' => [
                    'pendaftaran' => $pendaftaran,
                    'member' => $member,
                    'converted_to_normal' => $shouldConvertToNormal,
                    'lapak_count' => count($lapakNumbers),
                    'old_member_deleted' => !empty($idTanpaPeserta) && $idTanpaPeserta !== $idMember,
                    'debug_info' => [
                        'old_member_id' => $idTanpaPeserta,
                        'new_member_id' => $idMember,
                        'deletion_attempted' => !empty($idTanpaPeserta) && $idTanpaPeserta !== $idMember
                    ]
                ]
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => 'Error: ' . $e->getMessage() . ' Line: ' . $e->getLine(),
            ]);
        }
    }

    /**
     * Update tanpa peserta data - Old format for backwards compatibility
     */
    private function updateTanpaPesertaOld(Request $request)
    {
        $idPendaftaran = $request->id_pendaftaran;
        $selectedMemberId = $request->selected_member_id ?? null;
        $namaManual = $request->nama_manual ?? null;
        $updateType = $request->update_type ?? null;

        if (empty($idPendaftaran)) {
            return response()->json([
                'status' => 400,
                'message' => 'Data pendaftaran tidak valid',
            ]);
        }

        // Find the pendaftaran
        $pendaftaran = Pendaftaran::where('id_pendaftaran_perlombaan', $idPendaftaran)->first();

        if (!$pendaftaran) {
            return response()->json([
                'status' => 400,
                'message' => 'Data pendaftaran tidak ditemukan',
            ]);
        }

        // Verify this is a tanpa peserta entry
        $isTanpaPeserta = Lapak::where('id_pendaftaran_perlombaan', $idPendaftaran)
            ->where('status_lapak', 3)
            ->exists();

        if (!$isTanpaPeserta) {
            return response()->json([
                'status' => 400,
                'message' => 'Pendaftaran ini bukan pendaftaran tanpa peserta',
            ]);
        }

        if ($updateType === 'member' && !empty($selectedMemberId)) {
            // Update with existing member
            $existingMember = Member::where('id_member', $selectedMemberId)->first();

            if (!$existingMember) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Member yang dipilih tidak ditemukan',
                ]);
            }

            // Check if member is already registered in this event
            $existingRegistration = Pendaftaran::where('id_perlombaan', $pendaftaran->id_perlombaan)
                ->where('id_member', $selectedMemberId)
                ->where('id_pendaftaran_perlombaan', '!=', $idPendaftaran)
                ->exists();

            if ($existingRegistration) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Member ini sudah terdaftar di event yang sama',
                ]);
            }

            // Delete the old temporary member if it exists
            $oldTempMember = Member::where('id_member', $pendaftaran->id_member)
                ->where('jenis_member', Member::JENIS_MEMBER['kusus'])
                ->first();

            // Update pendaftaran to use existing member
            $pendaftaran->id_member = $selectedMemberId;
            $pendaftaran->save();

            // Delete old temp member
            if ($oldTempMember) {
                $oldTempMember->delete();
            }

            $responseMessage = 'Berhasil memperbarui pendaftaran tanpa peserta dengan member: ' . $existingMember->nama_member;
            $memberName = $existingMember->nama_member;

        } elseif ($updateType === 'manual' && !empty($namaManual)) {
            // Update with manual name
            $member = Member::where('id_member', $pendaftaran->id_member)->first();

            if ($member) {
                $member->nama_member = $namaManual;
                $member->save();

                $responseMessage = 'Berhasil memperbarui nama peserta tanpa peserta menjadi: ' . $namaManual;
                $memberName = $namaManual;
            } else {
                return response()->json([
                    'status' => 400,
                    'message' => 'Data member tidak ditemukan',
                ]);
            }
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'Data update tidak valid',
            ]);
        }

        DB::commit();

        return response()->json([
            'status' => 200,
            'message' => $responseMessage,
            'data' => [
                'member_name' => $memberName,
                'pendaftaran_id' => $idPendaftaran,
                'update_type' => $updateType
            ]
        ]);
    }
}
