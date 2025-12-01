<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\JenisDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class PublicController extends Controller
{
    // Landing / Perpustakaan Publik
    public function landing(Request $request)
    {
        // Query utama utk list + pagination
        $query = Dokumen::orderBy('tgl_upd', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('nama_dokumen', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        // Pagination 12 item per halaman, query string ikut (search tetap kebawa)
        $books = $query->paginate(12)->withQueryString();

        // Buku terbaru khusus untuk carousel (selalu ambil 8 paling baru)
        $latestBooks = Dokumen::orderBy('tgl_upd', 'desc')
            ->take(8)
            ->get();

        $jenis = JenisDokumen::all();

        return view('public.landing', compact('books', 'latestBooks', 'jenis'));
    }
public function chatBot(Request $request)
{
    $text  = trim($request->input('message', ''));
    $lower = Str::lower($text);

    // Default jawaban kalau nggak ketemu apa-apa / di luar domain
    $reply = 'Si Per hanya bisa menjawab hal yang berkaitan dengan perpustakaan dan koleksi dokumen di RSUD Simpang Lima Gumul. '
            .'Coba sebutkan judul, penulis, tahun terbit, jenis, atau topik bukunya ya.';

    // Kosong
    if ($text === '') {
        return response()->json([
            'reply' => 'Halo, saya Si Per 🤖. Saya bisa bantu cari judul, penulis, tahun terbit, sinopsis, topik, dan jumlah buku di perpustakaan RSUD Simpang Lima Gumul.'
        ]);
    }

    /**
     * 0. Salam & perkenalan / bantuan
     */
    if (Str::contains($lower, ['halo','hai','assalamualaikum','assalamu\'alaikum','pagi','siang','malam','selamat pagi','selamat siang','selamat malam'])) {
        return response()->json([
            'reply' => "Halo juga 👋\nSaya Si Per, chatbot perpustakaan RSUD SLG.\n\nContoh yang bisa kamu tanyakan:\n"
                ."- \"Dokter Anna nulis buku apa aja?\"\n"
                ."- \"Siapa penulis buku Panduan Diabetes?\"\n"
                ."- \"Buku Pedoman ICU terbit tahun berapa?\"\n"
                ."- \"Sinopsis buku DCS apa?\"\n"
                ."- \"Ada buku tentang stroke?\"\n"
                ."- \"Ada berapa buku karya dr Budi?\""
        ]);
    }

    if (Str::contains($lower, ['apa itu si per','si per itu apa','siapa si per','kamu siapa','chatbot apa ini','bisa apa saja','bisa apa aja','bisa apa si per','contoh pertanyaan'])) {
        return response()->json([
            'reply' => "Saya Si Per 🤖, chatbot perpustakaan digital RSUD Simpang Lima Gumul.\n\n"
                ."Saya bisa membantu:\n"
                ."- Mencari buku berdasarkan penulis (\"Dokter Anna nulis buku apa aja?\")\n"
                ."- Mengetahui penulis buku tertentu (\"Siapa penulis buku Panduan Diabetes?\")\n"
                ."- Mengetahui tahun terbit (\"Buku Pedoman ICU terbit tahun berapa?\")\n"
                ."- Menampilkan sinopsis (\"Sinopsis buku DCS apa?\")\n"
                ."- Mencari buku berdasarkan topik (\"Ada buku tentang stroke?\")\n"
                ."- Menghitung jumlah buku tertentu (\"Ada berapa buku karya dr Budi?\")\n"
                ."- Menampilkan buku terbaru & contoh koleksi"
        ]);
    }

    /**
     * Helper: ambil judul dari kutip atau setelah kata "buku"
     */
    $extractTitle = function (string $src) {
        // dalam tanda kutip
        if (preg_match('/"([^"]+)"/u', $src, $m)) {
            return trim($m[1]);
        }
        // setelah kata "buku"
        if (preg_match('/buku\s+(.+)/iu', $src, $m)) {
            $t = trim($m[1]);
            $t = preg_replace('/(terbit.*|tahun.*|kapan.*|siapa.*|sinopsis.*|ringkasan.*|tentang.*|isi.*|\?)$/iu', '', $t);
            return trim($t);
        }
        return null;
    };

    /**
     * Helper: ambil nama orang (dokter/penulis) dari kalimat
     */
    $extractName = function (string $src) {
        if (preg_match('/dokter\s+([a-z0-9\s\.]+)/iu', $src, $m)) {
            return trim($m[1]);
        }
        if (preg_match('/dr\.?\s+([a-z0-9\s\.]+)/iu', $src, $m)) {
            return trim($m[1]);
        }
        if (preg_match('/oleh\s+([a-z0-9\s\.]+)/iu', $src, $m)) {
            return trim($m[1]);
        }
        return null;
    };

    /**
     * 1. "Dokter X nulis buku apa aja", "buku karya X apa saja"
     */
    if (Str::contains($lower, ['nulis buku apa', 'menulis buku apa', 'buku apa aja', 'buku apa saja', 'karya apa saja', 'karya apa aja'])) {
        $name = $extractName($text);
        if ($name) {
            $books = Dokumen::where('penulis', 'like', '%' . $name . '%')->get();
            if ($books->isEmpty()) {
                $reply = "Belum ada data buku dengan penulis bernama \"$name\" di perpustakaan ini.";
            } else {
                $titles = $books->pluck('nama_dokumen')->filter()->values()->all();
                $list   = collect($titles)->take(6)->map(fn($t) => '- ' . $t)->implode("\n");
                $reply  = "Berikut beberapa buku yang ditulis oleh \"$name\":\n" . $list;
                if (count($titles) > 6) {
                    $reply .= "\n(+" . (count($titles) - 6) . " judul lainnya)";
                }
            }
            return response()->json(['reply' => $reply]);
        }
    }

    /**
     * 2. "Ada berapa buku karya dr X" / "berapa banyak buku dr X"
     */
    if (Str::contains($lower, ['ada berapa buku', 'berapa banyak buku']) && Str::contains($lower, ['dr', 'dokter','karya'])) {
        $name = $extractName($text);
        if ($name) {
            $count = Dokumen::where('penulis', 'like', '%' . $name . '%')->count();
            if ($count === 0) {
                $reply = "Belum ada buku karya \"$name\" di perpustakaan ini.";
            } else {
                $reply = "Saat ini ada {$count} buku yang tercatat dengan penulis \"$name\".";
            }
            return response()->json(['reply' => $reply]);
        }
    }

    /**
     * 3. "Siapa penulis buku X"
     */
    if (Str::contains($lower, ['siapa penulis', 'penulis buku'])) {
        $title = $extractTitle($text);
        if ($title) {
            $book = Dokumen::where('nama_dokumen', 'like', '%' . $title . '%')
                ->orderBy('tgl_upd', 'desc')
                ->first();
            if ($book) {
                if ($book->penulis) {
                    $reply = "Penulis buku \"{$book->nama_dokumen}\" adalah {$book->penulis}.";
                } else {
                    $reply = "Buku \"{$book->nama_dokumen}\" terdaftar, tetapi kolom penulisnya belum diisi.";
                }
            } else {
                $reply = "Si Per belum menemukan buku dengan judul yang mirip \"$title\".";
            }
        } else {
            $reply = 'Sebutkan judul bukunya, misalnya: "Siapa penulis buku Panduan Diabetes?"';
        }
        return response()->json(['reply' => $reply]);
    }

    /**
     * 4. Tahun terbit: "buku X terbit tahun berapa / kapan terbit"
     */
    if (Str::contains($lower, ['tahun berapa', 'kapan terbit', 'tahun terbit', 'tahun rilis'])) {
        $title = $extractTitle($text);
        if ($title) {
            $book = Dokumen::where('nama_dokumen', 'like', '%' . $title . '%')
                ->orderBy('tgl_upd', 'desc')
                ->first();
            if ($book) {
                if ($book->tahun_terbit) {
                    $reply = "Buku \"{$book->nama_dokumen}\" terbit pada tahun {$book->tahun_terbit}.";
                } else {
                    $reply = "Buku \"{$book->nama_dokumen}\" terdaftar, tetapi tahun terbitnya belum diisi.";
                }
            } else {
                $reply = "Si Per belum menemukan judul yang mirip \"$title\" di perpustakaan ini.";
            }
        } else {
            $reply = 'Sebutkan judul bukunya, misalnya: "Buku Pedoman ICU terbit tahun berapa?"';
        }
        return response()->json(['reply' => $reply]);
    }

    /**
     * 4.b "Buku terbit tahun 2020 apa saja / ada buku tahun 2019?"
     */
    if (Str::contains($lower, ['tahun 20', 'tahun 19']) && Str::contains($lower, ['buku','dokumen'])) {
        if (preg_match('/tahun\s+(19|20)(\d{2})/u', $lower, $m)) {
            $year = (int)($m[1].$m[2]);
            $books = Dokumen::where('tahun_terbit', $year)
                ->orderBy('nama_dokumen')
                ->take(10)
                ->get();

            if ($books->isEmpty()) {
                $reply = "Belum ada buku/dokumen yang tercatat dengan tahun terbit {$year}.";
            } else {
                $list = $books->map(function($b){
                    return '- '.($b->nama_dokumen ?: 'Tanpa Judul');
                })->implode("\n");
                $reply = "Berikut sebagian buku/dokumen yang terbit tahun {$year}:\n{$list}";
            }
            return response()->json(['reply' => $reply]);
        }
    }

    /**
     * 4.c "Ada buku X nggak / ada buku X ga / punya buku X?"
     */
    if (Str::contains($lower, ['ada buku', 'punya buku', 'punya nggak buku', 'punya gak buku'])) {
        $title = $extractTitle($text);
        if (!$title) {
            // coba pake sisa kalimat setelah "ada buku"
            if (preg_match('/ada\s+buku\s+(.+)/iu', $text, $m)) {
                $title = trim($m[1], " ?.");
            }
        }

        if ($title) {
            $book = Dokumen::where('nama_dokumen', 'like', '%' . $title . '%')->first();
            if ($book) {
                $reply = "Ada, buku dengan judul yang mirip \"{$book->nama_dokumen}\" tersedia di perpustakaan digital.";
            } else {
                $reply = "Sepertinya belum ada buku dengan judul yang mirip \"$title\" di perpustakaan ini.";
            }
        } else {
            $reply = 'Coba sebutkan judulnya lebih jelas, misalnya: "Ada buku Panduan Diabetes nggak?"';
        }

        return response()->json(['reply' => $reply]);
    }

    /**
     * 5. Sinopsis / keterangan singkat
     *    "sinopsis", "ringkasan", "tentang apa", "isi buku"
     */
    if (Str::contains($lower, ['sinopsis', 'ringkasan', 'keterangan singkat', 'tentang apa', 'isi buku'])) {
        $title = $extractTitle($text) ?: $text;
        $book = Dokumen::where('nama_dokumen', 'like', '%' . $title . '%')
            ->orderBy('tgl_upd', 'desc')
            ->first();

        if ($book) {
            $desc = $book->deskripsi ?: 'Belum ada keterangan singkat untuk buku ini.';
            $descShort = Str::limit($desc, 400);
            $meta = [];

            if ($book->penulis) {
                $meta[] = "Penulis: {$book->penulis}";
            }
            if ($book->tahun_terbit) {
                $meta[] = "Tahun terbit: {$book->tahun_terbit}";
            }

            $metaText = $meta ? "\n\n" . implode(" • ", $meta) : '';
            $reply = "Sinopsis \"{$book->nama_dokumen}\":\n" . $descShort . $metaText;
        } else {
            $reply = "Si Per belum menemukan buku dengan judul yang mirip \"$title\".";
        }
        return response()->json(['reply' => $reply]);
    }

    /**
     * 6. Buku berdasarkan topik: "buku tentang diabetes"
     */
    if (Str::contains($lower, 'tentang ')) {
        if (preg_match('/tentang\s+(.+)/iu', $text, $m)) {
            $topic = trim($m[1]);
            $topic = preg_replace('/\?$/u', '', $topic);

            // 6.a. ada berapa buku tentang X
            if (Str::contains($lower, ['ada berapa','berapa banyak'])) {
                $countTopic = Dokumen::where(function($q) use ($topic) {
                        $q->where('nama_dokumen', 'like', '%' . $topic . '%')
                          ->orWhere('deskripsi', 'like', '%' . $topic . '%');
                    })
                    ->count();

                if ($countTopic === 0) {
                    $reply = "Belum ada buku/dokumen dengan topik \"$topic\" yang tercatat.";
                } else {
                    $reply = "Ada sekitar {$countTopic} buku/dokumen yang berkaitan dengan topik \"$topic\" di perpustakaan digital.";
                }
                return response()->json(['reply' => $reply]);
            }

            // 6.b. daftar beberapa buku tentang X
            $books = Dokumen::where(function($q) use ($topic) {
                    $q->where('nama_dokumen', 'like', '%' . $topic . '%')
                      ->orWhere('deskripsi', 'like', '%' . $topic . '%');
                })
                ->orderBy('tgl_upd', 'desc')
                ->take(6)
                ->get();

            if ($books->isEmpty()) {
                $reply = "Belum ada buku/dokumen dengan topik \"$topic\" yang ditemukan Si Per.";
            } else {
                $list = $books->map(function($b){
                    return '- ' . ($b->nama_dokumen ?: 'Tanpa Judul');
                })->implode("\n");
                $reply = "Beberapa buku/dokumen tentang \"$topic\":\n" . $list;
            }
            return response()->json(['reply' => $reply]);
        }
    }

    /**
     * 7. Pertanyaan umum: judul/penulis dokter tanpa pola spesifik
     */
    if (Str::contains($lower, ['judul', 'buku']) && Str::contains($lower, ['dokter', 'dr '])) {
        $name = $extractName($text);
        if ($name) {
            $books = Dokumen::where('penulis', 'like', '%' . $name . '%')
                ->orderBy('tgl_upd', 'desc')
                ->take(6)
                ->get();

            if ($books->isEmpty()) {
                $reply = "Belum ada data buku dengan penulis bernama \"$name\".";
            } else {
                $list = $books->map(function($b){
                    return '- ' . ($b->nama_dokumen ?: 'Tanpa Judul');
                })->implode("\n");
                $reply = "Judul buku oleh \"$name\":\n" . $list;
            }
            return response()->json(['reply' => $reply]);
        }
    }

    /**
     * 8. Jumlah total dokumen/buku di perpustakaan
     */
    if (
        (Str::contains($lower, ['total dokumen','jumlah dokumen','ada berapa dokumen','berapa banyak dokumen'])) ||
        (Str::contains($lower, ['total buku','jumlah buku','ada berapa buku','berapa banyak buku']) && !Str::contains($lower,['karya','dr','dokter']))
    ) {
        $count = Dokumen::count();
        $reply = "Saat ini ada total {$count} dokumen/buku yang tercatat di perpustakaan digital RSUD Simpang Lima Gumul.";
        return response()->json(['reply' => $reply]);
    }

    /**
     * 8.5. Pertanyaan umum "ada buku apa aja / koleksinya apa aja"
     */
    if (Str::contains($lower, [
        'buku apa aja',
        'buku apa saja',
        'bukunya apa aja',
        'bukunya apa saja',
        'koleksinya apa aja',
        'koleksinya apa saja',
        'koleksi apa aja',
        'koleksi apa saja',
        'ada buku apa aja',
        'ada buku apa saja'
    ])) {
        $count  = Dokumen::count();
        $latest = Dokumen::orderBy('tgl_upd','desc')->take(5)->get();

        if ($count === 0) {
            $reply = "Saat ini belum ada buku/dokumen yang tercatat di perpustakaan digital ini.";
        } else {
            $list = $latest->map(function($b){
                return '- '.($b->nama_dokumen ?: 'Tanpa Judul');
            })->implode("\n");

            $reply = "Saat ini ada sekitar {$count} buku/dokumen di perpustakaan digital RSUD SLG.\n"
                ."Saya tidak bisa menyebutkan semuanya satu per satu, tapi ini beberapa contohnya:\n"
                ."{$list}\n\n"
                ."Kalau mau lebih spesifik, coba tanya pakai judul, penulis, tahun terbit, atau topik bukunya ya 😊";
        }

        return response()->json(['reply' => $reply]);
    }

    /**
     * 9. Buku terbaru: "buku terbaru apa saja", "dokumen terbaru"
     */
    if (Str::contains($lower, ['buku terbaru','dokumen terbaru','yang baru apa saja','yang baru apa aja','apa saja yang baru','apa aja yang baru'])) {
        $latest = Dokumen::orderBy('tgl_upd','desc')->take(6)->get();
        if ($latest->isEmpty()) {
            $reply = "Belum ada dokumen yang tercatat di perpustakaan ini.";
        } else {
            $list = $latest->map(function($b){
                $tgl = $b->tgl_upd ? $b->tgl_upd->format('d/m/Y') : '-';
                return '- '.($b->nama_dokumen ?: 'Tanpa Judul')." (update {$tgl})";
            })->implode("\n");
            $reply = "Beberapa dokumen/buku terbaru:\n{$list}";
        }
        return response()->json(['reply' => $reply]);
    }

    /**
     * 10. Fallback: coba tebak ini judul buku saja
     */
    $possibleTitle = $extractTitle($text) ?: $text;
    $book = Dokumen::where('nama_dokumen', 'like', '%' . $possibleTitle . '%')
        ->orderBy('tgl_upd', 'desc')
        ->first();

    if ($book) {
        $pieces = [];
        if ($book->penulis) {
            $pieces[] = "Penulis: {$book->penulis}";
        }
        if ($book->tahun_terbit) {
            $pieces[] = "Tahun terbit: {$book->tahun_terbit}";
        }
        if ($book->deskripsi) {
            $pieces[] = 'Sinopsis singkat: ' . Str::limit($book->deskripsi, 250);
        }

        if ($pieces) {
            $reply = "Ini yang Si Per temukan untuk \"{$book->nama_dokumen}\":\n" . implode("\n", $pieces);
        } else {
            $reply = "Buku \"{$book->nama_dokumen}\" terdaftar, tetapi datanya masih minim (belum ada penulis/tahun/sinopsis).";
        }

        return response()->json(['reply' => $reply]);
    }

    /**
     * 11. Pertanyaan di luar domain perpustakaan
     */
    return response()->json([
        'reply' => $reply
    ]);
}





    // Detail dokumen publik
    public function showDokumen(Dokumen $dokuman)
    {
        // Kalau punya helper isPdf(), tetap dipakai
        if (method_exists($dokuman, 'isPdf') && !$dokuman->isPdf()) {
            return redirect()->route('landing')
                ->with('error', 'Dokumen ini bukan file PDF dan tidak dapat ditampilkan di viewer.');
        }

        return view('public.show', [
            'dokuman' => $dokuman,
        ]);
    }

    // 🔹 Halaman "Semua Buku & Dokumen" dengan search, filter & pagination manual
    public function allBooks(Request $request)
    {
        $perPage = 12;
        $page    = max(1, (int) $request->get('page', 1));

        $search        = $request->get('search');
        $selectedYear  = $request->get('tahun');
        $selectedJenis = $request->get('jenis');

        $baseQuery = Dokumen::query()->orderBy('tgl_upd', 'desc');

        // Filter search
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('nama_dokumen', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%');
            });
        }

        // Filter tahun terbit
        if (!empty($selectedYear)) {
            $baseQuery->where('tahun_terbit', $selectedYear);
        }

        // Filter jenis dokumen (asumsi ada kolom jenis_id di tabel dokumen)
        if (!empty($selectedJenis)) {
            $baseQuery->where('jenis_id', $selectedJenis);
        }

        // Hitung total dan ambil data sesuai page (manual pagination)
        $total      = $baseQuery->count();
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $page       = min($page, $totalPages);

        $books = $baseQuery
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Data untuk filter tahun (distinct)
        $years = Dokumen::whereNotNull('tahun_terbit')
            ->select('tahun_terbit')
            ->distinct()
            ->orderBy('tahun_terbit', 'desc')
            ->pluck('tahun_terbit');

        // Data untuk filter jenis
        $jenisList = JenisDokumen::orderBy('nama_jenis')->get();

        return view('public.all-books', [
            'books'         => $books,
            'total'         => $total,
            'perPage'       => $perPage,
            'currentPage'   => $page,
            'totalPages'    => $totalPages,
            'years'         => $years,
            'jenisList'     => $jenisList,
            'search'        => $search,
            'selectedYear'  => $selectedYear,
            'selectedJenis' => $selectedJenis,
        ]);
    }
}
