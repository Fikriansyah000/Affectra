<?php

namespace Database\Seeders;

use App\Models\AffectiveMapping;
use App\Models\ChatLog;
use App\Models\SessionAsesmen;
use App\Models\SessionStudent;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChatLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $session1 = SessionAsesmen::where('topik', 'Fotosintesis')->first();

        // ── Andi Saputra — Completed session with chat ───
        $andi = User::where('name', 'Andi Saputra')->first();

        // Mark as started & completed
        SessionStudent::where('session_id', $session1->id)
            ->where('student_id', $andi->id)
            ->update([
                'started_at' => now()->subHours(3),
                'completed_at' => now()->subHours(3)->addMinutes(18),
            ]);

        $andiChats = [
            ['sender' => 'bot', 'message' => 'Hai Andi! 👋 Saya Affectra, teman belajarmu. Hari ini kita bahas tentang Fotosintesis ya. Gimana kabarmu hari ini?', 'stage' => 'pembuka', 'stage_number' => 1],
            ['sender' => 'user', 'message' => 'Halo Affectra! Baik nih, tadi baru belajar fotosintesis di kelas.', 'stage' => 'pembuka', 'stage_number' => 1],
            ['sender' => 'bot', 'message' => 'Wah seru! Coba ceritain dong, apa aja yang kamu ingat dari pelajaran tadi tentang fotosintesis?', 'stage' => 'recall', 'stage_number' => 2],
            ['sender' => 'user', 'message' => 'Jadi fotosintesis itu proses tanaman membuat makanan sendiri pakai cahaya matahari, air, dan CO2. Hasilnya glukosa dan oksigen.', 'stage' => 'recall', 'stage_number' => 2],
            ['sender' => 'bot', 'message' => 'Bagus banget! Kamu ingat dengan detail. Nah, waktu belajar tadi, gimana perasaanmu? Ada bagian yang bikin kamu penasaran atau malah bingung?', 'stage' => 'refleksi', 'stage_number' => 3],
            ['sender' => 'user', 'message' => 'Awalnya agak bingung soal reaksi kimianya, tapi setelah Bu Guru jelasin pakai animasi, jadi lebih paham dan malah penasaran sama prosesnya.', 'stage' => 'refleksi', 'stage_number' => 3],
            ['sender' => 'bot', 'message' => 'Keren! Rasa penasaran itu tandanya kamu mulai menghargai proses belajar. Menurutmu, seberapa penting fotosintesis ini buat kehidupan kita sehari-hari?', 'stage' => 'afektif', 'stage_number' => 4],
            ['sender' => 'user', 'message' => 'Saya jadi paham kenapa fotosintesis penting buat kehidupan kita sehari-hari. Tanpa fotosintesis, nggak ada oksigen dan nggak ada makanan.', 'stage' => 'afektif', 'stage_number' => 4],
            ['sender' => 'bot', 'message' => 'Wah refleksi yang mendalam! Terima kasih sudah berbagi, Andi. Sesi kita selesai. Semangat belajar ya! 🌟', 'stage' => 'penutup', 'stage_number' => 6],
        ];

        foreach ($andiChats as $chat) {
            ChatLog::create(array_merge($chat, [
                'student_id' => $andi->id,
                'session_id' => $session1->id,
            ]));
        }

        // Create affective mapping for Andi
        AffectiveMapping::create([
            'student_id' => $andi->id,
            'session_id' => $session1->id,
            'level' => 'responding',
            'confidence' => 'tinggi',
            'summary' => 'Siswa menunjukkan partisipasi aktif dalam diskusi dan mampu menghubungkan materi fotosintesis dengan kehidupan sehari-hari.',
            'evidence' => '"Saya jadi paham kenapa fotosintesis penting buat kehidupan kita sehari-hari. Tanpa fotosintesis, nggak ada oksigen dan nggak ada makanan."',
        ]);

        // ── Budi Pratama — Completed ─────────────────
        $budi = User::where('name', 'Budi Pratama')->first();

        SessionStudent::where('session_id', $session1->id)
            ->where('student_id', $budi->id)
            ->update([
                'started_at' => now()->subHours(2),
                'completed_at' => now()->subHours(2)->addMinutes(22),
            ]);

        AffectiveMapping::create([
            'student_id' => $budi->id,
            'session_id' => $session1->id,
            'level' => 'valuing',
            'confidence' => 'tinggi',
            'summary' => 'Siswa menunjukkan penghargaan terhadap nilai-nilai yang terkandung dalam materi dan mampu mengintegrasikan dengan pandangan personal.',
            'evidence' => '"Setelah belajar fotosintesis, saya jadi lebih menghargai pohon-pohon di sekitar rumah. Mungkin saya harus ikut kegiatan menanam pohon."',
        ]);

        // ── Fitri Ningsih — Completed ────────────────
        $fitri = User::where('name', 'Fitri Ningsih')->first();

        SessionStudent::where('session_id', $session1->id)
            ->where('student_id', $fitri->id)
            ->update([
                'started_at' => now()->subHours(4),
                'completed_at' => now()->subHours(4)->addMinutes(15),
            ]);

        AffectiveMapping::create([
            'student_id' => $fitri->id,
            'session_id' => $session1->id,
            'level' => 'receiving',
            'confidence' => 'sedang',
            'summary' => 'Siswa menunjukkan penerimaan terhadap materi namun belum menunjukkan respons aktif secara mendalam.',
            'evidence' => '"Ya, saya memperhatikan penjelasan guru tentang fotosintesis."',
        ]);

        // ── Gina Lestari — Completed ─────────────────
        $gina = User::where('name', 'Gina Lestari')->first();

        SessionStudent::where('session_id', $session1->id)
            ->where('student_id', $gina->id)
            ->update([
                'started_at' => now()->subHours(1),
                'completed_at' => now()->subHours(1)->addMinutes(20),
            ]);

        AffectiveMapping::create([
            'student_id' => $gina->id,
            'session_id' => $session1->id,
            'level' => 'responding',
            'confidence' => 'sedang',
            'summary' => 'Siswa memberikan tanggapan aktif dan menunjukkan ketertarikan terhadap materi.',
            'evidence' => '"Saya suka eksperimen fotosintesis, apalagi pas praktikum. Jadi lebih mudah dimengerti."',
        ]);
    }
}
