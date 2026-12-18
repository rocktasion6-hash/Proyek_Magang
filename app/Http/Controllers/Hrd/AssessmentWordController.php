<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use ZipStream\ZipStream;

class AssessmentWordController extends Controller
{
    private const BAGIAN = [
        'pilihan_ganda' => 'A. Soal Pilihan Ganda',
        'multi_jawaban' => 'B. Soal Multijawaban',
        'benar_salah' => 'C. Soal Benar Salah',
    ];

    private const KOMPOSISI = [
        1 => [30, 20, 10],
        2 => [20, 30, 20],
        3 => [50, 20, 10],
        4 => [50, 30, 20],
        5 => [50, 30, 20],
    ];

    public function __invoke(
        Request $request,
        Assessment $assessment
    ) {
        $validated = $request->validate([
            'model' => [
                'nullable',
                'integer',
                'between:1,10',
            ],
        ]);

        $assessment->load('jabatan');

        /*
        |--------------------------------------------------------------------------
        | AMBIL SOAL ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $soals = $assessment->soals()
            ->orderByPivot('nomor_soal')
            ->orderBy('soals.id')
            ->with([
                'pilihanJawabans' => fn ($query) =>
                    $query->orderBy('kode')->orderBy('id'),
            ])
            ->get();

        if ($soals->isEmpty()) {
            return to_route('hrd.assessment.show', $assessment)
                ->with('word_error', 'Assessment ini belum memiliki soal.');
        }

        /*
        |--------------------------------------------------------------------------
        | KELOMPOKKAN SOAL
        |--------------------------------------------------------------------------
        */

        $bagian = [];

        foreach (self::BAGIAN as $tipe => $judul) {
            $bagian[$tipe] = [
                'judul' => $judul,
                'soals' => [],
                'bobot' => [],
                'total' => 0,
            ];
        }

        foreach ($soals as $soal) {
            $tipe = $soal->tipe_soal === 'pilihan_tunggal'
                ? 'pilihan_ganda'
                : $soal->tipe_soal;

            $pilihan = $soal->pilihanJawabans;

            $benar = $pilihan->where('is_benar', true);

            /*
            |--------------------------------------------------------------------------
            | VALIDASI SOAL DAN KUNCI
            |--------------------------------------------------------------------------
            */

            if (
                !isset($bagian[$tipe])
                || $pilihan->count() < 2
                || $benar->isEmpty()
                || (
                    $tipe !== 'multi_jawaban'
                    && $benar->count() !== 1
                )
            ) {
                return to_route(
                    'hrd.assessment.show',
                    $assessment
                )->with(
                    'word_error',
                    'Periksa tipe soal, pilihan, dan kunci jawaban soal nomor '
                    . $soal->pivot->nomor_soal
                    . ' sebelum mengunduh.'
                );
            }

            $poin = $assessment->nilaiPointUntukSoal($soal);

            $bagian[$tipe]['soals'][] = [
                'id' => (int) $soal->id,

                'teks' => $soal->pertanyaan,

                'pilihan' => $pilihan,

                'poin' => $poin,

                'kunci' => $tipe === 'benar_salah'
                    ? $benar->first()->teks_jawaban
                    : $benar->implode('kode', ', '),
            ];

            $bagian[$tipe]['bobot'][(string) $poin] = $poin;

            $bagian[$tipe]['total'] += $poin;
        }

        /*
        |--------------------------------------------------------------------------
        | HITUNG JUMLAH MODEL BERBEDA YANG TERSEDIA
        |--------------------------------------------------------------------------
        |
        | Maksimal 10 model.
        | Jumlah model bergantung pada banyaknya susunan soal.
        |
        */

        $jumlahModel = 1;

        foreach ($bagian as $group) {
            $jumlahSoal = count($group['soals']);

            for (
                $i = 2;
                $i <= $jumlahSoal && $jumlahModel < 10;
                $i++
            ) {
                $jumlahModel = min(10, $jumlahModel * $i);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HALAMAN PILIH MODEL
        |--------------------------------------------------------------------------
        */

        if (!$request->filled('model')) {
            return view('hrd.assessment.word.pilih', [
                'assessment' => $assessment,

                'jumlahModel' => $jumlahModel,

                'jumlahSoal' => $soals->count(),
            ]);
        }

        $model = (int) $validated['model'];

        if ($model > $jumlahModel) {
            return redirect()
                ->route('hrd.assessment.word', $assessment)
                ->with(
                    'word_error',
                    'Jumlah soal belum cukup untuk membuat '
                    . $model
                    . ' model dengan urutan berbeda.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | ACAK SOAL SESUAI MODEL
        |--------------------------------------------------------------------------
        */

        $bagian = $this->buatModelAcak(
            $bagian,
            (int) $assessment->id,
            $model
        );

        /*
        |--------------------------------------------------------------------------
        | INFORMASI KOMPOSISI
        |--------------------------------------------------------------------------
        */

        $level = $assessment->jabatan?->tipe_jabatan === 'operasional'
            ? (int) $assessment->jabatan->level_jabatan
            : null;

        $jumlah = array_values(
            array_map(
                fn ($data) => count($data['soals']),
                $bagian
            )
        );

        $khusus = isset(self::KOMPOSISI[$level])
            && self::KOMPOSISI[$level] !== $jumlah;

        /*
        |--------------------------------------------------------------------------
        | RENDER DOKUMEN WORD
        |--------------------------------------------------------------------------
        */

        $xml = view(
            'hrd.assessment.word.document',
            compact(
                'assessment',
                'bagian',
                'jumlah',
                'level',
                'khusus',
                'model'
            )
        )->render();

        /*
        |--------------------------------------------------------------------------
        | NAMA FILE WORD
        |--------------------------------------------------------------------------
        */

        $nama = Str::limit(
            Str::slug($assessment->nama_assessment),
            100,
            ''
        );

        $nomorModel = str_pad(
            (string) $model,
            2,
            '0',
            STR_PAD_LEFT
        );

        $filename = ($nama ?: 'assessment')
            . '-model-'
            . $nomorModel
            . '-'
            . $assessment->id
            . '.docx';

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD WORD
        |--------------------------------------------------------------------------
        */

        return response()->streamDownload(
            function () use ($xml) {
                $zip = new ZipStream(
                    sendHttpHeaders: false,
                    enableZip64: false,
                    defaultEnableZeroHeader: false
                );

                $zip->addFile(
                    '[Content_Types].xml',
                    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                    . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
                    . '</Types>'
                );

                $zip->addFile(
                    '_rels/.rels',
                    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
                    . '</Relationships>'
                );

                $zip->addFile('word/document.xml', $xml);

                $zip->finish();
            },
            $filename,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',

                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT MODEL ACAK
    |--------------------------------------------------------------------------
    |
    | Setiap model memiliki urutan tersendiri.
    | Urutan tetap sama ketika model diunduh kembali.
    |
    */

    private function buatModelAcak(
        array $bagian,
        int $assessmentId,
        int $model
    ): array {
        $urutanTerpakai = [];

        $hasil = $bagian;

        for ($nomor = 1; $nomor <= $model; $nomor++) {
            $calon = $bagian;

            foreach (array_keys($calon) as $tipe) {
                $seed = $assessmentId
                    . ':'
                    . $nomor
                    . ':'
                    . $tipe
                    . ':';

                usort(
                    $calon[$tipe]['soals'],
                    function ($a, $b) use ($seed) {
                        $hashA = hash(
                            'sha256',
                            $seed . $a['id']
                        );

                        $hashB = hash(
                            'sha256',
                            $seed . $b['id']
                        );

                        return strcmp($hashA, $hashB)
                            ?: ($a['id'] <=> $b['id']);
                    }
                );
            }

            $tanda = $this->tandaUrutan($calon);

            /*
             * Hindari susunan yang sama dengan model sebelumnya.
             */

            while (isset($urutanTerpakai[$tanda])) {
                $this->langkahBerikutnya($calon);

                $tanda = $this->tandaUrutan($calon);
            }

            $urutanTerpakai[$tanda] = true;

            $hasil = $calon;
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | IDENTITAS URUTAN SOAL
    |--------------------------------------------------------------------------
    */

    private function tandaUrutan(array $bagian): string
    {
        $urutan = [];

        foreach ($bagian as $group) {
            $urutan[] = implode(
                ',',
                array_column($group['soals'], 'id')
            );
        }

        return implode('|', $urutan);
    }

    /*
    |--------------------------------------------------------------------------
    | SUSUNAN BERIKUTNYA
    |--------------------------------------------------------------------------
    |
    | Digunakan ketika hasil pengacakan memiliki urutan yang sama.
    |
    */

    private function langkahBerikutnya(
        array &$bagian
    ): void {
        foreach (array_keys($bagian) as $tipe) {
            $soals = $bagian[$tipe]['soals'];

            $jumlah = count($soals);

            $i = $jumlah - 2;

            while (
                $i >= 0
                && $soals[$i]['id'] >= $soals[$i + 1]['id']
            ) {
                $i--;
            }

            if ($i < 0) {
                $bagian[$tipe]['soals'] = array_reverse($soals);

                continue;
            }

            $j = $jumlah - 1;

            while ($soals[$j]['id'] <= $soals[$i]['id']) {
                $j--;
            }

            [$soals[$i], $soals[$j]] = [
                $soals[$j],
                $soals[$i],
            ];

            $awal = array_slice($soals, 0, $i + 1);

            $akhir = array_reverse(
                array_slice($soals, $i + 1)
            );

            $bagian[$tipe]['soals'] = array_merge(
                $awal,
                $akhir
            );

            return;
        }
    }
}