@php
$lines = static fn ($text) => preg_split('/\R/u', preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', (string) $text));
@endphp
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:body>
        <w:p>
            <w:pPr>
                <w:jc w:val="center" />
                <w:spacing w:after="120" />
            </w:pPr>

            <w:r>
                <w:rPr>
                    <w:rFonts
                        w:ascii="Times New Roman"
                        w:hAnsi="Times New Roman" />

                    <w:b />
                    <w:sz w:val="24" />
                </w:rPr>

                <w:t>MODEL SOAL {{ $model }}</w:t>
            </w:r>
        </w:p>
        <w:p>
            <w:pPr>
                <w:keepNext />
                <w:jc w:val="center" />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                    <w:b />
                    <w:sz w:val="24" />
                </w:rPr>
                <w:t>{{ implode(' ', $lines($assessment->nama_assessment)) }}</w:t>
            </w:r>
        </w:p>
        <w:p>
            <w:pPr>
                <w:jc w:val="center" />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                </w:rPr>
                <w:t>{{ $level ? "Level $level  |  " : '' }}{{ array_sum($jumlah) }} soal | {{ array_sum(array_column($bagian, 'total')) }} poin{{ $khusus ? '  |  Komposisi khusus' : '' }}</w:t>
            </w:r>
        </w:p>
        @foreach ([false, true] as $tampilkanKunci)
        @php
        $nomor = 0;
        @endphp
        @if ($tampilkanKunci)
        <w:p>
            <w:pPr>
                <w:keepNext />
                <w:pageBreakBefore />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                    <w:b />
                    <w:sz w:val="24" />
                </w:rPr>
                <w:t>Kunci Jawaban</w:t>
            </w:r>
        </w:p>
        <w:p>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                </w:rPr>
                <w:t>{{ implode(' ', $lines($assessment->nama_assessment)) }}</w:t>
            </w:r>
        </w:p>
        @endif
        @foreach ($bagian as $tipe => $group)
        @continue(empty($group['soals']))
        <w:p>
            <w:pPr>
                <w:keepNext />
                <w:spacing w:before="220" w:after="100" />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                    <w:b />
                </w:rPr>
                <w:t>{{ $group['judul'] }} ({{ count($group['bobot']) === 1 ? 'Setiap soal '.reset($group['bobot']).' poin. ' : '' }}Total {{ $group['total'] }} poin)</w:t>
            </w:r>
        </w:p>
        @foreach ($group['soals'] as $item)
        @php
        ++$nomor;
        @endphp
        <w:p>
            <w:pPr>@if ($tipe !== 'benar_salah' || $tampilkanKunci)
                <w:keepNext />@endif
                <w:spacing w:before="120" w:after="30" />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                </w:rPr>
                <w:t xml:space="preserve">{{ $nomor }}. </w:t>
                @foreach ($lines($item['teks']) as $line)
                @unless ($loop->first)
                <w:br />@endunless
                <w:t xml:space="preserve">{{ $line }}</w:t>
                @endforeach
                <w:t xml:space="preserve"> ({{ $item['poin'] }} poin){{ $tipe === 'benar_salah' ? '  (     )' : '' }}</w:t>
            </w:r>
        </w:p>
        @if ($tipe !== 'benar_salah')
        @foreach ($item['pilihan'] as $opsi)
        <w:p>
            <w:pPr>
                <w:spacing w:after="20" />
                <w:ind w:left="360" />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                </w:rPr>
                @foreach ($lines($opsi->kode.'. '.$opsi->teks_jawaban) as $line)
                @unless ($loop->first)
                <w:br />@endunless
                <w:t xml:space="preserve">{{ $line }}</w:t>
                @endforeach
            </w:r>
        </w:p>
        @endforeach
        @endif
        @if ($tampilkanKunci)
        <w:p>
            <w:pPr>
                <w:spacing w:before="40" w:after="100" />
                <w:ind w:left="360" />
            </w:pPr>
            <w:r>
                <w:rPr>
                    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" />
                    <w:b />
                </w:rPr>
                <w:t xml:space="preserve">Jawaban: </w:t>
                @foreach ($lines($item['kunci']) as $line)
                @unless ($loop->first)
                <w:br />@endunless
                <w:t xml:space="preserve">{{ $line }}</w:t>
                @endforeach
            </w:r>
        </w:p>
        @endif
        @endforeach
        @endforeach
        @endforeach
        <w:sectPr>
            <w:pgSz w:w="11906" w:h="16838" />
            <w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" w:header="560" w:footer="560" w:gutter="0" />
        </w:sectPr>
    </w:body>
</w:document>