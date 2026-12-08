<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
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

    public function __invoke(Assessment $assessment)
    {
        $assessment->load('jabatan');
        $soals = $assessment->soals()->orderByPivot('nomor_soal')->orderBy('soals.id')
            ->with(['pilihanJawabans' => fn ($query) => $query->orderBy('kode')->orderBy('id')])
            ->get();

        $bagian = [];
        foreach (self::BAGIAN as $tipe => $judul) {
            $bagian[$tipe] = ['judul' => $judul, 'soals' => [], 'bobot' => [], 'total' => 0];
        }

        foreach ($soals as $soal) {
            $tipe = $soal->tipe_soal === 'pilihan_tunggal' ? 'pilihan_ganda' : $soal->tipe_soal;
            $pilihan = $soal->pilihanJawabans;
            $benar = $pilihan->where('is_benar', true);
            if (!isset($bagian[$tipe]) || $pilihan->count() < 2 || $benar->isEmpty()
                || ($tipe !== 'multi_jawaban' && $benar->count() !== 1)) {
                return to_route('hrd.assessment.show', $assessment)->with('word_error',
                    'Periksa tipe soal, pilihan, dan kunci jawaban soal nomor '.$soal->pivot->nomor_soal.' sebelum mengunduh.');
            }

            $poin = $assessment->nilaiPointUntukSoal($soal);
            $bagian[$tipe]['soals'][] = [
                'teks' => $soal->pertanyaan,
                'pilihan' => $pilihan,
                'poin' => $poin,
                'kunci' => $tipe === 'benar_salah' ? $benar->first()->teks_jawaban : $benar->implode('kode', ', '),
            ];
            $bagian[$tipe]['bobot'][(string) $poin] = $poin;
            $bagian[$tipe]['total'] += $poin;
        }

        if ($soals->isEmpty()) {
            return to_route('hrd.assessment.show', $assessment)->with('word_error', 'Assessment ini belum memiliki soal.');
        }

        $level = $assessment->jabatan?->tipe_jabatan === 'operasional'
            ? (int) $assessment->jabatan->level_jabatan : null;
        $jumlah = array_values(array_map(fn ($data) => count($data['soals']), $bagian));
        $khusus = isset(self::KOMPOSISI[$level]) && self::KOMPOSISI[$level] !== $jumlah;
        $xml = view('hrd.assessment.word.document', compact('assessment', 'bagian', 'jumlah', 'level', 'khusus'))->render();
        $nama = Str::limit(Str::slug($assessment->nama_assessment), 110, '');
        $filename = ($nama ?: 'assessment').'-'.$assessment->id.'.docx';

        return response()->streamDownload(function () use ($xml) {
            $zip = new ZipStream(sendHttpHeaders: false, enableZip64: false, defaultEnableZeroHeader: false);
            $zip->addFile('[Content_Types].xml', '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
            $zip->addFile('_rels/.rels', '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
            $zip->addFile('word/document.xml', $xml);
            $zip->finish();
        }, $filename, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Cache-Control' => 'private, no-store']);
    }
}
