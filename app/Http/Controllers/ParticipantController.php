<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\Participant;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ParticipantController extends Controller
{
    // Daftar peserta per mentor dengan filter status
    public function index(Mentor $mentor)
    {
        $participants = Participant::where('mentor_id', $mentor->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil filter dari query string, default 'semua'
        $filter = request()->query('filter', 'semua');
        $today = Carbon::today();

        if($filter !== 'semua') {
            $participants = $participants->filter(function($p) use ($filter, $today){
                $start = Carbon::parse($p->start_date);
                $end = Carbon::parse($p->end_date);

                if($filter === 'belum_mulai' && $today->lt($start)) return true;
                if($filter === 'aktif' && $today->between($start, $end)) return true;
                if($filter === 'selesai' && $today->gt($end)) return true;

                return false;
            });
        }

        return view('participants.index', compact('mentor','participants','filter'));
    }

    // Form tambah peserta
    public function create(Mentor $mentor)
    {
        return view('participants.create', compact('mentor'));
    }

    // Simpan peserta
    public function store(Request $request, Mentor $mentor)
    {
        $data = $request->validate([
            'type' => ['required','in:Mahasiswa,Siswa'], // ✅ Tambah validasi
            'name' => ['required','string','max:120'],
            'email' => ['required','email','unique:participants,email'],
            'gender' => ['required','in:Laki-laki,Perempuan'],
            'start_date' => ['required','date'],
            'end_date' => ['required','date','after_or_equal:start_date'],
            'school_or_university' => ['required','string','max:150'],
        ]);

        $data['mentor_id'] = $mentor->id;

        Participant::create($data);

        return redirect()->route('mentor.participants', $mentor->id)
            ->with('success','Peserta berhasil ditambahkan.');
    }

    // Form edit peserta
    public function edit(Mentor $mentor, Participant $participant)
    {
        return view('participants.edit', compact('mentor','participant'));
    }

    // Update peserta
    public function update(Request $request, Mentor $mentor, Participant $participant)
    {
        $data = $request->validate([
            'type' => ['required','in:Mahasiswa,Siswa'], // ✅ Tambah validasi
            'name' => ['required','string','max:120'],
            'email' => ['required','email','unique:participants,email,'.$participant->id],
            'gender' => ['required','in:Laki-laki,Perempuan'],
            'start_date' => ['required','date'],
            'end_date' => ['required','date','after_or_equal:start_date'],
            'school_or_university' => ['required','string','max:150'],
        ]);

        $participant->update($data);

        return redirect()->route('mentor.participants', $mentor->id)
            ->with('success','Peserta berhasil diperbarui.');
    }

    // Hapus peserta
    public function destroy(Mentor $mentor, Participant $participant)
    {
        $participant->delete();

        return redirect()->route('mentor.participants', $mentor->id)
            ->with('success','Peserta berhasil dihapus.');
    }
}
