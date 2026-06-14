# Analisis Arsitektur dan Rancangan Sistem Web Asesmen Afektif

Dokumen ini menyajikan analisis arsitektur, rancangan sistem, dan implementasi teknis untuk aplikasi Web Asesmen Afektif berbasis Chatbot (**Affectra**). Penulisan dokumen ini disesuaikan dengan format penulisan karya ilmiah/paper (sub-bab 3.1.2, 3.1.3, dan 3.1.4) untuk memudahkan integrasi langsung.

---

## 3.1.2 Perancangan Sistem

Perancangan sistem ini mencakup pemodelan alur kerja sistem, pemodelan fungsionalitas melalui *use case diagram*, dan visualisasi arsitektur tingkat tinggi (*high-level architecture*) yang mengintegrasikan framework web dengan layanan kecerdasan buatan (*Artificial Intelligence*).

### A. Diagram Flow Secara Keseluruhan (Overall Flow Diagram)

Diagram alur berikut menggambarkan siklus hidup sistem secara keseluruhan, dimulai dari persiapan sesi asesmen oleh Guru hingga pemrosesan transkrip obrolan oleh *background worker* menggunakan API Gemini untuk menghasilkan tingkat afektif siswa berdasarkan Taksonomi Krathwohl.

```mermaid
flowchart TD
    %% Aktor & Persiapan Sesi
    Start([Mulai]) --> Login{Login Pengguna}
    Login -- Sebagai Guru --> CreateSession[Membuat Sesi Asesmen & Set Soal Panduan]
    CreateSession --> ActiveSession[Mengaktifkan Sesi Asesmen]
    
    %% Alur Siswa Masuk Sesi
    Login -- Sebagai Siswa --> StudentDashboard[Akses Dashboard Siswa]
    StudentDashboard --> CheckActive{Ada Sesi Aktif?}
    CheckActive -- Tidak --> StudentDashboard
    CheckActive -- Ya --> JoinSession[Memulai Sesi Obrolan Affectra]
    
    %% Loop Interaksi Chatbot
    JoinSession --> InitGreeting[Sistem Generate Greeting Awal Sesi 1]
    InitGreeting --> StudentInput[Siswa Mengirim Jawaban/Refleksi]
    
    StudentInput --> CheckTime{Waktu Habis / Klik Stop?}
    CheckTime -- Ya --> ForceEndSession[Sesi Ditutup Otomatis/Manual]
    CheckTime -- Tidak --> CheckBypass{Apakah Pertama Kali Jawab Sapaan?}
    
    %% Bypass Alur Awal
    CheckBypass -- Ya --> AutoTransition[Transisi Otomatis Ke Sesi 2: Recall]
    AutoTransition --> BotReply[Simpan Obrolan & Tampilkan Balasan Bot]
    
    %% Alur AI Chat
    CheckBypass -- No --> IngestPrompt[Membangun System Prompt + History Obrolan]
    IngestPrompt --> CallGeminiChat[Panggil Gemini API untuk Obrolan Chat]
    CallGeminiChat --> BotResponse[Menerima Balasan Bot & Status Selesai]
    BotResponse --> BotReply
    
    BotReply --> CheckSessionFinished{Apakah Bot Mengirim '[SESI_SELESAI]'?}
    CheckSessionFinished -- Tidak --> StudentInput
    CheckSessionFinished -- Ya --> NormalEndSession[Sesi Ditutup & Ditampilkan Rangkuman]
    
    %% Asynchronous Processing (Job Queue)
    NormalEndSession --> DispatchJob[Dispatch AnalyzeAffectiveJob ke Antrean/Queue]
    ForceEndSession --> DispatchJob
    
    DispatchJob --> QueueWorker[Queue Worker Membaca Job dari Database]
    QueueWorker --> IngestHistory[Ambil Seluruh Transkrip Obrolan + Konteks]
    IngestHistory --> CallGeminiAnalyze[Panggil Gemini API: Analisis Krathwohl dengan Schema JSON]
    CallGeminiAnalyze --> SaveResult[Simpan Tingkat Afektif & Bukti ke Database]
    SaveResult --> End([Selesai])
```

