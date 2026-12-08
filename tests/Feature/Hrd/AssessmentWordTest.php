<?php

use App\Models\Assessment;
use App\Models\Jabatan;
use App\Models\Soal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('exports the assigned questions with level weights and a matching answer key', function (int $level, array $counts, int $mj) {
    $jabatan = Jabatan::create(['nama_jabatan' => 'Operator', 'tipe_jabatan' => 'operasional', 'level_jabatan' => $level]);
    $assessment = Assessment::create(['nama_assessment' => 'Ujian & SOP', 'jabatan_id' => $jabatan->id]);
    $original = 0;
    foreach (['benar_salah' => $counts[2], 'multi_jawaban' => $counts[1], 'pilihan_ganda' => $counts[0]] as $tipe => $count) {
        for ($i = 1; $i <= $count; ++$i) {
            $soal = Soal::create(['jabatan_id' => $jabatan->id, 'pertanyaan' => "$tipe $i",
                'tipe_soal' => $tipe, 'tipe_prosedur' => 'pengoperasian_jabatan', 'nilai_point' => 1]);
            foreach (['A', 'B', 'C'] as $kode) {
                if ($tipe === 'benar_salah' && $kode === 'C') {
                    continue;
                }
                $soal->pilihanJawabans()->create(['kode' => $kode,
                    'teks_jawaban' => $tipe === 'benar_salah' ? ($kode === 'A' ? 'Benar' : 'Salah') : "Opsi $kode",
                    'is_benar' => $kode === 'B' || ($tipe === 'multi_jawaban' && $kode === 'C')]);
            }
            $assessment->soals()->attach($soal->id, ['nomor_soal' => ++$original]);
        }
    }

    $url = route('hrd.assessment.word', $assessment);
    $this->actingAs(User::factory()->create(['role' => 'karyawan']))->get($url)->assertForbidden();
    $response = $this->actingAs(User::factory()->create(['role' => 'hrd']))->get($url)->assertOk();
    $response->assertDownload('ujian-sop-'.$assessment->id.'.docx');
    $path = tempnam(sys_get_temp_dir(), 'word-test');
    try {
        file_put_contents($path, $response->streamedContent());
        $zip = new ZipArchive();
        expect($zip->open($path))->toBeTrue();
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        $doc = new DOMDocument();
        expect($doc->loadXML($xml))->toBeTrue();
        $xpath = new DOMXPath($doc);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $rows = [];
        foreach ($xpath->query('//w:body/w:p') as $paragraph) {
            $text = '';
            foreach ($xpath->query('.//w:t | .//w:br', $paragraph) as $run) {
                $text .= $run->localName === 'br' ? "\n" : $run->textContent;
            }
            $rows[] = $text;
        }
        $key = array_search('Kunci Jawaban', $rows, true);
        $questions = array_slice($rows, 0, $key);
        expect($rows[0])->toBe('Ujian & SOP')
            ->and($rows[1])->toContain(array_sum($counts).' soal', '100 poin')->not->toContain('Komposisi khusus')
            ->and($questions)->toContain('1. pilihan_ganda 1 (1 poin)', ($counts[0] + 1).'. multi_jawaban 1 ('.$mj.' poin)',
                'B. Soal Multijawaban (Setiap soal '.$mj.' poin. Total '.($mj * $counts[1]).' poin)',
                $original.'. benar_salah '.$counts[2].' (1 poin)  (     )');
        $answers = array_slice($rows, $key + 2);
        $keys = array_values(array_filter($answers, fn ($row) => str_starts_with($row, 'Jawaban: ')));
        $repeated = array_values(array_filter($answers, fn ($row) => !str_starts_with($row, 'Jawaban: ')));
        expect($repeated)->toBe(array_slice($questions, 2))
            ->and($keys)->toHaveCount($original)
            ->and($keys[0])->toBe('Jawaban: B')
            ->and($keys[$counts[0]])->toBe('Jawaban: B, C')
            ->and(end($answers))->toBe('Jawaban: Salah');
    } finally {
        unlink($path);
    }
})->with([[1, [30, 20, 10], 3], [2, [20, 30, 20], 2], [3, [50, 20, 10], 2],
    [4, [50, 30, 20], 1], [5, [50, 30, 20], 1]]);
