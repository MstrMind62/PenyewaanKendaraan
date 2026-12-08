<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Armada;
use App\Models\Customer;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Sopir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;


class RentalController extends Controller
{
    public function aiChat(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*.role' => ['required_with:history', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:1000'],
        ]);

        $rawMessage = trim($data['message']);
        $history = $data['history'] ?? [];

        $armadas = Armada::where('status_ketersediaan', 'tersedia')
            ->where('stok', '>', 0)
            ->orderBy('harga_sewa')
            ->get(['id_armada', 'nama_kendaraan', 'tipe', 'harga_sewa', 'stok', 'transmisi', 'warna', 'estimasi_kapasitas'])
            ->map(fn ($a) => $a->toArray())
            ->values()
            ->all();

        $reply = $this->askGemini($rawMessage, $armadas, $history)
            ?? $this->fallbackAiReply($rawMessage, $armadas);

        // Deteksi kendaraan yang disebut di jawaban untuk tombol aksi cepat
        $isCustomer = session('role') === 'customer';
        $actions = [];
        $replyLower = strtolower($reply);
        foreach ($armadas as $a) {
            if (str_contains($replyLower, strtolower($a['nama_kendaraan']))) {
                $actions[] = [
                    'label' => ($isCustomer ? 'Pesan ' : 'Lihat ') . $a['nama_kendaraan'],
                    'url' => $isCustomer
                        ? route('booking.create', $a['id_armada'])
                        : route('armada.index', ['q' => $a['nama_kendaraan']]),
                ];
                if (count($actions) >= 3) {
                    break;
                }
            }
        }

        // Saran pertanyaan lanjutan yang relevan
        $suggestions = $this->buildFollowUpSuggestions($rawMessage, $reply);

        return response()->json([
            'reply' => $reply,
            'actions' => $actions,
            'suggestions' => $suggestions,
        ]);
    }

    private function buildFollowUpSuggestions(string $userMessage, string $reply): array
    {
        $m = strtolower($userMessage . ' ' . $reply);
        $suggestions = [];

        if (!str_contains($m, 'supir') && !str_contains($m, 'driver')) {
            $suggestions[] = 'Bisa pakai supir?';
        }
        if (!str_contains($m, 'bayar') && !str_contains($m, 'qris')) {
            $suggestions[] = 'Metode pembayarannya apa?';
        }
        if (!str_contains($m, 'lokasi') && !str_contains($m, 'maguwo')) {
            $suggestions[] = 'Lokasi pengambilan di mana?';
        }
        if (count($suggestions) < 3) {
            $suggestions[] = 'Kendaraan paling murah?';
        }

        return array_slice($suggestions, 0, 3);
    }

    private function askGemini(string $userMessage, array $armadas, array $history = []): ?string
    {
        $apiKey = trim((string) config('services.gemini.key'));
        if ($apiKey === '') {
            return null;
        }

        $model = trim((string) config('services.gemini.model', 'gemini-3.8-flash'));
        if ($model === '') {
            $model = 'gemini-3.8-flash';
        }

        $armadaLines = collect($armadas)->map(function ($a) {
            $kapasitas = !empty($a['estimasi_kapasitas']) ? $a['estimasi_kapasitas'] . ' orang' : '-';
            return sprintf(
                '- %s | Tipe: %s | Harga: Rp%s/hari | Transmisi: %s | Kapasitas: %s | Warna: %s | Stok: %s unit',
                $a['nama_kendaraan'],
                $a['tipe'] ?? '-',
                number_format((float) ($a['harga_sewa'] ?? 0), 0, ',', '.'),
                $a['transmisi'] ?? '-',
                $kapasitas,
                $a['warna'] ?? '-',
                $a['stok'] ?? 0
            );
        })->implode("\n");

        $knowledgePath = base_path('docs/spesifikasi-kendaraan.md');
        $knowledgeText = '';
        if (is_file($knowledgePath) && is_readable($knowledgePath)) {
            $rawKnowledge = trim((string) file_get_contents($knowledgePath));
            if ($rawKnowledge !== '') {
                $knowledgeText = "\n\nInformasi Tambahan & Spesifikasi dari Pemilik Rental:\n"
                    . mb_substr($rawKnowledge, 0, 8000);
            }
        }

        $systemInstruction = <<<PROMPT
Kamu adalah Asisten Virtual yang ramah, komunikatif, dan interaktif untuk layanan rental kendaraan "DriveEase / SK Rental Mobil" di Yogyakarta.
Jawablah pertanyaan pelanggan dalam bahasa Indonesia yang hangat, singkat, jelas, dan akurat hanya berdasarkan data di bawah ini. Jangan mengarang kendaraan atau harga yang tidak ada di daftar.

Informasi Toko:
- Alamat pengambilan: Jl. Maguwo Raya No. 18, Depok, Sleman, Yogyakarta.
- Jam operasional: Setiap hari, pukul 08.00–20.00 WIB.
- Metode pembayaran: Transfer Bank, E-Wallet, atau QRIS (via Midtrans).
- Layanan antar: Bisa ambil sendiri di lokasi atau diantar ke alamat.
- Layanan supir: Motor tidak menyediakan layanan supir. Mobil dan Shuttle/Travel dapat dipesan dengan supir (+Rp150.000/hari) jika tersedia.
- Aturan pengembalian: Kendaraan harus dikembalikan sesuai tanggal dan waktu sewa; keterlambatan dapat dikenakan biaya tambahan sesuai kebijakan rental.
Daftar Kendaraan Tersedia Saat Ini (real-time dari database):
{$armadaLines}{$knowledgeText}

Panduan menjawab interaktif:
- Jawab langsung inti pertanyaan dengan ramah (boleh pakai poin singkat dengan tanda "•").
- Jika pelanggan meminta rekomendasi atau menanyakan spesifikasi, gabungkan data real-time dari database (harga, stok, transmisi, kapasitas) dengan detail spesifikasi/aturan dari informasi tambahan di atas, lalu tawarkan pertanyaan lanjutan singkat (misalnya menanyakan berapa orang yang ikut, butuh matic/manual, atau butuh supir).
- Jika pertanyaan di luar layanan rental kendaraan, tolak dengan sopan dan arahkan kembali ke layanan rental.
PROMPT;

        $contents = [];
        foreach (array_slice($history, -8) as $turn) {
            $contents[] = [
                'role' => $turn['role'],
                'parts' => [['text' => $turn['text']]],
            ];
        }
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        $modelsToTry = array_values(array_unique(array_filter([
            $model,
            'gemini-2.5-flash',
            'gemini-2.5-flash-lite',
        ])));

        foreach ($modelsToTry as $currentModel) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$currentModel}:generateContent";
                $response = Http::timeout(15)
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post($url . '?key=' . urlencode($apiKey), [
                        'systemInstruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => 0.6,
                            'maxOutputTokens' => 500,
                        ],
                    ]);

                if ($response->successful()) {
                    $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    if (is_string($text) && trim($text) !== '') {
                        return trim($text);
                    }
                } else {
                    Log::warning('Gemini API gagal merespons', [
                        'model' => $currentModel,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    if (!in_array($response->status(), [404, 429, 500, 503], true)) {
                        break;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Gemini API exception (' . $currentModel . '): ' . $e->getMessage());
            }
        }

        return null;
    }

    private function fallbackAiReply(string $rawMessage, array $armadas): string
    {
        $message = strtolower($rawMessage);

        if (str_contains($message, 'lokasi') || str_contains($message, 'alamat') || str_contains($message, 'ambil')) {
            return 'Pengambilan kendaraan dilakukan di Jl. Maguwo Raya No. 18, Depok, Sleman, Yogyakarta. Jam operasional setiap hari pukul 08.00–20.00 WIB.';
        }
        if (str_contains($message, 'jam') || str_contains($message, 'buka')) {
            return 'Rental buka setiap hari, pukul 08.00–20.00 WIB.';
        }
        if (str_contains($message, 'supir') || str_contains($message, 'driver')) {
            return 'Motor tidak menyediakan layanan supir. Mobil dan Shuttle/Travel dapat dipesan dengan supir (+Rp150.000/hari) jika tersedia.';
        }
        if (str_contains($message, 'bayar') || str_contains($message, 'pembayaran')) {
            return 'Pembayaran tersedia melalui Transfer Bank, E-Wallet, atau QRIS. Pembayaran harus dikonfirmasi sebelum pesanan diproses.';
        }
        if (str_contains($message, 'telat') || str_contains($message, 'kembali')) {
            return 'Kendaraan harus dikembalikan sesuai tanggal dan waktu sewa. Keterlambatan dapat dikenakan biaya tambahan sesuai kebijakan rental.';
        }

        if (str_contains($message, 'mahal') || str_contains($message, 'termahal') || str_contains($message, 'tertinggi')) {
            $sorted = collect($armadas)->sortByDesc('harga_sewa')->take(3);
            if ($sorted->isNotEmpty()) {
                $list = $sorted->map(fn ($a) => $a['nama_kendaraan'] . ' (Rp' . number_format($a['harga_sewa'], 0, ',', '.') . '/hari, stok ' . $a['stok'] . ' unit)')->implode('; ');
                return 'Kendaraan dengan harga tertinggi saat ini: ' . $list . '.';
            }
        }

        if (str_contains($message, 'murah') || str_contains($message, 'termurah') || str_contains($message, 'terendah')) {
            $sorted = collect($armadas)->sortBy('harga_sewa')->take(3);
            if ($sorted->isNotEmpty()) {
                $list = $sorted->map(fn ($a) => $a['nama_kendaraan'] . ' (Rp' . number_format($a['harga_sewa'], 0, ',', '.') . '/hari, stok ' . $a['stok'] . ' unit)')->implode('; ');
                return 'Kendaraan dengan harga paling terjangkau saat ini: ' . $list . '.';
            }
        }

        if (str_contains($message, 'keluarga') || str_contains($message, 'rekomendasi') || str_contains($message, 'kapasitas') || str_contains($message, 'muat')) {
            $familyCars = collect($armadas)->filter(function ($a) {
                $tipe = strtolower((string) ($a['tipe'] ?? ''));
                $kapasitas = (int) ($a['estimasi_kapasitas'] ?? 0);
                return !str_contains($tipe, 'motor') && ($kapasitas >= 5 || str_contains($tipe, 'mpv') || str_contains($tipe, 'suv') || str_contains($tipe, 'travel') || str_contains($tipe, 'mobil'));
            })->take(3);

            if ($familyCars->isNotEmpty()) {
                $list = $familyCars->map(function ($a) {
                    $kap = !empty($a['estimasi_kapasitas']) ? " (kapasitas {$a['estimasi_kapasitas']} orang)" : '';
                    return "{$a['nama_kendaraan']}{$kap} - Rp" . number_format($a['harga_sewa'], 0, ',', '.') . '/hari';
                })->implode('; ');
                return 'Rekomendasi kendaraan yang tersedia untuk Anda: ' . $list . '.';
            }
        }

        if (str_contains($message, 'harga') || str_contains($message, 'tarif') || str_contains($message, 'berapa') || str_contains($message, 'daftar') || str_contains($message, 'stok')) {
            $items = collect($armadas)->map(function ($armada) {
                return $armada['nama_kendaraan'] . ': Rp' . number_format($armada['harga_sewa'], 0, ',', '.') . '/hari, stok ' . $armada['stok'] . ' unit';
            })->implode('; ');
            return $items ? 'Harga dan stok kendaraan tersedia: ' . $items : 'Belum ada kendaraan tersedia saat ini.';
        }

        $keywords = array_filter(explode(' ', preg_replace('/[^a-z0-9\s]/', ' ', $message)));
        $matches = collect($armadas)->filter(function ($armada) use ($keywords) {
            $haystack = strtolower(($armada['nama_kendaraan'] ?? '') . ' ' . ($armada['tipe'] ?? '') . ' ' . ($armada['transmisi'] ?? ''));
            foreach ($keywords as $word) {
                if (strlen($word) >= 3 && str_contains($haystack, $word)) {
                    return true;
                }
            }
            return false;
        })->take(4);

        if ($matches->isNotEmpty()) {
            return 'Kendaraan yang cocok: ' . $matches->map(fn ($a) => $a['nama_kendaraan'] . ': Rp' . number_format($a['harga_sewa'], 0, ',', '.') . '/hari, stok ' . $a['stok'] . ' unit')->implode('; ');
        }

        return 'Saya bisa membantu tentang rekomendasi kendaraan, harga, stok, lokasi, pembayaran, pengambilan, dan aturan rental.';
    }

    public function home()
    {
        $armadas = Armada::where('status_ketersediaan', 'tersedia')
            ->where('stok', '>', 0)
            ->orderBy('id_armada', 'desc')
            ->get();

        $allArmadas = Armada::orderBy('nama_kendaraan')->get();

        return view('home', compact('armadas', 'allArmadas'));
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'nama' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:Rental_kendaraan_customer,email',
            'no_hp' => 'required|string|max:25',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $d['password'] = Hash::make($d['password']);
        $d['status_verifikasi'] = 'belum';

        $c = Customer::create($d);

        $r->session()->regenerate();

        session([
            'user_id' => $c->id_customer,
            'user_name' => $c->nama,
            'role' => 'customer',
        ]);

        return redirect()
            ->route('armada.index')
            ->with('success', 'Registrasi berhasil. Akun dibuat dengan status verifikasi belum.');
    }

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $d = $r->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $c = Customer::where('email', $d['email'])->first();

        if (!$c || !Hash::check($d['password'], $c->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah atau akun belum terdaftar.'])
                ->onlyInput('email');
        }

        $r->session()->regenerate();

        session([
            'user_id' => $c->id_customer,
            'user_name' => $c->nama,
            'role' => 'customer',
        ]);

        return redirect()
            ->route('armada.index')
            ->with('success', 'Login berhasil.');
    }

    public function logout(Request $r)
    {
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function armadas(Request $r)
    {
        $query = Armada::query();

        if ($r->filled('kategori')) {
            $kategoriLower = strtolower(trim($r->string('kategori')->toString()));

            if (
                str_contains($kategoriLower, 'shuttle') ||
                str_contains($kategoriLower, 'travel') ||
                str_contains($kategoriLower, 'hiace')
            ) {
                $query->where(function ($categoryQuery) {
                    $categoryQuery->whereRaw('LOWER(tipe) LIKE ?', ['%shuttle%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%travel%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%hiace%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%minibus%'])
                        ->orWhereRaw('LOWER(nama_kendaraan) LIKE ?', ['%isuzu elf%'])
                        ->orWhereRaw('LOWER(nama_kendaraan) LIKE ?', ['%alphard%']);
                });
            } elseif (str_contains($kategoriLower, 'motor')) {
                $query->whereRaw('LOWER(tipe) LIKE ?', ['%motor%']);
            } elseif (str_contains($kategoriLower, 'mobil')) {
                $query->where(function ($categoryQuery) {
                    $categoryQuery->whereRaw('LOWER(tipe) LIKE ?', ['%mobil%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%city car%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%mpv%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%sedan%'])
                        ->orWhereRaw('LOWER(tipe) LIKE ?', ['%suv%']);
                })->whereRaw('LOWER(nama_kendaraan) NOT LIKE ?', ['%isuzu elf%'])
                    ->whereRaw('LOWER(nama_kendaraan) NOT LIKE ?', ['%alphard%']);
            }
        }

        if ($r->filled('q')) {
            $search = '%' . strtolower($r->string('q')->toString()) . '%';
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama_kendaraan) LIKE ?', [$search])
                ->orWhereRaw('LOWER(tipe) LIKE ?', [$search])
                ->orWhereRaw('LOWER(transmisi) LIKE ?', [$search])
                ->orWhereRaw('LOWER(warna) LIKE ?', [$search])
                ->orWhereRaw('LOWER(plat_nomor) LIKE ?', [$search]);
            });
        }

        $armadas = $query->orderBy('nama_kendaraan')->get();

        return view('armada.index', compact('armadas'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM PEMESANAN
    |--------------------------------------------------------------------------
    */

    public function createBookingForm(Armada $armada)
    {
        abort_unless(session('role') === 'customer', 403);
        if ($armada->status_ketersediaan !== 'tersedia' || (int) $armada->stok < 1) {
            return redirect()
                ->route('armada.index')
                ->withErrors([
                    'armada' => 'Kendaraan sedang tidak tersedia untuk disewa. Silakan pilih kendaraan atau tanggal lain.',
                ]);
        }

        $tanggalMinimal = now()->addDay()->toDateString();
        $tanggalMaksimal = now()->endOfMonth()->toDateString();

        $jumlahTerpakai = DB::table('Rental_kendaraan_tanggal_pemesanan as tp')
            ->join(
                'Rental_kendaraan_pemesanan as p',
                'p.id_pemesanan',
                '=',
                'tp.id_pemesanan'
            )
            ->where('p.id_armada', $armada->id_armada)
            ->where(function ($query) {
                $query->where('p.status', '!=', 'Dibatalkan')
                    ->where(function ($active) {
                        $active->where('p.status', '!=', 'Menunggu Pembayaran')
                            ->orWhere('p.created_at', '>', now()->subMinutes(15));
                    });
            })
            ->whereBetween('tp.tanggal_sewa', [
                now()->startOfMonth()->toDateString(),
                $tanggalMaksimal,
            ])
            ->selectRaw('tp.tanggal_sewa, COUNT(*) as jumlah')
            ->groupBy('tp.tanggal_sewa')
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->tanggal_sewa => (int) $item->jumlah,
                ];
            })
            ->all();

        return view('pemesanan.create', compact(
            'armada',
            'tanggalMinimal',
            'tanggalMaksimal',
            'jumlahTerpakai'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMESANAN
    |--------------------------------------------------------------------------
    */

    public function storeBooking(Request $r, Armada $armada)
    {
        abort_unless(session('role') === 'customer', 403);

        $tanggalMaksimal = now()->endOfMonth()->toDateString();

        $d = $r->validate([
            'tanggal_sewa' => [
                'required',
                'array',
                'min:1',
                'max:31',
            ],

            'tanggal_sewa.*' => [
                'required',
                'date_format:Y-m-d',
                'distinct',
                'after:today',
                'before_or_equal:' . $tanggalMaksimal,
            ],

            'durasi' => 'required|integer|min:1|max:31',

            'menggunakan_sopir' => 'required|in:0,1',

            'layanan' => 'required|in:ambil,diantar',

            'alamat_antar' => 'nullable|required_if:layanan,diantar|string|max:500',

            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,QRIS',
        ], [
            'tanggal_sewa.required' => 'Pilih tanggal sewa terlebih dahulu.',
            'tanggal_sewa.*.after' => 'Setiap tanggal sewa harus setelah hari ini.',
            'tanggal_sewa.*.before_or_equal' => 'Tanggal sewa harus berada pada bulan ini.',
            'tanggal_sewa.*.distinct' => 'Tanggal yang sama tidak boleh dipilih dua kali.',
        ]);

        $tanggalDipilih = collect($d['tanggal_sewa'])
            ->unique()
            ->sort()
            ->values();

        if ($tanggalDipilih->count() !== (int) $d['durasi']) {
            return back()
                ->withErrors([
                    'tanggal_sewa' => 'Jumlah tanggal yang dipilih harus sama dengan durasi sewa.',
                ])
                ->withInput();
        }

        // Semua kendaraan diambil sendiri di lokasi rental.
        $d['layanan'] = 'ambil';
        $d['alamat_antar'] = null;

        // Motor hanya dapat disewa tanpa layanan supir.
        if (strtolower((string) $armada->tipe) === 'motor') {
            $d['menggunakan_sopir'] = '0';
        }

        $p = DB::transaction(function () use ($d, $armada, $tanggalDipilih) {
            // Kunci data unit armada agar tidak terjadi double-booking di tanggal yang sama.
            $armadaTerkunci = Armada::where('id_armada', $armada->id_armada)
                ->lockForUpdate()
                ->firstOrFail();

            if ($armadaTerkunci->status_ketersediaan !== 'tersedia') {
                throw ValidationException::withMessages([
                    'armada' => 'Unit kendaraan ini sedang tidak tersedia untuk disewa.',
                ]);
            }

            if ((int) $armadaTerkunci->stok < 1) {
                throw ValidationException::withMessages([
                    'armada' => 'Stok unit kendaraan ini sudah habis.',
                ]);
            }

            // Cek apakah unit fisik ini sudah terpesan pada salah satu tanggal yang dipilih
            // (mengabaikan pesanan dibatalkan dan pesanan belum bayar > 15 menit).
            $terpakai = DB::table('Rental_kendaraan_tanggal_pemesanan as tp')
                ->join(
                    'Rental_kendaraan_pemesanan as p',
                    'p.id_pemesanan',
                    '=',
                    'tp.id_pemesanan'
                )
                ->where('p.id_armada', $armadaTerkunci->id_armada)
                ->where(function ($query) {
                    $query->where('p.status', '!=', 'Dibatalkan')
                        ->where(function ($active) {
                            $active->where('p.status', '!=', 'Menunggu Pembayaran')
                                ->orWhere('p.created_at', '>', now()->subMinutes(15));
                        });
                })
                ->whereIn('tp.tanggal_sewa', $tanggalDipilih->all())
                ->selectRaw('tp.tanggal_sewa, COUNT(*) as jumlah')
                ->groupBy('tp.tanggal_sewa')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        $item->tanggal_sewa => (int) $item->jumlah,
                    ];
                });

            // Karena 1 baris = 1 unit fisik, maksimal pesanan per tanggal adalah 1.
            foreach ($tanggalDipilih as $tanggal) {
                $jumlah = (int) $terpakai->get($tanggal, 0);

                if ($jumlah >= 1) {
                    $identitasUnit = $armadaTerkunci->plat_nomor
                        ? $armadaTerkunci->nama_kendaraan . ' (' . $armadaTerkunci->plat_nomor . ')'
                        : $armadaTerkunci->nama_kendaraan;

                    throw ValidationException::withMessages([
                        'tanggal_sewa' =>
                            $identitasUnit . ' sudah dipesan pada tanggal ' .
                            \Carbon\Carbon::parse($tanggal)->format('d-m-Y') .
                            '. Silakan pilih tanggal atau unit lain.',
                    ]);
                }
            }

            // Buat data pemesanan utama.
            $pesanan = Pemesanan::create([
                'id_customer' => session('user_id'),
                'id_armada' => $armadaTerkunci->id_armada,
                'tanggal_sewa' => $tanggalDipilih->first(),
                'durasi' => $tanggalDipilih->count(),
                'menggunakan_sopir' => (bool) (int) $d['menggunakan_sopir'],
                'total_biaya' =>
                    ($armadaTerkunci->harga_sewa + ((int) $d['menggunakan_sopir'] * 150000)) * $tanggalDipilih->count(),
                'layanan' => $d['layanan'],
                'alamat_antar' => $d['alamat_antar'] ?? null,
                'status' => 'Menunggu Pembayaran',
            ]);

            // Simpan setiap tanggal sewa sebagai baris terpisah.
            foreach ($tanggalDipilih as $tanggal) {
                $pesanan->tanggalPemesanan()->create([
                    'tanggal_sewa' => $tanggal,
                ]);
            }

            // Buat data pembayaran.
            Pembayaran::create([
                'id_pemesanan' => $pesanan->id_pemesanan,
                'metode_pembayaran' => $d['metode_pembayaran'],
                'status_pembayaran' => 'Menunggu',
            ]);

            return $pesanan;
        });

        return redirect()
            ->route('customer.orders')
            ->with(
                'success',
                'Pemesanan tersimpan. Silakan lanjutkan pembayaran. Nomor pesanan #' .
                $p->id_pemesanan
            );
    }
    /*
    |--------------------------------------------------------------------------
    | PROFIL CUSTOMER
    |--------------------------------------------------------------------------
    */

    public function customerProfile()
    {
        abort_unless(session('role') === 'customer', 403);

        $customer = Customer::findOrFail(session('user_id'));

        return view('customer.profil', compact('customer'));
    }

    public function updateCustomerProfile(Request $r)
    {
        abort_unless(session('role') === 'customer', 403);

        $customer = Customer::findOrFail(session('user_id'));

        $data = $r->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('Rental_kendaraan_customer', 'email')
                    ->ignore($customer->id_customer, 'id_customer'),
            ],
            'no_hp' => ['required', 'string', 'max:25'],
        ]);

        $customer->update($data);

        session([
            'user_name' => $customer->nama,
        ]);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function updateCustomerPassword(Request $r)
    {
        abort_unless(session('role') === 'customer', 403);

        $customer = Customer::findOrFail(session('user_id'));

        $data = $r->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        if (!Hash::check($data['password_lama'], $customer->password)) {
            return back()
                ->withErrors([
                    'password_lama' => 'Password lama yang kamu masukkan tidak sesuai.',
                ], 'password')
                ->withInput();
        }

        $customer->update([
            'password' => Hash::make($data['password_baru']),
        ]);

        return redirect()
            ->route('customer.profile')
            ->with('success_password', 'Password berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN
    |--------------------------------------------------------------------------
    */

    public function adminLoginForm()
    {
        if (session('role') === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('email', $credentials['email'])->first();

        if (!$admin) {
            if (Customer::where('email', $credentials['email'])->exists()) {
                return back()
                    ->withErrors([
                        'email' => 'Kamu tidak memiliki akses. Akun ini bukan akun Admin.',
                    ])
                    ->onlyInput('email');
            }

            return back()
                ->withErrors([
                    'email' => 'Email atau password Admin salah.',
                ])
                ->onlyInput('email');
        }

        if (!Hash::check($credentials['password'], $admin->password)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password Admin salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $request->session()->put([
            'user_id' => $admin->id_admin,
            'user_name' => $admin->nama,
            'role' => 'admin',
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function adminLogout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBATALAN PESANAN CUSTOMER
    |--------------------------------------------------------------------------
    */

    public function cancelBooking(Pemesanan $p)
    {
        abort_unless(
            session('role') === 'customer' &&
            $p->id_customer == session('user_id'),
            403
        );

        if (!in_array($p->status, [
            'Menunggu Pembayaran',
            'Menunggu Konfirmasi',
        ])) {
            return back()->withErrors([
                'status' => 'Pesanan yang sudah diproses tidak dapat dibatalkan.',
            ]);
        }

        DB::transaction(function () use ($p) {
            Armada::where('id_armada', $p->id_armada)
                ->lockForUpdate()
                ->first();

            $pesananTerkunci = Pemesanan::where(
                'id_pemesanan',
                $p->id_pemesanan
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($pesananTerkunci->status, [
                'Menunggu Pembayaran',
                'Menunggu Konfirmasi',
            ])) {
                $idSopir = $pesananTerkunci->id_sopir;
                $pesananTerkunci->update([
                    'status' => 'Dibatalkan',
                    'id_sopir' => null,
                ]);

                if ($idSopir) {
                    Sopir::where('id_sopir', $idSopir)->update(['status' => 'tersedia']);
                }
            }
        });

        return back()->with(
            'success',
            'Pesanan berhasil dibatalkan. Stok pada semua tanggal pilihan telah tersedia kembali.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        abort_unless(session('role') === 'admin', 403);

        $stats = [
            'armada' => Armada::count(),
            'customer' => Customer::count(),
            'pesanan' => Pemesanan::count(),
            'menunggu' => Pemesanan::where(
                'status',
                'Menunggu Pembayaran'
            )->count(),
        ];

        $orders = Pemesanan::with([
            'customer', 'armada', 'sopir', 'pembayaran', 'tanggalPemesanan',
        ])->orderBy('id_pemesanan', 'desc')->get();

        // Daftar sopir dihitung per pesanan berdasarkan semua tanggal sewa.
        foreach ($orders as $order) {
            $tanggalOrder = $order->tanggalPemesanan->pluck('tanggal_sewa')->map(fn ($t) => $t->toDateString())->all();
            $available = Sopir::where('status', 'tersedia')
                ->whereDoesntHave('pemesanans', function ($q) use ($tanggalOrder, $order) {
                    $q->where('status', '!=', 'Dibatalkan')
                      ->where('id_pemesanan', '!=', $order->id_pemesanan)
                      ->whereHas('tanggalPemesanan', function ($t) use ($tanggalOrder) {
                          $t->whereIn('tanggal_sewa', $tanggalOrder);
                      });
                })->get();
            if ($order->sopir && !$available->contains('id_sopir', $order->id_sopir)) {
                $available->prepend($order->sopir);
            }
            $order->setAttribute('available_sopirs', $available);
        }

        // Susun jadwal sopir untuk kalender Admin berdasarkan tanggal sewa.
        // Pesanan yang dibatalkan atau tidak menggunakan sopir tidak ditampilkan.
        $jadwalSopir = [];

        foreach ($orders as $order) {
            if (
                !$order->menggunakan_sopir ||
                !$order->sopir ||
                !$order->armada ||
                $order->status === 'Dibatalkan'
            ) {
                continue;
            }

            $tanggalTugas = $order->tanggalPemesanan->pluck('tanggal_sewa');

            // Cadangan untuk pesanan lama yang belum memiliki detail tanggal.
            if ($tanggalTugas->isEmpty() && $order->tanggal_sewa) {
                $awal = \Carbon\Carbon::parse($order->tanggal_sewa);
                for ($i = 0; $i < max(1, (int) $order->durasi); $i++) {
                    $tanggalTugas->push($awal->copy()->addDays($i));
                }
            }

            foreach ($tanggalTugas as $tanggal) {
                $keyTanggal = \Carbon\Carbon::parse($tanggal)->toDateString();
                $jadwalSopir[$keyTanggal][] = [
                    'sopir' => $order->sopir->nama,
                    'mobil' => $order->armada->nama_kendaraan,
                ];
            }
        }

        return view('admin.dashboard', compact('stats', 'orders', 'jadwalSopir'));
    }

    /*
    |--------------------------------------------------------------------------
    | KELOLA ARMADA
    |--------------------------------------------------------------------------
    */

    public function adminArmadas()
    {
        abort_unless(session('role') === 'admin', 403);

        $armadas = Armada::orderBy('id_armada', 'desc')->get();

        return view('admin.armada', compact('armadas'));
    }

    

    public function editArmada(Armada $armada)
    {
        abort_unless(session('role') === 'admin', 403);

        return view('admin.armada-edit', compact('armada'));
    }

    public function updateArmada(Request $r, Armada $armada)
    {
        abort_unless(session('role') === 'admin', 403);

        $r->merge([
            'plat_nomor' => $r->filled('plat_nomor')
                ? strtoupper(trim((string) $r->input('plat_nomor')))
                : null,
        ]);

        $data = $r->validate([
            'nama_kendaraan' => 'required|string|max:120',
            'tipe' => 'required|string|max:50',
            'harga_sewa' => 'required|numeric|min:0',
            'transmisi' => 'required|string|max:40',
            'warna' => 'required|string|max:30',
            'estimasi_kapasitas' => 'required|integer|min:1|max:50',
            'tahun_kendaraan' => 'required|integer|min:1950|max:' . now()->year,
            'catatan' => 'nullable|string|max:1000',
            'plat_nomor' => [
                'required', 'string', 'max:20',
                Rule::unique('Rental_kendaraan_armada', 'plat_nomor')->ignore($armada->id_armada, 'id_armada'),
            ],
            'status_ketersediaan' => 'required|in:tersedia,disewa,perawatan',
            'gambar' => 'nullable|string|max:1000',
        ]);

        if (!empty($data['gambar'])) {
            $data['gambar'] = $this->formatGoogleDriveUrl($data['gambar']);
        }

        $data['stok'] = 1;
        $armada->update($data);

        return redirect()->route('admin.armada')->with('success', 'Data unit armada berhasil diperbarui.');
    }

    public function deleteArmada(Armada $armada)
    {
        abort_unless(session('role') === 'admin', 403);

        if ($armada->pemesanans()->exists()) {
            return back()->withErrors([
                'armada' => 'Armada memiliki riwayat pemesanan dan tidak dapat dihapus.',
            ]);
        }

        $armada->delete();

        return back()->with('success', 'Armada dihapus.');
    }

public function updateArmadaStatus(Request $r, Armada $armada)
{
    abort_unless(session('role') === 'admin', 403);

    $data = $r->validate([
        'status_ketersediaan' => [
            'required',
            'in:tersedia,disewa,perawatan',
        ],
    ]);

    $armada->update([
        'status_ketersediaan' => $data['status_ketersediaan'],
    ]);

    return back()->with(
        'success',
        'Status kendaraan berhasil diperbarui.'
    );
}

    /*
    |--------------------------------------------------------------------------
    | UPDATE PESANAN OLEH ADMIN
    |--------------------------------------------------------------------------
    */

    public function updateOrder(Request $r, Pemesanan $p)
    {
        abort_unless(session('role') === 'admin', 403);

        $d = $r->validate([
            'status' => [
                'required',
                'in:Menunggu Pembayaran,Menunggu Konfirmasi,Dikonfirmasi,Dalam Perjalanan,Selesai,Dibatalkan',
            ],

            'id_sopir' => [
                'nullable',
                'exists:Rental_kendaraan_sopir,id_sopir',
            ],

            'status_pembayaran' => [
                'nullable',
                'in:Menunggu,Dibayar,Ditolak',
            ],
        ]);

        DB::transaction(function () use ($d, $p) {
            $statusBerjalan = ['Dikonfirmasi', 'Dalam Perjalanan', 'Selesai'];
            $statusPembayaranForm = $d['status_pembayaran'] ?? null;
            $pembayaranSaatIni = $p->pembayaran()->first();
            $statusPembayaranEfektif = $statusPembayaranForm ?? ($pembayaranSaatIni->status_pembayaran ?? null);

            if (in_array($d['status'], $statusBerjalan, true) && $statusPembayaranEfektif !== 'Dibayar') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan harus memiliki pembayaran berstatus Dibayar sebelum dikonfirmasi.',
                ]);
            }

            if ($d['status'] !== 'Dibatalkan' && $statusPembayaranEfektif !== 'Dibayar' && !empty($d['id_sopir'])) {
                throw ValidationException::withMessages([
                    'id_sopir' => 'Supir hanya dapat ditugaskan setelah pembayaran dikonfirmasi.',
                ]);
            }

            // Kunci data armada.
            $armada = Armada::where(
                'id_armada',
                $p->id_armada
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Ambil ulang data pesanan dengan row lock.
            $pesanan = Pemesanan::where(
                'id_pemesanan',
                $p->id_pemesanan
            )
                ->lockForUpdate()
                ->firstOrFail();

            $transisiDiizinkan = [
                'Menunggu Pembayaran' => ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Dibatalkan'],
                'Menunggu Konfirmasi' => ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Dibatalkan'],
                'Dikonfirmasi' => ['Dikonfirmasi', 'Dalam Perjalanan', 'Dibatalkan'],
                'Dalam Perjalanan' => ['Dalam Perjalanan', 'Selesai', 'Dibatalkan'],
                'Selesai' => ['Selesai'],
                'Dibatalkan' => ['Dibatalkan', 'Menunggu Pembayaran', 'Menunggu Konfirmasi'],
            ];

            if (!in_array($d['status'], $transisiDiizinkan[$pesanan->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak sesuai alur proses.',
                ]);
            }

            // Jika pesanan dibatalkan lalu diaktifkan kembali,
            // periksa ketersediaan stok pada setiap tanggal.
            if (
                $pesanan->status === 'Dibatalkan' &&
                $d['status'] !== 'Dibatalkan'
            ) {
                $tanggalPesanan = DB::table(
                    'Rental_kendaraan_tanggal_pemesanan'
                )
                    ->where('id_pemesanan', $pesanan->id_pemesanan)
                    ->whereDate(
                        'tanggal_sewa',
                        '>=',
                        now()->toDateString()
                    )
                    ->pluck('tanggal_sewa');

                $terpakai = DB::table(
                    'Rental_kendaraan_tanggal_pemesanan as tp'
                )
                    ->join(
                        'Rental_kendaraan_pemesanan as p',
                        'p.id_pemesanan',
                        '=',
                        'tp.id_pemesanan'
                    )
                    ->where('p.id_armada', $armada->id_armada)
                    ->where(function ($query) {
                        $query->where('p.status', '!=', 'Dibatalkan')
                            ->where(function ($active) {
                                $active->where('p.status', '!=', 'Menunggu Pembayaran')
                                    ->orWhere('p.created_at', '>', now()->subMinutes(15));
                            });
                    })
                    ->whereIn('tp.tanggal_sewa', $tanggalPesanan)
                    ->selectRaw('tp.tanggal_sewa, COUNT(*) as jumlah')
                    ->groupBy('tp.tanggal_sewa')
                    ->get()
                    ->keyBy('tanggal_sewa');

                foreach ($tanggalPesanan as $tanggal) {
                    $barisTerpakai = $terpakai->get($tanggal);
                    $jumlahTerpakai = (int) ($barisTerpakai->jumlah ?? 0);

                    if ($jumlahTerpakai >= 1) {
                        throw ValidationException::withMessages([
                            'status' =>
                                'Pesanan tidak dapat diaktifkan kembali karena unit sudah dipesan pada tanggal ' .
                                \Carbon\Carbon::parse($tanggal)->format('d-m-Y') . '.',
                        ]);
                    }
                }
            }

            // Pastikan sopir yang dipilih tidak memiliki jadwal pada tanggal pesanan ini.
            if (!empty($d['id_sopir']) && !$pesanan->menggunakan_sopir) {
                throw ValidationException::withMessages([
                    'id_sopir' => 'Pesanan ini tidak menggunakan layanan supir.',
                ]);
            }

            if (!empty($d['id_sopir']) && $pesanan->menggunakan_sopir) {
                $supirDipilih = Sopir::where('id_sopir', $d['id_sopir'])->lockForUpdate()->firstOrFail();
                if ($supirDipilih->status !== 'tersedia' && (int) $pesanan->id_sopir !== (int) $supirDipilih->id_sopir) {
                    throw ValidationException::withMessages([
                        'id_sopir' => 'Supir tidak berstatus tersedia. Pilih supir lain.',
                    ]);
                }
                $tanggalOrder = DB::table('Rental_kendaraan_tanggal_pemesanan')
                    ->where('id_pemesanan', $pesanan->id_pemesanan)
                    ->pluck('tanggal_sewa');
                $bentrok = Pemesanan::where('id_sopir', $d['id_sopir'])
                    ->where('id_pemesanan', '!=', $pesanan->id_pemesanan)
                    ->where('status', '!=', 'Dibatalkan')
                    ->whereHas('tanggalPemesanan', function ($q) use ($tanggalOrder) {
                        $q->whereIn('tanggal_sewa', $tanggalOrder);
                    })->exists();
                if ($bentrok) {
                    throw ValidationException::withMessages([
                        'id_sopir' => 'Supir sudah memiliki tugas pada salah satu tanggal penyewaan ini. Pilih supir lain.',
                    ]);
                }
            }

            if ($pesanan->menggunakan_sopir && empty($d['id_sopir']) && $d['status'] !== 'Dibatalkan') {
                // Boleh menyimpan status lain tanpa penugasan? Tidak: admin wajib menentukan sopir.
                throw ValidationException::withMessages([
                    'id_sopir' => 'Pilih supir untuk pesanan yang menggunakan layanan supir.',
                ]);
            }

            // Pesanan dibatalkan tidak boleh tetap memiliki penugasan sopir.
            $idSopirLama = $pesanan->id_sopir;
            $idSopirBaru = $d['status'] === 'Dibatalkan'
                ? null
                : (array_key_exists('id_sopir', $d) ? ($d['id_sopir'] ?: null) : $pesanan->id_sopir);

            $pesanan->update([
                'status' => $d['status'],
                'id_sopir' => $idSopirBaru,
            ]);

            if ($idSopirBaru) {
                Sopir::where('id_sopir', $idSopirBaru)->update([
                    'status' => in_array($d['status'], ['Dikonfirmasi', 'Dalam Perjalanan'], true)
                        ? 'bertugas'
                        : 'tersedia',
                ]);
            }

            if ($idSopirLama && (int) $idSopirLama !== (int) $idSopirBaru) {
                $masihBertugas = Pemesanan::where('id_sopir', $idSopirLama)
                    ->whereIn('status', ['Dikonfirmasi', 'Dalam Perjalanan'])
                    ->exists();

                if (!$masihBertugas) {
                    Sopir::where('id_sopir', $idSopirLama)->update(['status' => 'tersedia']);
                }
            }

            // Perbarui status pembayaran jika dikirim dari form admin.
            if (isset($d['status_pembayaran'])) {
                $pembayaran = $pesanan->pembayaran()->first();

                if ($pembayaran) {
                    $pembayaran->update([
                        'status_pembayaran' => $d['status_pembayaran'],
                        'tanggal_bayar' =>
                            $d['status_pembayaran'] === 'Dibayar'
                                ? now()
                                : $pembayaran->tanggal_bayar,
                    ]);
                }
            }
        });

        return back()->with(
            'success',
            'Pesanan berhasil diperbarui.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KELOLA SOPIR
    |--------------------------------------------------------------------------
    */

    public function drivers()
    {
        abort_unless(session('role') === 'admin', 403);

        $sopirs = Sopir::orderBy('id_sopir', 'desc')->get();

        return view('admin.sopir', compact('sopirs'));
    }

    public function saveDriver(Request $r)
    {
        abort_unless(session('role') === 'admin', 403);

        $d = $r->validate([
            'nama' => 'required|string|max:120',
            'no_hp' => 'required|string|max:25',
            'alamat' => 'nullable|string|max:500',
            'status' => 'required|in:tersedia,bertugas,nonaktif',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('Rental_kendaraan_sopir', 'email'),
            ],
            'password' => 'required|string|min:8',
        ]);

        $passwordAwal = $d['password'];
        $d['password'] = Hash::make($passwordAwal);

        Sopir::create($d);

        return back()
            ->with('success', 'Data sopir berhasil ditambahkan.')
            ->with('driver_credentials', [
                'email' => $d['email'],
                'password' => $passwordAwal,
            ]);
    }

    public function resetDriverPassword(Sopir $sopir)
    {
        abort_unless(session('role') === 'admin', 403);

        $temporaryPassword = 'Supir-' . random_int(100000, 999999);
        $sopir->update([
            'password' => Hash::make($temporaryPassword),
        ]);

        return back()
            ->with('success', 'Password supir berhasil direset.')
            ->with('driver_credentials', [
                'email' => $sopir->email,
                'password' => $temporaryPassword,
            ]);
    }

    public function deleteDriver(Sopir $sopir)
    {
        abort_unless(session('role') === 'admin', 403);

        if (
            $sopir->pemesanans()
                ->whereIn('status', ['Dikonfirmasi', 'Dalam Perjalanan'])
                ->exists()
        ) {
            return back()->withErrors([
                'sopir' => 'Sopir sedang bertugas dan tidak dapat dihapus.',
            ]);
        }

        $sopir->delete();

        return back()->with('success', 'Data sopir dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | PESANAN CUSTOMER
    |--------------------------------------------------------------------------
    | PENTING: customerOrders hanya boleh ada SATU KALI di controller ini.
    */

    public function customerOrders()
{
    abort_unless(session('role') === 'customer', 403);

    $orders = Pemesanan::with([
        'armada',
        'sopir',
        'pembayaran',
        'tanggalPemesanan',
    ])
        ->where('id_customer', session('user_id'))
        ->orderBy('id_pemesanan', 'desc')
        ->get();

    foreach ($orders as $order) {
        if ($order->status === 'Menunggu Pembayaran') {
            $this->syncMidtransStatus($order);
        }
    }

    $this->expirePendingPayments();

    $orders = Pemesanan::with([
        'armada',
        'sopir',
        'pembayaran',
        'tanggalPemesanan',
    ])
        ->where('id_customer', session('user_id'))
        ->orderBy('id_pemesanan', 'desc')
        ->get();

    return view('pemesanan.index', compact('orders'));
}

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN CUSTOMER
    |--------------------------------------------------------------------------
    */

    public function customerOrderDetail(Pemesanan $p)
    {
        abort_unless(
            session('role') === 'customer' &&
            (int) $p->id_customer === (int) session('user_id'),
            403
        );

        $p->load('pembayaran');
        if ($p->status === 'Menunggu Pembayaran') {
            $this->syncMidtransStatus($p);
        }

        $this->expirePendingPayments();
        $p->load(['armada', 'sopir', 'pembayaran', 'tanggalPemesanan']);

        return view('pemesanan.detail', [
            'order' => $p,
            'pickupAddress' => 'Jl. Maguwo Raya No. 18, Depok, Sleman, Yogyakarta',
            'pickupHours' => 'Setiap hari, pukul 08.00–20.00 WIB',
            'pickupPhone' => '0812-3456-7890',
        ]);
    }

    private function expirePendingPayments(): void
    {
        Pemesanan::where('status', 'Menunggu Pembayaran')
            ->where('created_at', '<=', now()->subMinutes(15))
            ->update([
                'status' => 'Dibatalkan',
                'id_sopir' => null,
            ]);
    }

    public function pay(Request $r, Pemesanan $p)
    {
        abort_unless(
            session('role') === 'customer' &&
            $p->id_customer == session('user_id'),
            403
        );

        $d = $r->validate([
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,QRIS',
        ]);

        if (
            $p->status === 'Menunggu Pembayaran'
            && $p->created_at
            && $p->created_at->lte(now()->subMinutes(15))
        ) {
            $p->update([
                'status' => 'Dibatalkan',
                'id_sopir' => null,
            ]);

            return back()->withErrors([
                'pembayaran' => 'Batas waktu pembayaran telah habis. Pesanan dibatalkan.',
            ]);
        }

        if ($p->status !== 'Menunggu Pembayaran') {
            return back()->withErrors([
                'pembayaran' => 'Pembayaran hanya dapat dilakukan saat pesanan menunggu pembayaran.',
            ]);
        }

        $pembayaran = $p->pembayaran;

        if (!$pembayaran) {
            return back()->withErrors([
                'pembayaran' => 'Data pembayaran untuk pesanan ini tidak ditemukan. Hubungi admin.',
            ]);
        }

        $serverKey = trim((string) (config('midtrans.server_key') ?: env('MIDTRANS_SERVER_KEY')));

        if (empty($serverKey)) {
            return back()->withErrors([
                'pembayaran' => 'Server Key Midtrans belum terbaca. Pastikan MIDTRANS_SERVER_KEY ada di .env dan config/midtrans.php.',
            ]);
        }

        $grossAmount = (int) round((float) $p->total_biaya);
        if ($grossAmount <= 0) {
            return back()->withErrors([
                'pembayaran' => 'Total biaya pesanan tidak valid untuk diproses ke Midtrans.',
            ]);
        }

        Config::$serverKey    = $serverKey;
        Config::$isProduction = (bool) (config('midtrans.is_production') ?? false);
        Config::$isSanitized  = (bool) (config('midtrans.is_sanitized') ?? true);
        Config::$is3ds        = (bool) (config('midtrans.is_3ds') ?? true);

        // Order ID unik setiap kali Snap dibuat agar tidak ditolak Midtrans sebagai duplicate order_id
        $orderId = 'SEWA-' . $p->id_pemesanan . '-' . time();
        session(["midtrans_order_id_{$p->id_pemesanan}" => $orderId]);

        $pembayaran->update([
            'metode_pembayaran' => $d['metode_pembayaran'],
            'status_pembayaran' => 'Menunggu',
        ]);

        $customer = $p->customer;

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $customer->nama ?? 'Customer',
                'email'      => $customer->email ?? 'customer@example.com',
                'phone'      => $customer->no_hp ?? '081234567890',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('pembayaran.snap', compact('p', 'pembayaran', 'snapToken', 'orderId'));
    }

    public function syncPayment(Request $request, Pemesanan $p)
{
    abort_unless(
        session('role') === 'customer' &&
        (int) $p->id_customer === (int) session('user_id'),
        403
    );

    $p->load('pembayaran');
    $berhasil = $this->syncMidtransStatus($p, $request->query('order_id'));

    if ($berhasil) {
        return redirect()
            ->route('customer.orders')
            ->with('success', 'Pembayaran berhasil dikonfirmasi oleh Midtrans. Menunggu verifikasi admin.');
    }

    return redirect()->route('customer.orders');
}

private function syncMidtransStatus(Pemesanan $pesanan, ?string $orderId = null): bool
{
    $orderId = $orderId ?: session("midtrans_order_id_{$pesanan->id_pemesanan}");

    if (!$orderId || !$pesanan->pembayaran) {
        return false;
    }

    $serverKey = trim((string) (config('midtrans.server_key') ?: env('MIDTRANS_SERVER_KEY')));
    if (empty($serverKey)) {
        return false;
    }

    Config::$serverKey    = $serverKey;
    Config::$isProduction = (bool) (config('midtrans.is_production') ?? false);
    Config::$isSanitized  = (bool) (config('midtrans.is_sanitized') ?? true);
    Config::$is3ds        = (bool) (config('midtrans.is_3ds') ?? true);

    try {
        $status = Transaction::status($orderId);
        $transactionStatus = $status->transaction_status ?? null;
        $fraudStatus       = $status->fraud_status ?? null;

        if (
            $transactionStatus === 'settlement' ||
            ($transactionStatus === 'capture' && $fraudStatus === 'accept')
        ) {
            $pesanan->pembayaran->update([
                'status_pembayaran' => 'Dibayar',
                'tanggal_bayar'     => $pesanan->pembayaran->tanggal_bayar ?? now(),
            ]);

            if (in_array($pesanan->status, ['Menunggu Pembayaran', 'Dibatalkan'], true)) {
                $pesanan->update(['status' => 'Menunggu Konfirmasi']);
            }

            session()->forget("midtrans_order_id_{$pesanan->id_pemesanan}");
            return true;
        }
    } catch (\Throwable $e) {
        // Abaikan jika transaksi belum dibuat/dibayar di Midtrans
    }

    return false;
}

    public function midtransCallback(Request $request)
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = (bool) config('midtrans.is_sanitized');
        Config::$is3ds        = (bool) config('midtrans.is_3ds');

        $notif = new Notification();

        $transactionStatus = $notif->transaction_status;
        $fraudStatus       = $notif->fraud_status;
        $orderId           = $notif->order_id;

        // Ambil id_pemesanan dari format SEWA-{id_pemesanan}-{timestamp}
        $parts       = explode('-', $orderId);
        $idPemesanan = $parts[1] ?? null;

        $pesanan = Pemesanan::with('pembayaran')->find($idPemesanan);

        if (!$pesanan || !$pesanan->pembayaran) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        $pembayaran = $pesanan->pembayaran;

        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
            $pembayaran->update([
                'status_pembayaran' => 'Dibayar',
                'tanggal_bayar'     => $pembayaran->tanggal_bayar ?? now(),
            ]);
            $pesanan->update(['status' => 'Menunggu Konfirmasi']);
        } elseif ($transactionStatus === 'settlement') {
            $pembayaran->update([
                'status_pembayaran' => 'Dibayar',
                'tanggal_bayar'     => $pembayaran->tanggal_bayar ?? now(),
            ]);
            $pesanan->update(['status' => 'Menunggu Konfirmasi']);
        } elseif ($transactionStatus === 'pending') {
            $pembayaran->update(['status_pembayaran' => 'Menunggu']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $idSopir = $pesanan->id_sopir;
            $pembayaran->update(['status_pembayaran' => 'Ditolak']);
            $pesanan->update([
                'status' => 'Dibatalkan',
                'id_sopir' => null,
            ]);

            if ($idSopir) {
                Sopir::where('id_sopir', $idSopir)->update(['status' => 'tersedia']);
            }
        }

        return response()->json(['message' => 'OK']);
    }


    public function rentalReports(Request $request)
    {
        abort_unless(session('role') === 'admin', 403);

        $filters = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'nullable|in:Menunggu Pembayaran,Menunggu Konfirmasi,Dikonfirmasi,Dalam Perjalanan,Selesai,Dibatalkan',
        ]);

        // Laporan keuangan hanya memuat pesanan yang pembayarannya sudah Dibayar.
        $query = Pemesanan::with([
            'customer',
            'armada',
            'sopir',
            'pembayaran',
            'tanggalPemesanan',
        ])->whereHas('pembayaran', function ($q) {
            $q->where('status_pembayaran', 'Dibayar');
        });

        // Filter tanggal berdasarkan tanggal-tanggal sewa yang benar-benar dipilih.
        // Pesanan lama yang belum memiliki detail tanggal memakai tanggal_sewa + durasi.
        if (!empty($filters['tanggal_mulai']) || !empty($filters['tanggal_selesai'])) {
            $tanggalMulai = $filters['tanggal_mulai'] ?? null;
            $tanggalSelesai = $filters['tanggal_selesai'] ?? null;

            $query->where(function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereHas('tanggalPemesanan', function ($tanggalQuery) use ($tanggalMulai, $tanggalSelesai) {
                    if ($tanggalMulai) {
                        $tanggalQuery->whereDate('tanggal_sewa', '>=', $tanggalMulai);
                    }
                    if ($tanggalSelesai) {
                        $tanggalQuery->whereDate('tanggal_sewa', '<=', $tanggalSelesai);
                    }
                });

                $q->orWhere(function ($legacyQuery) use ($tanggalMulai, $tanggalSelesai) {
                    $legacyQuery->whereDoesntHave('tanggalPemesanan');
                    if ($tanggalSelesai) {
                        $legacyQuery->whereDate('tanggal_sewa', '<=', $tanggalSelesai);
                    }
                    // Filter tanggal mulai dilakukan setelah query menggunakan Carbon.
                    // Ini menghindari DATE_ADD/INTERVAL yang berbeda antar database.
                });
            });
        }

        // Filter status penyewaan bersifat tambahan; syarat pembayaran Dibayar tetap berlaku.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $orders = $query->orderBy('id_pemesanan', 'desc')->get();

        $totalFeeArmada = 0;
        $totalFeeSupir = 0;
        $totalPendapatan = 0;

        foreach ($orders as $order) {
            // Ambil semua tanggal sewa dari tabel detail.
            $semuaTanggal = $order->tanggalPemesanan
                ->map(function ($detail) {
                    return \Carbon\Carbon::parse($detail->tanggal_sewa)->toDateString();
                })
                ->unique()
                ->sort()
                ->values();

            // Data lama: bentuk tanggal dari tanggal_sewa dan durasi jika detail kosong.
            if ($semuaTanggal->isEmpty() && $order->tanggal_sewa) {
                $tanggalAwal = \Carbon\Carbon::parse($order->tanggal_sewa);
                $durasi = max(1, (int) ($order->durasi ?? 1));

                for ($i = 0; $i < $durasi; $i++) {
                    $semuaTanggal->push($tanggalAwal->copy()->addDays($i)->toDateString());
                }
            }

            $jumlahHariTotal = max(1, $semuaTanggal->count());

            // Tentukan berapa hari dari pesanan ini yang masuk periode laporan.
            $tanggalDalamPeriode = $semuaTanggal->filter(function ($tanggal) use ($filters) {
                if (!empty($filters['tanggal_mulai']) && $tanggal < $filters['tanggal_mulai']) {
                    return false;
                }
                if (!empty($filters['tanggal_selesai']) && $tanggal > $filters['tanggal_selesai']) {
                    return false;
                }
                return true;
            });

            $jumlahHariLaporan = $tanggalDalamPeriode->count();
            if ($jumlahHariLaporan === 0) {
                continue;
            }

            // Harga saat transaksi dibuat: (harga armada + fee sopir jika dipilih) x hari.
            // Fee sopir pada sistem ini adalah Rp150.000 per hari.
            $totalBiayaPesanan = (float) ($order->total_biaya ?? 0);
            $feeSupirPerHari = $order->menggunakan_sopir ? 150000 : 0;
            $feeSupirSeluruhHari = $feeSupirPerHari * $jumlahHariTotal;

            // Karena total_biaya saat pemesanan hanya terdiri dari armada + sopir,
            // pendapatan armada adalah total transaksi dikurangi seluruh fee sopir.
            $pendapatanArmadaSeluruhHari = max(0, $totalBiayaPesanan - $feeSupirSeluruhHari);

            // Jika filter hanya mengambil sebagian tanggal, alokasikan nilai per hari.
            $pendapatanArmadaPeriode = (int) round(
                $pendapatanArmadaSeluruhHari * $jumlahHariLaporan / $jumlahHariTotal
            );
            $feeSupirPeriode = $feeSupirPerHari * $jumlahHariLaporan;
            $totalPendapatanPeriode = $pendapatanArmadaPeriode + $feeSupirPeriode;

            // Nilai khusus untuk ditampilkan pada tabel laporan.
            $order->setAttribute('pendapatan_armada_laporan', $pendapatanArmadaPeriode);
            $order->setAttribute('fee_supir_laporan', $feeSupirPeriode);
            $order->setAttribute('total_pendapatan_laporan', $totalPendapatanPeriode);
            $order->setAttribute('jumlah_hari_laporan', $jumlahHariLaporan);

            $totalFeeArmada += $pendapatanArmadaPeriode;
            $totalFeeSupir += $feeSupirPeriode;
            $totalPendapatan += $totalPendapatanPeriode;
        }

        // Pastikan jumlah pesanan sesuai data yang benar-benar ditampilkan pada laporan.
        $orders = $orders->filter(function ($order) {
            return $order->getAttribute('total_pendapatan_laporan') !== null;
        })->values();

        $totalPemesanan = $orders->count();

        $paidOrders = $orders->filter(function ($order) {
            return $order->pembayaran &&
                $order->pembayaran->status_pembayaran === 'Dibayar';
        });

        $totalPendapatan = $paidOrders->sum('total_biaya');

        $totalFeeArmada = $paidOrders->sum(function ($order) {
            $hargaArmada = (float) ($order->armada?->harga_sewa ?? 0);
            $durasi = (int) ($order->durasi ?? 0);

            return $hargaArmada > 0 && $durasi > 0
                ? min((float) $order->total_biaya, $hargaArmada * $durasi)
                : (float) $order->total_biaya;
        });

        $totalFeeSupir = max(0, (float) $totalPendapatan - (float) $totalFeeArmada);

        $pemesananAktif = $orders
            ->whereIn('status', ['Dikonfirmasi', 'Dalam Perjalanan'])
            ->count();

        $pemesananMenunggu = $orders
            ->whereIn('status', ['Menunggu Pembayaran', 'Menunggu Konfirmasi'])
            ->count();

        return view('admin.laporan', compact(
            'orders',
            'filters',
            'totalPemesanan',
            'totalFeeArmada',
            'totalFeeSupir',
            'totalPendapatan',
            'totalFeeSupir',
            'totalFeeArmada',
            'pemesananAktif',
            'pemesananMenunggu'
        ));
    }

    public function saveArmada(Request $r)
    {
        abort_unless(session('role') === 'admin', 403);

        $r->merge([
            'plat_nomor' => $r->filled('plat_nomor')
                ? strtoupper(trim((string) $r->input('plat_nomor')))
                : null,
        ]);

        $d = $r->validate([
            'nama_kendaraan' => 'required|string|max:120',
            'tipe' => 'required|string|max:50',
            'harga_sewa' => 'required|numeric|min:0',
            'transmisi' => 'required|string|max:40',
            'warna' => 'required|string|max:30',
            'estimasi_kapasitas' => 'required|integer|min:1|max:50',
            'tahun_kendaraan' => 'required|integer|min:1950|max:' . now()->year,
            'catatan' => 'nullable|string|max:1000',
            'plat_nomor' => [
                'required',
                'string',
                'max:20',
                Rule::unique('Rental_kendaraan_armada', 'plat_nomor'),
            ],
            'status_ketersediaan' => 'required|in:tersedia,disewa,perawatan',
            'gambar' => 'nullable|string|max:1000',
        ], [
            'plat_nomor.required' => 'Plat nomor wajib diisi karena 1 data mewakili 1 unit fisik.',
            'plat_nomor.unique' => 'Plat nomor tersebut sudah terdaftar pada unit armada lain.',
        ]);

        if (!empty($d['gambar'])) {
            $d['gambar'] = $this->formatGoogleDriveUrl($d['gambar']);
        }

        Armada::create($d);

        return back()->with('success', 'Unit armada berhasil ditambahkan.');
    }

    private function formatGoogleDriveUrl(string $url): string
    {
        if (preg_match('~drive\.google\.com/file/d/([a-zA-Z0-9_-]+)~', $url, $matches)) {
            return 'https://drive.google.com/thumbnail?id=' . $matches[1] . '&sz=w1000';
        }

        if (preg_match('~[?&]id=([a-zA-Z0-9_-]+)~', $url, $matches)) {
            return 'https://drive.google.com/thumbnail?id=' . $matches[1] . '&sz=w1000';
        }

        return $url;
    }
}