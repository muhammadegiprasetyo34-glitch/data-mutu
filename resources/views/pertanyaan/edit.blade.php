@extends('layouts.admin')
@section('title', 'Edit Pertanyaan | SIDAMU')
@section('page_title', 'Edit Pertanyaan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('pertanyaan.index', $pertanyaan->kuesioner_id) }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Pertanyaan
        </a>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square text-indigo-500"></i> Edit Pertanyaan
        </h3>

        <form action="{{ route('pertanyaan.update', $pertanyaan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Pertanyaan <span class="text-red-500">*</span></label>
                <select name="tipe_pertanyaan" id="tipe_pertanyaan" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-100 outline-none" onchange="togglePilihan()">
                    <option value="likert" {{ $pertanyaan->tipe_pertanyaan == 'likert' ? 'selected' : '' }}>Skala Linier</option>
                    <option value="rating" {{ $pertanyaan->tipe_pertanyaan == 'rating' ? 'selected' : '' }}>Rating Bintang</option>
                    <option value="pilihan_ganda" {{ $pertanyaan->tipe_pertanyaan == 'pilihan_ganda' ? 'selected' : '' }}>Pilihan Ganda</option>
                    <option value="checkbox" {{ $pertanyaan->tipe_pertanyaan == 'checkbox' ? 'selected' : '' }}>Kotak Centang</option>
                    <option value="dropdown" {{ $pertanyaan->tipe_pertanyaan == 'dropdown' ? 'selected' : '' }}>Drop-down</option>
                    <option value="teks_singkat" {{ $pertanyaan->tipe_pertanyaan == 'teks_singkat' ? 'selected' : '' }}>Jawaban Singkat</option>
                    <option value="teks" {{ $pertanyaan->tipe_pertanyaan == 'teks' ? 'selected' : '' }}>Paragraf</option>
                    <option value="judul_bagian" {{ $pertanyaan->tipe_pertanyaan == 'judul_bagian' ? 'selected' : '' }}>Judul / Pembatas Bagian</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Teks Pertanyaan <span class="text-red-500">*</span></label>
                <textarea name="teks_pertanyaan" rows="3" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-100 outline-none">{{ $pertanyaan->teks_pertanyaan }}</textarea>
            </div>

            <div id="skala_container" class="mb-4 {{ in_array($pertanyaan->tipe_pertanyaan, ['likert', 'rating']) ? '' : 'hidden' }}">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Skala Maksimal / Jumlah Bintang</label>
                <select name="skala_max" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none">
                    <option value="3" {{ $pertanyaan->skala_max == 3 ? 'selected' : '' }}>3</option>
                    <option value="4" {{ $pertanyaan->skala_max == 4 ? 'selected' : '' }}>4</option>
                    <option value="5" {{ $pertanyaan->skala_max == 5 ? 'selected' : '' }}>5</option>
                    <option value="7" {{ $pertanyaan->skala_max == 7 ? 'selected' : '' }}>7</option>
                    <option value="10" {{ $pertanyaan->skala_max == 10 ? 'selected' : '' }}>10</option>
                </select>
            </div>

            <div id="pilihan_container" class="{{ in_array($pertanyaan->tipe_pertanyaan, ['pilihan_ganda', 'checkbox', 'dropdown']) ? '' : 'hidden' }}">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Pilihan Jawaban</label>
                <div id="pilihan_list" class="space-y-2">
                    @foreach($pertanyaan->pilihan as $idx => $p)
                        @if($p->teks_pilihan !== '_default_')
                        <div class="flex items-center gap-2 pilihan-item">
                            <input type="text" name="pilihan[{{ $idx }}][teks]" value="{{ $p->teks_pilihan }}" class="flex-1 px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm outline-none" placeholder="Teks Pilihan">
                            <input type="number" name="pilihan[{{ $idx }}][bobot]" value="{{ $p->bobot }}" class="w-24 px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm outline-none" placeholder="Bobot">
                            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 px-2"><i class="fa-solid fa-times"></i></button>
                        </div>
                        @endif
                    @endforeach
                </div>
                <button type="button" onclick="addPilihan()" class="mt-2 text-sm text-indigo-600 font-medium hover:text-indigo-800"><i class="fa-solid fa-plus mr-1"></i> Tambah Pilihan</button>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('pertanyaan.index', $pertanyaan->kuesioner_id) }}" class="px-6 py-2 bg-slate-100 text-slate-600 font-semibold rounded-lg hover:bg-slate-200 transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg shadow hover:bg-indigo-700 transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let pIdx = {{ count($pertanyaan->pilihan) + 1 }};
    function addPilihan() {
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2 pilihan-item';
        div.innerHTML = `
            <input type="text" name="pilihan[${pIdx}][teks]" class="flex-1 px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm outline-none" placeholder="Teks Pilihan">
            <input type="number" name="pilihan[${pIdx}][bobot]" class="w-24 px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm outline-none" placeholder="Bobot">
            <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 px-2"><i class="fa-solid fa-times"></i></button>
        `;
        document.getElementById('pilihan_list').appendChild(div);
        pIdx++;
    }

    function togglePilihan() {
        const tipe = document.getElementById('tipe_pertanyaan').value;
        const tipeSkala = ['likert', 'rating'];
        const tipeHasPilihan = ['pilihan_ganda', 'checkbox', 'dropdown'];

        document.getElementById('skala_container').classList.toggle('hidden', !tipeSkala.includes(tipe));
        document.getElementById('pilihan_container').classList.toggle('hidden', !tipeHasPilihan.includes(tipe));
        
        if(tipeHasPilihan.includes(tipe) && document.querySelectorAll('.pilihan-item').length === 0) {
            addPilihan();
        }
    }
</script>
@endsection
