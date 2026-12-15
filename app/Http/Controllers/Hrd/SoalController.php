<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\PilihanJawaban;
use App\Models\Soal;
use App\Models\SoalUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SoalController extends Controller
{
    // Label tipe prosedur
    const LABEL_PROSEDUR = [
        'pengoperasian_jabatan' => 'Prosedur Pengoperasian Jabatan',
        'keselamatan_kerja' => 'Prosedur Keselamatan Kerja',
        'peraturan_perusahaan' => 'Prosedur Peraturan Perusahaan',
    ];

    // SOP jumlah soal per level
    const SOP_JUMLAH = [
        1 => 150,
        2 => 50,
        3 => 50,
        4 => 50,
        5 => 50,
    ];

    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';

        $uploads = SoalUpload::with(['jabatan', 'departemen'])
            ->withCount('soals')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_file', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('hrd.soal.index', compact(
            'uploads',
            'search'
        ));
    }

    public function create()
    {
        $jabatans = $this->queryJabatansBankSoal()
            ->orderBy('tipe_jabatan')
            ->orderByRaw('LOWER(TRIM(nama_jabatan))')
            ->orderBy('level_jabatan')
            ->get();

        return view('hrd.soal.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'pertanyaan' => ['required', 'string', 'min:5'],
            'tipe_soal' => ['required', Rule::in(['pilihan_ganda', 'multi_jawaban', 'benar_salah'])],
            'nama_prosedur' => ['nullable', 'string'],
            'nilai_point' => ['nullable', 'numeric', 'min:0'],
            'pilihan' => ['required', 'array', 'min:2'],
            'pilihan.*.teks_jawaban' => ['required', 'string'],
            'jawaban_benar' => ['required', 'array', 'min:1'],
        ]);

        $jabatan = Jabatan::findOrFail($validated['jabatan_id']);

        DB::transaction(function () use ($validated) {
            $soal = Soal::create([
                'jabatan_id' => $validated['jabatan_id'],
                'pertanyaan' => $validated['pertanyaan'],
                'tipe_prosedur' => Soal::tipeProsedurDariNama($validated['nama_prosedur'] ?? null),
                'nama_prosedur' => $validated['nama_prosedur'] ?? null,
                'nilai_point' => $validated['nilai_point'] ?? null,
                'tipe_soal' => $validated['tipe_soal'],
                'status' => true,
            ]);

            $kodes = ['A', 'B', 'C', 'D', 'E'];
            foreach ($validated['pilihan'] as $index => $pilihan) {
                if (empty(trim($pilihan['teks_jawaban']))) {
                    continue;
                }
                PilihanJawaban::create([
                    'soal_id' => $soal->id,
                    'kode' => $kodes[$index],
                    'teks_jawaban' => $pilihan['teks_jawaban'],
                    'is_benar' => in_array($index + 1, $validated['jawaban_benar']),
                ]);
            }
        });

        return redirect()->route('hrd.soal.index')
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    // Import Excel perusahaan: header Mandarin pada baris 3, data mulai baris 4.
    // Format lama tetap dikenali agar bank soal yang sudah ada tetap kompatibel.
    public function uploadForm(Request $request)
    {
        $departemens = Departemen::orderBy('nama_departemen')->get();
        $departemen = $request->filled('departemen_id')
            ? Departemen::findOrFail($request->integer('departemen_id'))
            : null;
        $jabatans = $this->queryJabatansBankSoal()
            ->when($departemen, fn ($q) => $q->whereHas('departemens', fn ($d) => $d->where('departemens.id', $departemen->id)))
            ->orderBy('tipe_jabatan')
            ->orderByRaw('LOWER(TRIM(nama_jabatan))')
            ->orderBy('level_jabatan')
            ->get();

        $bankJabatans = $jabatans->map(fn(Jabatan $jabatan): array => [
            'id' => (int) $jabatan->id,
            'nama' => $jabatan->nama_jabatan,
            'level' => $jabatan->tipe_jabatan === 'struktural' ? 1 : (int) $jabatan->level_jabatan,
            'nama_dasar' => $this->namaJabatanTanpaLevel($jabatan->nama_jabatan),
            'tipe' => $jabatan->tipe_jabatan,
        ])->values();

        return view('hrd.soal.upload', compact('departemens', 'departemen', 'jabatans', 'bankJabatans'));
    }

    public function uploadStore(Request $request)
    {
        $validated = $request->validate([
            'departemen_id' => ['required', 'exists:departemens,id'],
            'jabatan_id' => ['required', 'exists:jabatans,id'],
        ]);

        $jabatan = Jabatan::findOrFail($validated['jabatan_id']);
        $departemen = Departemen::findOrFail($validated['departemen_id']);
        if (!$departemen->jabatans()->where('jabatans.id',$jabatan->id)->exists()) return back()->withInput()->withErrors(['jabatan_id'=>'Jabatan tidak tersedia pada departemen ini.']);

        $isJabatanStruktural = $jabatan->tipe_jabatan === 'struktural';

        if (! $isJabatanStruktural && ($jabatan->isCrew() || $jabatan->tipe_jabatan !== 'operasional' || (int) $jabatan->level_jabatan < 1 || (int) $jabatan->level_jabatan > 5)) {
            return back()->withInput()->withErrors([
                'jabatan_id' => 'Bank soal hanya dapat diupload untuk jabatan operasional level 1 sampai 5 atau jabatan struktural.',
            ]);
        }

        if ($isJabatanStruktural && ((int) $jabatan->urutan_struktural < 1 || (int) $jabatan->urutan_struktural > 6)) {
            return back()->withInput()->withErrors([
                'jabatan_id' => 'Jabatan struktural harus memiliki urutan jabatan dari 1 sampai 6.',
            ]);
        }

        if ($isJabatanStruktural) {
            $jabatanPerLevel = collect([1 => collect([$jabatan])]);
            $levelTujuan = 1;
        } else {
            $jabatanPerLevel = Jabatan::query()
                ->whereHas('departemens',fn($d)=>$d->where('departemens.id',$departemen->id))
                ->where('tipe_jabatan', 'operasional')
                ->whereBetween('level_jabatan', [1, (int) $jabatan->level_jabatan])
                ->get()
                ->filter(fn(Jabatan $kandidat): bool => $this->namaJabatanTanpaLevel($kandidat->nama_jabatan)
                    === $this->namaJabatanTanpaLevel($jabatan->nama_jabatan))
                ->groupBy('level_jabatan');

            $levelTidakValid = collect(range(1, (int) $jabatan->level_jabatan))
                ->filter(fn(int $level): bool => $jabatanPerLevel->get($level)?->count() !== 1)
                ->values();

            if ($levelTidakValid->isNotEmpty()) {
                return back()->withInput()->withErrors([
                    'jabatan_id' => 'Jabatan harus memiliki tepat satu data untuk setiap level 1 sampai '
                        . $jabatan->level_jabatan . '. Level bermasalah: ' . $levelTidakValid->implode(', ') . '.',
                ]);
            }

            $levelTujuan = (int) $jabatan->level_jabatan;
        }

        $levelKeys = array_map('strval', range(1, $levelTujuan));
        $pesanPilihFile = $isJabatanStruktural
            ? 'Pilih satu file Excel untuk jabatan struktural ini.'
            : 'Pilih satu file Excel untuk setiap level dari level 1 sampai level tujuan.';
        $pesanFileWajib = $isJabatanStruktural
            ? 'File Excel wajib dipilih untuk jabatan struktural ini.'
            : 'File Excel wajib dipilih untuk setiap level.';
        $request->validate([
            'file_excel' => ['required', 'array:' . implode(',', $levelKeys), 'size:' . $levelTujuan],
            'file_excel.*' => ['required', 'file', 'mimes:xlsx,xls', 'max:5120'],
        ], [
            'file_excel.required' => $pesanPilihFile,
            'file_excel.array' => $pesanPilihFile,
            'file_excel.size' => $pesanPilihFile,
            'file_excel.*.required' => $pesanFileWajib,
        ]);

        $files = $request->file('file_excel');
        $errors = [];
        $soalsPerLevel = [];

        foreach (range(1, $levelTujuan) as $level) {
            $jabatanLevel = $jabatanPerLevel->get($level)->first();
            $labelBankSoal = $isJabatanStruktural ? 'Jabatan ' . $jabatan->nama_jabatan : 'Level ' . $level;
            try {
                $rows = $this->bacaFile($files[$level]);
            } catch (\InvalidArgumentException $exception) {
                $errors[] = "$labelBankSoal: " . $exception->getMessage();
                continue;
            } catch (\Throwable $exception) {
                report($exception);
                $errors[] = "$labelBankSoal: File Excel tidak dapat dibaca.";
                continue;
            }

            if (empty($rows)) {
                $errors[] = "$labelBankSoal: File kosong atau format tidak dikenali.";

                continue;
            }

            $soalsBaru = [];

            foreach ($rows as $i => $row) {
                try {
                    $soalsBaru[] = $this->normalisasiBaris($row, (int) $jabatanLevel->id);
                } catch (\InvalidArgumentException $exception) {
                    $no = $row['_baris'] ?? ($i + 2);
                    $errors[] = "$labelBankSoal, baris Excel $no: " . $exception->getMessage();
                }
            }

            $sopJumlah = self::SOP_JUMLAH[$level] ?? 50;
            if (! $isJabatanStruktural && count($soalsBaru) > $sopJumlah) {
                $errors[] = 'Level ' . $level . ': Jumlah soal (' . count($soalsBaru) . ") melebihi SOP ($sopJumlah soal).";
            }

            $soalsPerLevel[$level] = $soalsBaru;
        }

        if (! empty($errors)) {
            return back()->withErrors(['file_excel' => implode(' | ', array_slice($errors, 0, 10))])
                ->with('upload_errors', $errors);
        }

        DB::transaction(function () use ($soalsPerLevel, $jabatanPerLevel, $files, $levelTujuan, $departemen): void {
            foreach (range(1, $levelTujuan) as $level) {
                $jabatanLevel = $jabatanPerLevel->get($level)->first();
                $soalsBaru = $soalsPerLevel[$level];

                $upload = SoalUpload::create([
                    'jabatan_id' => $jabatanLevel->id,
                    'departemen_id' => $departemen->id,
                    'nama_file' => $files[$level]->getClientOriginalName(),
                    'jumlah_soal' => count($soalsBaru),
                ]);

                foreach ($soalsBaru as $data) {
                    $soal = Soal::create([
                        'jabatan_id' => $data['jabatan_id'],
                        'upload_id' => $upload->id,
                        'pertanyaan' => $data['pertanyaan'],
                        'tipe_prosedur' => $data['tipe_prosedur'],
                        'nama_prosedur' => $data['nama_prosedur'],
                        'nilai_point' => $data['nilai_point'],
                        'tipe_soal' => $data['tipe_soal'],
                        'status' => true,
                    ]);

                    foreach ($data['pilihan'] as $kode => $teks) {
                        PilihanJawaban::create([
                            'soal_id' => $soal->id,
                            'kode' => $kode,
                            'teks_jawaban' => $teks,
                            'is_benar' => in_array($kode, $data['jawaban_benar']),
                        ]);
                    }
                }
            }
        });

        $jumlahSoal = array_sum(array_map('count', $soalsPerLevel));

        return redirect()->route('hrd.soal.index')
            ->with('success', $jumlahSoal . ' soal dari ' . $levelTujuan . ' file berhasil diupload untuk jabatan ' . $jabatan->nama_jabatan . '.');
    }

    public function showUpload(SoalUpload $soalUpload)
    {
        $soalUpload->load(['jabatan', 'departemen', 'soals.pilihanJawabans']);

        $labelTipe = [
            'pilihan_ganda' => 'Pilihan Ganda',
            'multi_jawaban' => 'Multi Jawaban',
            'benar_salah' => 'Benar/Salah',
        ];

        return view('hrd.soal.show-upload', compact('soalUpload', 'labelTipe'));
    }

    public function destroyUpload(SoalUpload $soalUpload)
    {
        // Hapus semua soal + pilihan jawaban dalam batch ini
        DB::transaction(function () use ($soalUpload) {
            foreach ($soalUpload->soals as $soal) {
                $soal->pilihanJawabans()->delete();
                $soal->delete();
            }
            $soalUpload->delete();
        });

        return redirect()->route('hrd.soal.index')
            ->with('success', 'File "' . $soalUpload->nama_file_tampilan . '" dan semua soalnya berhasil dihapus.');
    }

    public function show(Soal $soal)
    {
        $soal->load(['jabatan', 'pilihanJawabans']);

        return view('hrd.soal.show', compact('soal'));
    }

    public function edit(Soal $soal)
    {
        $soal->load('pilihanJawabans');

        $jabatans = $this->queryJabatansBankSoal()
            ->orderBy('tipe_jabatan')
            ->orderByRaw('LOWER(TRIM(nama_jabatan))')
            ->orderBy('level_jabatan')
            ->get();

        return view('hrd.soal.edit', compact('soal', 'jabatans'));
    }

    public function update(Request $request, Soal $soal)
    {
        $validated = $request->validate([
            'jabatan_id' => ['required', 'exists:jabatans,id'],
            'pertanyaan' => ['required', 'string', 'min:5'],

            'tipe_soal' => [
                'required',
                Rule::in([
                    'pilihan_ganda',
                    'multi_jawaban',
                    'benar_salah',
                ]),
            ],

            'nama_prosedur' => ['nullable', 'string'],
            'nilai_point' => ['nullable', 'numeric', 'min:0'],

            'pilihan' => ['required', 'array:0,1,2,3,4', 'min:2'],

            'pilihan.*' => ['required', 'array'],
            'pilihan.*.teks_jawaban' => ['nullable', 'string'],

            'pilihan.0.teks_jawaban' => ['required', 'string'],
            'pilihan.1.teks_jawaban' => ['required', 'string'],

            'jawaban_benar' => ['required', 'array', 'min:1'],
            'jawaban_benar.*' => [
                'required',
                'integer',
                'between:1,5',
                'distinct',
            ],
        ], [
            'pilihan.0.teks_jawaban.required' => 'Pilihan A wajib diisi.',
            'pilihan.1.teks_jawaban.required' => 'Pilihan B wajib diisi.',
            'jawaban_benar.required' => 'Silakan pilih kunci jawaban.',
        ]);

        // Ambil pilihan jawaban yang terisi saja.
        $pilihanTerisi = array_filter(
            $validated['pilihan'],
            fn($pilihan) =>
            trim((string) ($pilihan['teks_jawaban'] ?? '')) !== ''
        );

        $jawabanBenar = array_map(
            'intval',
            $validated['jawaban_benar']
        );

        // Minimal terdapat dua pilihan jawaban.
        if (count($pilihanTerisi) < 2) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'pilihan' => 'Minimal dua pilihan jawaban harus diisi.',
            ]);
        }

        // Pastikan kunci jawaban tidak menunjuk pilihan kosong.
        foreach ($jawabanBenar as $nomor) {
            if (!isset($pilihanTerisi[$nomor - 1])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jawaban_benar' => 'Pilihan yang ditandai benar tidak boleh kosong.',
                ]);
            }
        }

        // Validasi jumlah kunci jawaban pilihan ganda.
        if (
            $validated['tipe_soal'] === 'pilihan_ganda'
            && count($jawabanBenar) !== 1
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jawaban_benar' => 'Pilihan ganda harus memiliki satu jawaban benar.',
            ]);
        }

        // Validasi jumlah kunci jawaban multi jawaban.
        if (
            $validated['tipe_soal'] === 'multi_jawaban'
            && count($jawabanBenar) < 2
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jawaban_benar' => 'Multi jawaban minimal memiliki dua jawaban benar.',
            ]);
        }

        // Validasi soal benar atau salah.
        if (
            $validated['tipe_soal'] === 'benar_salah'
            && (
                count($jawabanBenar) !== 1
                || count($pilihanTerisi) !== 2
            )
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jawaban_benar' => 'Soal Benar/Salah harus memiliki dua pilihan dan satu jawaban benar.',
            ]);
        }

        DB::transaction(function () use (
            $validated,
            $soal,
            $pilihanTerisi,
            $jawabanBenar
        ) {
            // Melindungi riwayat jawaban assessment karyawan.
            if ($soal->jawabans()->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'pertanyaan' => 'Soal sudah pernah dijawab oleh karyawan sehingga tidak dapat diubah.',
                ]);
            }

            // Update informasi soal.
            $soal->update([
                'jabatan_id' => $validated['jabatan_id'],
                'pertanyaan' => $validated['pertanyaan'],

                'tipe_prosedur' => Soal::tipeProsedurDariNama(
                    $validated['nama_prosedur'] ?? null
                ),

                'nama_prosedur' => $validated['nama_prosedur'] ?? null,
                'nilai_point' => $validated['nilai_point'] ?? null,
                'tipe_soal' => $validated['tipe_soal'],
            ]);

            $kodes = ['A', 'B', 'C', 'D', 'E'];
            $kodeTersimpan = [];

            // Update atau tambahkan pilihan yang terisi.
            foreach ($pilihanTerisi as $index => $pilihan) {

                $kode = $kodes[$index];

                $kodeTersimpan[] = $kode;

                $soal->pilihanJawabans()->updateOrCreate(
                    [
                        'kode' => $kode,
                    ],
                    [
                        'teks_jawaban' => $pilihan['teks_jawaban'],

                        'is_benar' => in_array(
                            $index + 1,
                            $jawabanBenar,
                            true
                        ),
                    ]
                );
            }

            // Hapus hanya pilihan yang sudah dikosongkan.
            $soal->pilihanJawabans()
                ->whereNotIn('kode', $kodeTersimpan)
                ->delete();
        });

        if ($soal->upload_id) {
            return redirect()
                ->route('hrd.soal.upload.show', $soal->upload_id)
                ->with('success', 'Soal berhasil diperbarui.');
        }

        return redirect()
            ->route('hrd.soal.index')
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Soal $soal)
    {
        $soal->delete();

        return redirect()->route('hrd.soal.index')
            ->with('success', 'Soal berhasil dihapus.');
    }

    // -------------------------------------------------------------------------

    private function validasiJawabanBenar(string $tipeSoal, int $jumlah): void
    {
        if ($tipeSoal === 'pilihan_ganda' && $jumlah !== 1) {
            abort(422, 'Pilihan ganda hanya boleh 1 jawaban benar.');
        }
        if ($tipeSoal === 'benar_salah' && $jumlah !== 1) {
            abort(422, 'Benar/salah hanya boleh 1 jawaban benar.');
        }
        if ($tipeSoal === 'multi_jawaban' && $jumlah < 2) {
            abort(422, 'Multi jawaban minimal 2 jawaban benar.');
        }
    }

    private function namaJabatanTanpaLevel(string $namaJabatan): string
    {
        $namaDasar = preg_replace('/\s+(?:level|lev|lv)\s*\.?\s*\d+\s*$/iu', '', trim($namaJabatan));

        return mb_strtolower(trim($namaDasar ?? $namaJabatan));
    }

    private function queryJabatansBankSoal(): Builder
    {
        return Jabatan::query()
            ->where(function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('tipe_jabatan', 'operasional')
                        ->whereRaw('LOWER(TRIM(nama_jabatan)) != ?', ['crew'])
                        ->whereBetween('level_jabatan', [1, 5]);
                })->orWhere(function (Builder $query): void {
                    $query->where('tipe_jabatan', 'struktural')
                        ->whereBetween('urutan_struktural', [1, 6]);
                });
            });
    }

    private function normalisasiBaris(array $row, int $jabatanId): array
    {
        // Jangan ubah teks soal, nama prosedur, atau pilihan dari sumber.
        $pertanyaan = (string) ($row['pertanyaan'] ?? '');
        $namaProsedur = (string) ($row['prosedur pengoperasian'] ?? '');
        $namaProsedur = trim($namaProsedur) === '' ? null : $namaProsedur;
        $rawPoint = trim((string) ($row['nilai point'] ?? ''));
        $rawJawaban = strtoupper(trim((string) ($row['jawaban benar'] ?? '')));

        if (trim($pertanyaan) === '') {
            throw new \InvalidArgumentException('Pertanyaan kosong.');
        }

        // Kolom nilai_point di database proyek adalah unsignedInteger.
        if ($rawPoint !== '' && (! is_numeric($rawPoint) || (float) $rawPoint < 0
            || floor((float) $rawPoint) !== (float) $rawPoint || (float) $rawPoint > 4294967295)) {
            throw new \InvalidArgumentException('Nilai poin harus berupa bilangan bulat nonnegatif.');
        }
        $nilaiPoint = $rawPoint === '' ? 1 : (int) $rawPoint;

        $tipeSoal = $row['_tipe_soal'] ?? null;
        if (isset($row['_format_perusahaan']) && $tipeSoal === null) {
            throw new \InvalidArgumentException('Tipe soal Mandarin tidak didukung: ' . ($row['_tipe_asli'] ?? ''));
        }
        if ($tipeSoal === null && in_array($rawJawaban, ['0', '1'], true)) {
            $tipeSoal = 'benar_salah';
        }

        // Modul edit soal yang ada hanya mendukung pilihan A–E.
        // Tolak isi F–O, bukan membuangnya secara diam-diam.
        foreach (range('F', 'O') as $kode) {
            if (trim((string) ($row[strtolower($kode)] ?? '')) !== '') {
                throw new \InvalidArgumentException('Pilihan ' . $kode . ' terisi; sistem saat ini hanya mendukung A–E.');
            }
        }

        if ($tipeSoal === 'benar_salah') {
            if (! in_array($rawJawaban, ['0', '1'], true)) {
                throw new \InvalidArgumentException('Kunci Benar/Salah harus 1 atau 0.');
            }
            foreach (range('A', 'E') as $kode) {
                if (trim((string) ($row[strtolower($kode)] ?? '')) !== '' && isset($row['_format_perusahaan'])) {
                    throw new \InvalidArgumentException('Kolom pilihan harus kosong untuk soal Benar/Salah.');
                }
            }
            $pilihan = ['A' => 'Benar', 'B' => 'Salah'];
            $jawabanBenar = [$rawJawaban === '1' ? 'A' : 'B'];
        } else {
            // Format lama juga menerima pemisah koma atau spasi.
            $kunci = isset($row['_format_perusahaan']) ? $rawJawaban : preg_replace('/[\s,]+/', '', $rawJawaban);
            if (! preg_match('/^[A-E]+$/D', $kunci)) {
                throw new \InvalidArgumentException('Kunci jawaban harus berupa huruf A–E.');
            }
            $jawabanBenar = str_split($kunci);
            if (count(array_unique($jawabanBenar)) !== count($jawabanBenar)) {
                throw new \InvalidArgumentException('Kunci jawaban berisi huruf berulang.');
            }
            $pilihan = [];
            foreach (range('A', 'E') as $kode) {
                $teks = (string) ($row[strtolower($kode)] ?? '');
                if (trim($teks) !== '') {
                    $pilihan[$kode] = $teks;
                }
            }
            if (count($pilihan) < 2 || array_diff($jawabanBenar, array_keys($pilihan))) {
                throw new \InvalidArgumentException('Minimal dua pilihan; semua kunci harus memiliki pilihan yang terisi.');
            }
            $tipeSoal ??= count($jawabanBenar) > 1 ? 'multi_jawaban' : 'pilihan_ganda';
            if (($tipeSoal === 'pilihan_ganda' && count($jawabanBenar) !== 1)
                || ($tipeSoal === 'multi_jawaban' && count($jawabanBenar) < 2)
            ) {
                throw new \InvalidArgumentException('Jumlah kunci jawaban tidak sesuai tipe soal.');
            }
        }

        return [
            'jabatan_id' => $jabatanId,
            'pertanyaan' => $pertanyaan,
            'tipe_prosedur' => Soal::tipeProsedurDariNama($namaProsedur),
            'nama_prosedur' => $namaProsedur,
            'nilai_point' => $nilaiPoint,
            'tipe_soal' => $tipeSoal,
            'pilihan' => $pilihan,
            'jawaban_benar' => $jawabanBenar,
        ];
    }

    private function bacaFile(UploadedFile $file): array
    {
        $spreadsheet = IOFactory::load($file->getRealPath());
        try {
            $sheet = $spreadsheet->getActiveSheet();
            $header = $sheet->rangeToArray('A3:Z3', null, true, true, true)[3];
            $kolomWajib = [
                'B' => '知识点',
                'C' => '题型',
                'D' => '难度',
                'E' => '分数',
                'F' => '题目内容',
                'V' => '正确答案',
            ];
            foreach (range('A', 'O') as $i => $kode) {
                $kolomWajib[chr(ord('G') + $i)] = '可选项' . $kode;
            }
            $formatPerusahaan = true;
            foreach ($kolomWajib as $kolom => $judul) {
                if (trim((string) ($header[$kolom] ?? '')) !== $judul) {
                    $formatPerusahaan = false;
                    break;
                }
            }

            $rows = [];
            if ($formatPerusahaan) {
                $tipe = [
                    '单选题' => 'pilihan_ganda',
                    '多选题' => 'multi_jawaban',
                    '判断题' => 'benar_salah',
                ];
                $akhir = $sheet->getHighestDataRow();
                if ($akhir < 4) {
                    return [];
                }
                // Hanya baca A–Z; template memiliki kolom bantuan jauh di kanan.
                foreach ($sheet->rangeToArray('A4:Z' . $akhir, null, true, true, true) as $nomor => $line) {
                    $isi = array_slice($line, 0, 22); // A–V
                    if (! array_filter($isi, fn($v) => trim((string) $v) !== '')) {
                        continue;
                    }
                    $tipeAsli = trim((string) ($line['C'] ?? ''));
                    $row = [
                        '_baris' => $nomor,
                        '_format_perusahaan' => true,
                        '_tipe_asli' => $tipeAsli,
                        '_tipe_soal' => $tipe[$tipeAsli] ?? null,
                        'nomor' => $line['A'],
                        'prosedur pengoperasian' => $line['B'],
                        'nilai point' => $line['E'],
                        'pertanyaan' => $line['F'],
                        'jawaban benar' => $line['V'],
                    ];
                    foreach (range('A', 'O') as $i => $kode) {
                        $row[strtolower($kode)] = $line[chr(ord('G') + $i)];
                    }
                    $rows[] = $row;
                }
                return $rows;
            }

            // Kompatibilitas format bank soal lama (header di baris 1).
            $headerLama = $sheet->rangeToArray('A1:Z1', null, true, true, true)[1];
            $mapping = [];
            foreach ($headerLama as $kolom => $judul) {
                $judul = strtolower(trim((string) $judul));
                if ($judul !== '') {
                    $mapping[$kolom] = $judul;
                }
            }
            if (array_diff(['pertanyaan', 'jawaban benar'], $mapping)) {
                throw new \InvalidArgumentException('Header tidak dikenali. Gunakan Excel asli perusahaan dengan header Mandarin pada baris 3.');
            }
            $akhir = $sheet->getHighestDataRow();
            if ($akhir < 2) {
                return [];
            }
            foreach ($sheet->rangeToArray('A2:Z' . $akhir, null, true, true, true) as $nomor => $line) {
                $row = ['_baris' => $nomor];
                foreach ($mapping as $kolom => $judul) {
                    $row[$judul] = $line[$kolom];
                }
                $isi = $row;
                unset($isi['_baris']);
                if (array_filter($isi, fn($v) => trim((string) $v) !== '')) {
                    $rows[] = $row;
                }
            }
            return $rows;
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }
}
