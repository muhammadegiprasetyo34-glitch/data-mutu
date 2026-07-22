<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm whitespace-nowrap">
        <thead>
        <tr class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 font-semibold border-b border-slate-100">
            <th class="px-5 py-3 w-10 text-center">#</th>
            <th class="px-5 py-3">Responden</th>
            <th class="px-5 py-3 text-center w-28">Jml Jawaban</th>
            <th class="px-5 py-3 text-center w-32">Rata-rata Nilai</th>
            <th class="px-5 py-3 text-center w-32">Hasil Akhir</th>
            <th class="px-5 py-3 text-center w-24">Detail</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-50">
        @foreach($jawabanPerResponden as $respondenId => $jawabanList)
        @php
            $resp    = $jawabanList->first()->responden;
            $nilaiList = $jawabanList->pluck('nilai_jawaban')->filter()->values();
            $rataRata  = $nilaiList->count() > 0 ? round($nilaiList->avg(), 1) : null;
            $rowIdx    = $loop->index + 1;
            
            $totalBobot = 0;
            $countBobot = 0;
            foreach($jawabanList as $j) {
                $skalaMax = $j->pertanyaan->skala_max ?? 5;
                $bobot = ($j->nilai_jawaban !== null && $skalaMax > 0) ? ($j->nilai_jawaban / $skalaMax) * 100 : null;
                if ($bobot !== null) {
                    $totalBobot += $bobot;
                    $countBobot++;
                }
            }
            $hasilAkhir = $countBobot > 0 ? round($totalBobot / $countBobot, 1) : null;
            $kategoriColor = '';
            if ($hasilAkhir !== null) {
                $kategoriColor = $hasilAkhir >= 80 ? 'bg-emerald-100 text-emerald-800' : ($hasilAkhir >= 60 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800');
            }
        @endphp
        <tr class="hover:bg-slate-50/60 transition-colors group/row">
            <td class="px-5 py-3 text-center text-slate-400 text-xs font-medium">{{ $rowIdx }}</td>
            <td class="px-5 py-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr($resp->nama_lengkap ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        @if($resp->jenis_responden === 'tenaga_kependidikan' && str_contains($kuesioner->jenis_evaluasi, 'Kinerja'))
                            <div class="flex flex-col">
                                <p class="font-bold text-emerald-700 text-sm mb-0.5">
                                    <i class="fa-solid fa-user-check mr-1 text-[10px]"></i>Dinilai: {{ $resp->nama_karyawan ?: '-' }}
                                </p>
                                <p class="text-xs font-medium text-slate-600">
                                    <i class="fa-solid fa-user-pen mr-1 text-[10px]"></i>Penilai: {{ $resp->nama_lengkap ?? '-' }}
                                </p>
                                <p class="text-[10px] text-slate-400 mt-0.5">
                                    @if($resp->nik_pegawai) NIK Penilai: {{ $resp->nik_pegawai }} @endif
                                </p>
                            </div>
                        @else
                            <p class="font-semibold text-slate-800 text-sm">{{ $resp->nama_lengkap ?? '-' }}</p>
                            <p class="text-[10px] text-slate-400">
                                @if($resp->nim)
                                    NIM: {{ $resp->nim }}
                                @elseif($resp->nik_pegawai)
                                    NIK: {{ $resp->nik_pegawai }}
                                @endif
                            </p>
                            
                            @php
                                $dosenInfo = [];
                                foreach($jawabanList as $j) {
                                    $t = strtolower($j->pertanyaan->teks_pertanyaan ?? '');
                                    // Cari pertanyaan yang menanyakan nama dosen pembimbing
                                    if ((str_contains($t, 'dosen') || str_contains($t, 'pembimbing')) && !empty($j->teks_jawaban) && strlen($j->teks_jawaban) < 50) {
                                        $dosenInfo[] = $j->teks_jawaban;
                                    }
                                }
                                $dosenInfo = array_unique($dosenInfo);
                            @endphp
                            @if(count($dosenInfo) > 0)
                                <p class="text-[10px] font-semibold text-emerald-600 mt-1">
                                    <i class="fa-solid fa-chalkboard-user mr-1"></i> Pembimbing: {{ implode(', ', array_slice($dosenInfo, 0, 2)) }}
                                </p>
                            @endif
                        @endif
                    </div>
                </div>
            </td>
            <td class="px-5 py-3 text-center">
                <span class="bg-blue-50 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $jawabanList->count() }}
                </span>
            </td>
            <td class="px-5 py-3 text-center">
                @if($rataRata !== null)
                    <span class="font-extrabold text-sm
                        {{ $rataRata >= 4 ? 'text-emerald-600' : ($rataRata >= 3 ? 'text-amber-600' : 'text-red-500') }}">
                        {{ $rataRata }}
                    </span>
                @else
                    <span class="text-xs text-slate-400 italic">Teks</span>
                @endif
            </td>
            <td class="px-5 py-3 text-center">
                @if($hasilAkhir !== null)
                    <span class="font-bold text-xs px-2.5 py-1 rounded-full {{ $kategoriColor }}">
                        {{ $hasilAkhir }}%
                    </span>
                @else
                    <span class="text-xs text-slate-400 italic">-</span>
                @endif
            </td>
            <td class="px-5 py-3 text-center">
                <button type="button"
                    onclick="toggleDetail('detail-{{ $kuesioner->id }}-{{ $respondenId }}')"
                    class="text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-semibold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1 mx-auto">
                    <i class="fa-solid fa-eye"></i> Detail
                </button>
            </td>
        </tr>
        {{-- Row detail jawaban (tersembunyi, expand per responden) --}}
        <tr id="detail-{{ $kuesioner->id }}-{{ $respondenId }}" class="hidden">
            <td colspan="6" class="px-5 pb-4 pt-0 bg-indigo-50/30">
                <div class="border border-indigo-100 rounded-xl overflow-hidden mt-1">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-indigo-50 text-indigo-700 font-semibold text-[10px] uppercase">
                                <th class="px-4 py-2 w-8 text-center">No</th>
                                <th class="px-4 py-2">Pertanyaan</th>
                                <th class="px-4 py-2 text-center w-16">Nilai</th>
                                <th class="px-4 py-2 text-center w-16">Skala</th>
                                <th class="px-4 py-2 text-center w-24">Bobot (%)</th>
                                <th class="px-4 py-2">Teks Jawaban</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-indigo-50/50 bg-white">
                            @foreach($jawabanList->sortBy('pertanyaan.urutan') as $jIdx => $j)
                            <tr class="hover:bg-indigo-50/30">
                                <td class="px-4 py-2 text-center text-slate-400">{{ $jIdx + 1 }}</td>
                                <td class="px-4 py-2 text-slate-700 leading-snug">
                                    {{ $j->pertanyaan->teks_pertanyaan ?? '-' }}
                                </td>
                                <td class="px-4 py-2 text-center">
                                    @if($j->nilai_jawaban !== null)
                                        <span class="font-extrabold text-blue-600 text-sm">{{ $j->nilai_jawaban }}</span>
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-center text-slate-400">
                                    {{ $skalaMax }}
                                </td>
                                <td class="px-4 py-2 text-center">
                                    @php
                                        $skalaMax = $j->pertanyaan->skala_max ?? 5;
                                        $bobot = ($j->nilai_jawaban !== null && $skalaMax > 0) ? round(($j->nilai_jawaban / $skalaMax) * 100, 1) : null;
                                    @endphp
                                    @if($bobot !== null)
                                        @php
                                            $bobotColor = $bobot >= 80 ? 'text-emerald-600 bg-emerald-50'
                                                : ($bobot >= 60 ? 'text-amber-600 bg-amber-50'
                                                : 'text-red-600 bg-red-50');
                                        @endphp
                                        <span class="font-extrabold text-xs px-2 py-0.5 rounded-full {{ $bobotColor }}">
                                            {{ $bobot }}%
                                        </span>
                                    @else
                                        <span class="text-slate-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-slate-500 italic">
                                    {{ $j->teks_jawaban ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        {{-- Summary row --}}
                        @if($countBobot > 0)
                        <tfoot>
                            <tr class="bg-gradient-to-r from-indigo-50 to-blue-50 border-t-2 border-indigo-200">
                                <td colspan="4" class="px-4 py-2.5 text-right">
                                    <span class="text-xs font-extrabold text-indigo-800 uppercase tracking-wider">
                                        Rata-rata Bobot
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    @php
                                        $avgBobot = round($totalBobot / $countBobot, 1);
                                        $avgColor = $avgBobot >= 80 ? 'text-emerald-700 bg-emerald-100 border-emerald-300'
                                            : ($avgBobot >= 60 ? 'text-amber-700 bg-amber-100 border-amber-300'
                                            : 'text-red-700 bg-red-100 border-red-300');
                                    @endphp
                                    <span class="font-black text-sm px-3 py-1 rounded-full border {{ $avgColor }}">
                                        {{ $avgBobot }}%
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-xs text-slate-400">
                                    dari {{ $countBobot }} pertanyaan
                                </td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