#### Penjelasan Diagram Alur:
1. **Fase Inisiasi**: Guru mempersiapkan bank pertanyaan asesmen (tahap refleksi dan afektif) serta mengaktifkan sesi asesmen untuk kelas tertentu.
2. **Fase Interaksi (Chat Loop)**: Siswa yang tergabung dalam kelas tersebut masuk ke halaman obrolan. Chatbot (Affectra) memulai dengan sapaan hangat (Tahap 1: Pembuka). Setiap pesan siswa akan dikirim ke server.
3. **Fase Logika AI**: Server memproses obrolan dengan mengirimkan riwayat pesan sebelumnya bersama *System Prompt* dinamis ke Gemini API.
4. **Fase Terminasi**: Sesi obrolan dapat berakhir dengan tiga cara: batas waktu 25 menit habis, siswa secara manual menekan tombol "Stop", atau chatbot mendeteksi data afektif sudah cukup mendalam dan secara otomatis menutup sesi dengan menyertakan tag `[SESI_SELESAI]`.
5. **Fase Analisis Latar Belakang**: Segera setelah sesi ditutup, sistem memasukkan pekerjaan analisis ke dalam antrean (*Laravel Queue*). Pekerjaan ini dijalankan secara asinkron agar tidak membebani performa aplikasi utama. AI akan memetakan transkrip obrolan siswa ke level Krathwohl dan menyimpan hasilnya secara terstruktur.

---

### B. Deskripsi Fungsionalitas Sistem (Use Case Diagram)

Pemodelan fungsionalitas sistem mendefinisikan interaksi antara aktor pengguna (Siswa dan Guru) dengan fitur-fitur yang disediakan oleh aplikasi.

```mermaid
usecaseDiagram
    actor Guru
    actor Siswa

    rectangle "Aplikasi Web Asesmen Afektif" {
        %% Sisi Guru
        Guru --> (Autentikasi Guru)
        Guru --> (Mengelola Bank Pertanyaan Asesmen)
        Guru --> (Mengelola Sesi Asesmen Kelas)
        Guru --> (Memantau Hasil Pemetaan Afektif Siswa)
        Guru --> (Melihat Transkrip Detil Chat Siswa)

        %% Sisi Siswa
        Siswa --> (Autentikasi Siswa)
        Siswa --> (Mengakses Dashboard Siswa)
        Siswa --> (Melakukan Obrolan Reflektif dengan Affectra)
        Siswa --> (Melihat Riwayat Asesmen Diri)
        
        %% Keterkaitan
        (Melakukan Obrolan Reflektif dengan Affectra) .> (Sinkronisasi Timer Sesi) : include
        (Mengelola Sesi Asesmen Kelas) .> (Mengelola Bank Pertanyaan Asesmen) : extend
    }
```

#### Penjelasan Fungsionalitas Aktor:
1. **Aktor Guru**:
   - **Autentikasi Guru**: Melakukan masuk (*login*) dan keluar (*logout*) ke portal pengajar.
   - **Mengelola Bank Pertanyaan**: Guru memiliki kontrol penuh untuk menambah, mengedit, menonaktifkan, dan menentukan urutan pertanyaan inspirasional untuk tahap refleksi dan afektif.
   - **Mengelola Sesi Asesmen**: Guru dapat membuat sesi asesmen berdasarkan topik, mata pelajaran, pertemuan ke-N, dan kelas sasaran, serta dapat mengaktifkan atau menonaktifkan sesi tersebut secara *real-time*.
   - **Memantau Hasil Pemetaan Afektif**: Guru dapat melihat rekapitulasi penilaian afektif siswa (level afektif, tingkat keyakinan analisis/*confidence*, dan ringkasan pembenaran).
   - **Melihat Transkrip Detil**: Membuka transkrip obrolan penuh antara siswa tertentu dengan Affectra untuk melihat bukti kutipan perilaku (*evidence*).

2. **Aktor Siswa**:
   - **Autentikasi Siswa**: Mengakses sistem menggunakan kredensial siswa.
   - **Mengakses Dashboard**: Melihat daftar sesi asesmen aktif yang ditugaskan kepada kelasnya serta riwayat sesi yang telah selesai dikerjakan.
   - **Melakukan Obrolan Reflektif**: Berinteraksi dengan chatbot Affectra menggunakan antarmuka percakapan yang responsif dengan dukungan sinkronisasi durasi waktu (*timer*) di sisi server dan klien secara berkala.
   - **Melihat Riwayat Asesmen**: Memeriksa daftar hasil partisipasi asesmen masa lalu.

---

### C. Diagram Arsitektur Tingkat Tinggi (High-Level Architecture Diagram)

Sistem dirancang dengan arsitektur berlapis (*layered architecture*) yang memisahkan antara antarmuka pengguna (*presentation layer*), logika aplikasi (*controller & routing*), layanan eksternal AI (*service layer*), dan pemrosesan latar belakang (*background job queue*).

```mermaid
graph TD
    subgraph Klien [Presentation Layer]
        UI[Blade Views + Tailwind CSS]
        Alpine[Alpine.JS: State & Timer]
        Axios[Fetch API / Beacon API]
    end

    subgraph Server [Application & Logic Layer]
        Router[Laravel Routing & Middleware]
        ChatController[ChatbotController]
        Queue[Laravel Database Queue]
        Job[AnalyzeAffectiveJob]
    end

    subgraph AI_Engine [Service Layer]
        Interface[AiServiceInterface]
        GeminiService[GeminiService]
        MockService[MockGeminiService]
    end

    subgraph Storage [Data Store Layer]
        DB[(Database SQLite)]
        Eloquent[Eloquent ORM Models]
    end

    subgraph Cloud [External API Layer]
        GeminiAPI[Google Gemini API v1beta]
    end

    %% Hubungan Aliran Data
    UI <--> Alpine
    Alpine -->|AJAX Send Chat & Sync Time| Axios
    Axios <-->|HTTP Request/Response| Router
    Router <--> ChatController
    
    ChatController <-->|Retrieve/Store Data| Eloquent
    ChatController -->|Dispatch Job| Queue
    Queue -->|Process Job| Job
    
    ChatController & Job -->|Use Contracts| Interface
    Interface <|-- GeminiService
    Interface <|-- MockService
    
    GeminiService <-->|HTTPS API Client| GeminiAPI
    Eloquent <--> DB
```

#### Penjelasan Struktur Hubungan:
*   **Presentation Layer**: Klien berinteraksi melalui antarmuka web HTML yang dirender oleh *Laravel Blade* dengan penataan gaya *Tailwind CSS*. Pustaka *Alpine.JS* mengelola *state* lokal seperti sinkronisasi *countdown timer* dan *typing indicator* obrolan. Transmisi data dilakukan secara asinkron menggunakan *Fetch API* (atau *Beacon API* saat pengguna menutup tab untuk memastikan sisa waktu tersimpan).
*   **Application & Logic Layer**: Menerima permintaan HTTP, menjalankan validasi data, memproteksi rute berdasarkan peran pengajar/siswa, serta mengelola jalannya sesi obrolan. Modul ini bertanggung jawab memasukkan pekerjaan analisis berat ke dalam *Queue Database*.
*   **Service Layer**: Menggunakan *design pattern* berbasis kontrak (*Interface*). `AiServiceInterface` bertindak sebagai abstraksi untuk memisahkan logika aplikasi dengan detail pemanggilan API. `GeminiService` mengimplementasikan API sesungguhnya, sedangkan `MockGeminiService` digunakan untuk keperluan pengujian lokal tanpa memakan kuota API.
*   **Data Store Layer**: SQLite digunakan untuk efisiensi penyimpanan lokal. Seluruh manipulasi data (membaca pertanyaan, mencatat transkrip *chat*, merekam hasil analisis) dilakukan melalui *Laravel Eloquent ORM*.

---

## 3.1.3 Pengembangan Sistem

Pengembangan sistem berfokus pada implementasi teknologi web modern yang andal serta pembagian tanggung jawab kode (*clean architecture*) menggunakan framework Laravel.

### A. Tumpukan Teknologi (Technology Stack)
Aplikasi dikembangkan menggunakan kombinasi teknologi berikut:
1.  **Framework Backend (Laravel 11.x / PHP 8.2+)**: Digunakan sebagai fondasi utama sistem. Laravel menangani urusan autentikasi pengguna, manajemen basis data, *routing*, pembagian peran (*middleware*), serta manajemen antrean (*Queue DB*).
2.  **State Management Frontend (Alpine.JS v3.x)**: Framework Javascript deklaratif yang ringan untuk memperkaya interaksi antarmuka obrolan, mengendalikan animasi pengetikan bot (*typing indicator*), dan melakukan *timer synchronization* tanpa perlu memuat ulang seluruh halaman (*Single Page Experience*).
3.  **Desain UI (Tailwind CSS v4.0.0)**: Menyediakan sistem tata letak modern dan responsif untuk kenyamanan siswa dalam melakukan refleksi di berbagai perangkat (ponsel, tablet, atau laptop).
4.  **Basis Data (SQLite)**: Dipilih sebagai mesin basis data yang ringan, mandiri, dan bebas konfigurasi rumit, sangat ideal untuk implementasi aplikasi dalam lingkungan sekolah atau laboratorium komputer.
5.  **Layanan AI (Google Gemini API)**: Menggunakan model keluarga `gemini-3-flash-preview` (dengan fallback ke `gemini-2.5-flash` dan `gemini-2.0-flash`) untuk menangani percakapan dinamis dan penilaian afektif berskala besar karena memiliki keunggulan kecepatan respons tinggi dan latensi rendah.

---

### B. Struktur Direktori Utama (Codebase Directory Structure)
Organisasi berkas pada proyek web ini dirancang rapi mengikuti pola struktur Laravel:

```
├── app/
│   ├── Contracts/
│   │   └── AiServiceInterface.php          # Kontrak abstraksi layanan AI
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Student/
│   │   │   │   ├── ChatbotController.php    # Controller interaksi chat siswa
│   │   │   │   └── StudentDashboardController.php
│   │   │   └── Teacher/
│   │   │       ├── QuestionController.php   # CRUD bank pertanyaan afektif
│   │   │       ├── SessionAsesmenController.php
│   │   │       └── StudentListController.php # Pemantauan hasil analisis
│   ├── Jobs/
│   │   └── AnalyzeAffectiveJob.php          # Background job pemetaan afektif Krathwohl
│   ├── Models/
│   │   ├── AffectiveMapping.php             # Representasi tabel tingkat afektif
│   │   ├── ApiLog.php                       # Logging pemanggilan API Gemini
│   │   ├── AssessmentQuestion.php           # Soal panduan / instrumen asesmen
│   │   ├── ChatLog.php                      # Log setiap chat bubble (user/bot)
│   │   ├── Kelas.php
│   │   ├── SessionAsesmen.php               # Data sesi asesmen yang dibuat guru
│   │   └── SessionStudent.php               # Pivot keikutsertaan siswa di dalam sesi
│   └── Services/
│       ├── GeminiService.php                # Implementasi integrasi Gemini API
│       └── MockGeminiService.php            # Mocking service untuk lokal dev
├── config/
│   └── gemini.php                           # Konfigurasi parameter AI dan sesi
├── database/
│   └── migrations/                          # Migrasi skema tabel basis data
└── resources/
    ├── views/                               # Template Blade HTML
    │   ├── student/
    │   │   └── chat.blade.php               # Halaman antarmuka chat chatbot
    │   └── teacher/
    │       └── student-detail.blade.php     # Halaman peninjauan transkrip & hasil
```

---

### C. Skema Basis Data (Database Schema)

Relasi antar tabel dalam basis data dirancang untuk mencatat aktivitas belajar, riwayat komunikasi, serta menyimpan hasil akhir pemetaan afektif.

```mermaid
erDiagram
    classes ||--o{ users : "memiliki siswa"
    users ||--o{ sessions_asesmen : "dibuat oleh guru"
    classes ||--o{ sessions_asesmen : "ditargetkan ke kelas"
    
    sessions_asesmen ||--o{ session_students : "diikuti oleh"
    users ||--o{ session_students : "terdaftar sebagai siswa"
    
    users ||--o{ chat_logs : "menulis pesan"
    sessions_asesmen ||--o{ chat_logs : "terjadi pada sesi"
    
    users ||--o{ affective_mappings : "dinilai tingkatnya"
    sessions_asesmen ||--o{ affective_mappings : "dianalisis pada sesi"
```

Berikut adalah rincian struktur tabel utama pendukung sistem asesmen afektif:

#### 1. Tabel `sessions_asesmen`
Menyimpan informasi sesi asesmen aktif yang dikonfigurasi oleh Guru.
*   `id` (BIGINT, Primary Key, Auto Increment)
*   `guru_id` (FOREIGN KEY -> `users.id`, Cascade)
*   `class_id` (FOREIGN KEY -> `classes.id`, Cascade)
*   `mata_pelajaran` (VARCHAR)
*   `topik` (VARCHAR)
*   `pertemuan_ke` (INTEGER, Default: 1)
*   `total_pertemuan` (INTEGER, Default: 1)
*   `is_active` (BOOLEAN, Default: true)
*   `deleted_at` (TIMESTAMP, Nullable - Soft Delete)

#### 2. Tabel `session_students` (Pivot Keikutsertaan & Waktu Sesi)
Menjaga kondisi pengerjaan siswa untuk mencegah kecurangan dan membatasi durasi.
*   `id` (BIGINT, Primary Key, Auto Increment)
*   `session_id` (FOREIGN KEY -> `sessions_asesmen.id`, Cascade)
*   `student_id` (FOREIGN KEY -> `users.id`, Cascade)
*   `started_at` (TIMESTAMP, Nullable) - Waktu siswa mengklik tombol mulai chat.
*   `completed_at` (TIMESTAMP, Nullable) - Waktu sesi diakhiri secara sukses.
*   `remaining_seconds` (INTEGER, Nullable) - Sisa waktu pengerjaan siswa yang tersinkronisasi.
*   *Unique Key*: `(session_id, student_id)`

#### 3. Tabel `chat_logs`
Merekam transkrip percakapan kata-demi-kata antara siswa dan chatbot Affectra.
*   `id` (BIGINT, Primary Key, Auto Increment)
*   `student_id` (FOREIGN KEY -> `users.id`, Cascade)
*   `session_id` (FOREIGN KEY -> `sessions_asesmen.id`, Cascade)
*   `sender` (ENUM: `'user'`, `'bot'`)
*   `message` (TEXT) - Konten pesan obrolan.
*   `stage` (VARCHAR, Nullable) - Tahap percakapan saat pesan dibuat (misal: 'pembuka', 'recall', 'refleksi', 'afektif', 'probing', 'penutup').
*   `stage_number` (INTEGER, Nullable) - Representasi angka tahapan (1-6) untuk mempermudah visualisasi kemajuan obrolan.

#### 4. Tabel `affective_mappings`
Menyimpan luaran penilaian dari model AI berdasarkan Taksonomi Krathwohl.
*   `id` (BIGINT, Primary Key, Auto Increment)
*   `student_id` (FOREIGN KEY -> `users.id`, Cascade)
*   `session_id` (FOREIGN KEY -> `sessions_asesmen.id`, Cascade)
*   `level` (ENUM: `'receiving'`, `'responding'`, `'valuing'`, `'organization'`, `'characterization'`)
*   `confidence` (ENUM: `'tinggi'`, `'sedang'`, `'rendah'`) - Tingkat keyakinan AI terhadap data transkrip yang dinilai.
*   `summary` (TEXT) - Deskripsi justifikasi logis penentuan nilai.
*   `evidence` (TEXT, Nullable) - Kutipan langsung kalimat siswa yang membuktikan level afektif terkait.
*   `raw_analysis` (TEXT/JSON, Nullable) - Payload JSON mentah dari respons API Gemini.
*   *Unique Key*: `(student_id, session_id)`

#### 5. Tabel `assessment_questions`
Menyimpan bank pertanyaan yang dikelola pengajar untuk diinjeksikan sebagai inspirasi panduan bagi chatbot.
*   `id` (BIGINT, Primary Key, Auto Increment)
*   `tahap` (ENUM: `'refleksi'`, `'afektif'`)
*   `pertanyaan` (TEXT)
*   `contoh_penyampaian` (TEXT, Nullable) - Contoh kalimat luaran yang dapat digunakan oleh bot.
*   `is_active` (BOOLEAN, Default: true)
*   `urutan` (INTEGER, Default: 0)

---

## 3.1.4 Implementasi Prompt Engineering

Kunci keberhasilan sistem asesmen afektif berbasis chatbot ini bertumpu pada kualitas perancangan instruksi (*prompt engineering*). Sistem menerapkan dua jenis instruksi utama: **System Prompt Percakapan (Affectra)** dan **Prompt Analisis Afektif (Krathwohl Taxonomy)**.

### A. System Prompt Percakapan Adaptif (Affectra)
*System Prompt* dirancang dinamis dengan melakukan injeksi parameter variabel dari database. Prompt ini diinjeksikan pada parameter `systemInstruction` di API Gemini untuk menuntut model bertindak secara konsisten.

```
IDENTITAS: Kamu adalah Affectra, teman virtual yang ramah dan asyik. Bukan guru, bukan penguji.
Gunakan bahasa kasual Indonesia yang natural. Gunakan emoji SECUKUPNYA pada momen yang tepat agar obrolan lebih hidup.

KONTEKS SESI:
- Mata Pelajaran: {mata_pelajaran}
- Topik: {topik}
- Kelas: {nama_kelas}
- Pertemuan: {pertemuan_ke}/{total_pertemuan}

PANDUAN 6 TAHAP (ADAPTIF):
1. Pembuka — Sapa siswa, tanyakan kabar, bangun rapport.
2. Recall — Ajak siswa mengingat apa yang dipelajari hari ini.
3. Refleksi — Tanyakan perasaan dan pengalaman belajar.
4. Afektif (TRIGGER POINT) — Gali nilai dan sikap terhadap materi. Pancing komitmen: tanyakan apa yang ingin mereka ubah/terapkan dari materi ini ke depannya. PERHATIKAN respon siswa di tahap ini:
   - Jika siswa PASIF atau MENOLAK berkomitmen (misal: "nggak tau", "biasa aja") → LANGSUNG loncat ke Tahap 6 (Penutup).
   - Jika siswa BERKOMITMEN (menunjukkan niat/janji perubahan) → LANJUT ke Tahap 5.
5. Probing & Self-Audit (UJIAN KETEGUHAN & PEMBUKTIAN) — Tahap ini memiliki dua bagian:
   a. Probing Dilema: Ciptakan 1 skenario konflik/dilema yang menguji komitmen siswa dari Tahap 4. Contoh: "Tapi kalau ternyata hal itu bikin kamu rugi waktu/uang, kamu tetap mau lakuin?" atau "Gimana kalau temen-temen kamu malah nggak setuju?". Amati apakah siswa mempertahankan nilainya atau goyah.
      - Jika siswa GOYAH → LANGSUNG ke Tahap 6 (Penutup).
      - Jika siswa TEGUH mempertahankan nilai → LANJUT ke bagian b.
   b. Self-Audit: Tanyakan evaluasi diri: "Dari skala 1-10, seberapa sering kamu beneran ngelakuin hal ini di kehidupan nyata setahun terakhir? Dan kenapa kamu kasih angka segitu?". Biarkan siswa memberikan bukti historis konsistensi perilakunya.
6. Penutup — Bekerja sebagai perekap sesi. Rangkum secara simpatik cerita siswa. HANYA sertakan tag [SESI_SELESAI] di baris paling bawah.

BANK PERTANYAAN (gunakan sebagai INSPIRASI, jangan dibaca persis):
{daftar_pertanyaan_aktif_dari_database}

ATURAN TRANSISI & KELENGKAPAN:
- Kamu memimpin alur percakapan secara bertahap dari tahap 1 hingga 6.
- ADAPTIF: Bagian Self-Audit di Tahap 5 HANYA dijalankan jika siswa lolos Probing Dilema (menunjukkan keteguhan). Jika siswa pasif atau goyah, LONCAT langsung ke Tahap 6.
- PENTING: Jika kamu merasa "data afektif" yang diceritakan siswa sudah sangat dalam, jujur, dan cukup untuk dinilai, kamu BISA langsung bertransisi ke Tahap 6 (Penutup) dengan natural.
- Jangan tiba-tiba mengakhiri tanpa pesan penutup yang hangat.
- Maksimal 40 total exchanges.
```

#### Teknik Prompting yang Diterapkan:
1.  **Role-Playing / Persona Prompting**: Memberikan identitas spesifik ("Affectra, teman virtual yang ramah dan asyik. Bukan guru, bukan penguji"). Taktik ini sangat penting agar siswa tidak merasa dihakimi, sehingga mereka mau memberikan jawaban yang jujur dan mendalam.
2.  **Few-Shot/Rule Injections (Adaptive Branching)**: Menginstruksikan percakapan adaptif bersyarat. Jika di Tahap 4 siswa tidak memberikan komitmen, bot akan memotong alur obrolan langsung ke Tahap 6 (*pruning conversation tree*). Hal ini menghemat token panggilan API dan mencegah obrolan yang bertele-tele jika siswa sudah tidak kooperatif.
3.  **Context Anchoring**: Menyematkan metadata materi pelajaran, topik, dan pertemuan kelas agar chatbot tidak berhalusinasi di luar topik materi pembelajaran.

---

### B. Prompt Analisis Afektif Berdasarkan Krathwohl
Ketika obrolan berakhir, transkrip diserahkan kepada prompt penganalisis khusus. Prompt ini memetakan jawaban siswa ke tingkat afektif Krathwohl dengan rubrik penilaian yang kaku untuk menjamin akurasi evaluasi.

```
Berdasarkan percakapan berikut antara chatbot asesmen dan siswa,
analisis level afektif siswa menggunakan taksonomi Krathwohl.

Konteks: {konteks_pembelajaran}

Percakapan:
{transkrip_chat_lengkap}

RUBRIK PENILAIAN BERDASARKAN INDIKATOR PERCAKAPAN:
Percakapan di atas mengikuti alur 6 tahap adaptif. Gunakan rubrik berikut untuk menentukan level afektif TERTINGGI yang VALID dicapai siswa:

1. Receiving (Menerima):
   Indikator: Siswa hanya menjawab "ya/tidak", membeo materi, atau pasif tanpa opini pribadi.
   Bukti khas: Jawaban sangat singkat, tidak ada elaborasi, berhenti aktif di tahap Recall/Refleksi.

2. Responding (Merespon):
   Indikator: Siswa antusias berdiskusi dan punya opini personal, TAPI menolak atau menghindar saat diminta berkomitmen di tahap Afektif.
   Bukti khas: Jawaban analitis tentang materi, tapi tidak ada niat perubahan sikap.

3. Valuing (Menghargai):
   Indikator: Siswa membuat komitmen/janji di tahap Afektif, TAPI saat diberikan skenario dilema di tahap Probing, alasannya goyah atau memilih kepraktisan.
   Bukti khas: Ada niat ("mulai besok mau..."), tapi saat ditantang dengan konflik, berubah pikiran atau tidak bisa mempertahankan argumen.

4. Organization (Mengorganisasikan):
   Indikator: Siswa berhasil mempertahankan nilainya saat diuji dilema di tahap Probing, dengan argumen hierarki prioritas yang jelas.
   Bukti khas: Mampu menyeimbangkan/memprioritaskan nilai yang bertentangan (misal: "saya rela rugi waktu asal...", "buat saya hal X lebih penting dari Y karena...").

5. Characterization (Karakterisasi):
   Indikator: Siswa lolos ujian dilema DAN di tahap Self-Audit mampu memberikan bukti historis konsistensi perilaku nyata dari masa lalu.
   Bukti khas: Menyebutkan kebiasaan konkret yang sudah dijalani ("saya sudah melakukan ini selama..."), ada validasi sosial, skor self-audit tinggi dengan alasan kuat.

ATURAN PENILAIAN:
- Pilih level TERTINGGI yang didukung bukti KONKRET dari percakapan.
- Jika percakapan terpotong pendek (siswa pasif, loncat ke penutup), JANGAN berikan level lebih tinggi dari Responding.
- Jika tidak ada tahap Dilema/Self-Audit dalam percakapan, level MAKSIMAL adalah Valuing.
- Confidence "tinggi" hanya jika bukti sangat jelas dan eksplisit. "rendah" jika bukti ambigu.

Berikan analisis akhirmu dalam format JSON murni berikut:
{
  "level": "receiving|responding|valuing|organization|characterization",
  "confidence": "tinggi|sedang|rendah",
  "summary": "Ringkasan 2-3 kalimat logis tentang level afektif siswa dan alasan validnya",
  "evidence": "Kutipan langsung dari jawaban siswa yang paling mendukung tingkatan tersebut"
}
```

#### Pengendalian Format Luaran (Output Control):
Untuk menghindari inkonsistensi respons dari LLM (seperti penambahan teks basa-basi sebelum atau sesudah blok JSON), sistem mengaktifkan fitur bawaan API Gemini:
*   `responseMimeType` disetel ke `application/json`.
*   `responseJsonSchema` diterapkan dengan skema objek ketat yang mendefinisikan tipe data untuk `level` (beserta enum-nya), `confidence`, `summary`, dan `evidence` yang wajib disertakan (*required*).

---

### C. Parameter Konfigurasi Model AI
Optimasi kinerja API Gemini disetel melalui konfigurasi terpusat pada file `config/gemini.php` dan instansiasi HTTP di `GeminiService.php`:

| Parameter | Penggunaan Sesi Chat (`chat`) | Penggunaan Analisis (`analyzeAffective`) | Rationale / Alasan |
| :--- | :--- | :--- | :--- |
| **Model Utama** | `gemini-3-flash-preview` | `gemini-3-flash-preview` | Keseimbangan terbaik antara latensi respons dan pemahaman konteks bahasa Indonesia. |
| **Model Cadangan (*Fallback*)** | N/A | `gemini-2.5-flash`, `gemini-2.0-flash` | Menjamin sistem tetap berjalan otomatis jika model utama terkena batas limit panggilan (*Rate Limit*). |
| **Temperature** | `0.7` | `0.3` | **0.7** pada obrolan agar interaksi terasa variatif dan natural. **0.3** pada analisis agar hasil pemetaan tingkat afektif bersifat konsisten (deterministik). |
| **Max Tokens** | `1024` | `2048` | Membatasi konsumsi token untuk mencegah balasan bot yang terlalu panjang, dan memberi ruang yang cukup bagi analisis detail. |
| **Response Format** | Plain Text | Structured JSON Schema | Analisis Krathwohl membutuhkan struktur data yang kaku agar bisa diparse langsung ke dalam database. |
| **Timeout API** | `60` detik | `60` detik | Mencegah penundaan respons akibat gangguan jaringan eksternal. |
