<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jawaban Kuesioner</title>
</head>
<body>

<h2>Tambah Jawaban Kuesioner</h2>

@if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('jawaban.store') }}" method="POST">
@csrf

{{-- Responden --}}
<label>Responden</label><br>
<select name="responden_id" required>
    <option value="">-- Pilih Responden --</option>
    @foreach($responden as $r)
        <option value="{{ $r->id }}"
            {{ old('responden_id') == $r->id ? 'selected' : '' }}>
            {{ $r->nim }} - {{ $r->nama_lengkap }}
        </option>
    @endforeach
</select>
<br><br>

{{-- Kuesioner --}}
<label>Kuesioner</label><br>
<select name="kuesioner_id" id="kuesioner_id" required>
    <option value="">-- Pilih Kuesioner --</option>
    @foreach($kuesioner as $k)
        <option value="{{ $k->id }}"
                data-metode="{{ $k->metode_hitung }}"
                {{ old('kuesioner_id') == $k->id ? 'selected' : '' }}>
            {{ $k->judul_kuesioner }} ({{ $k->jenis_evaluasi }})
        </option>
    @endforeach
</select>
<br><br>

{{-- Nilai Penilaian --}}
<label id="label-nilai">Nilai Penilaian</label><br>
<select name="nilai_jawaban" id="nilai_jawaban">
    <option value="">-- Pilih Nilai --</option>
    <option value="1" {{ old('nilai_jawaban') == 1 ? 'selected' : '' }}>1</option>
    <option value="2" {{ old('nilai_jawaban') == 2 ? 'selected' : '' }}>2</option>
    <option value="3" {{ old('nilai_jawaban') == 3 ? 'selected' : '' }}>3</option>
    <option value="4" {{ old('nilai_jawaban') == 4 ? 'selected' : '' }}>4</option>
    <option value="5" {{ old('nilai_jawaban') == 5 ? 'selected' : '' }}>5</option>
</select>

<small id="keterangan-nilai"
       style="display:block;margin-top:5px;color:#555;">
</small>
<br><br>

{{-- Jawaban Teks (untuk pertanyaan terbuka) --}}
<label>Jawaban Teks (opsional)</label><br>
<textarea name="teks_jawaban" rows="3" cols="50">{{ old('teks_jawaban') }}</textarea>
<br><br>

<button type="submit">Simpan Jawaban</button>
<a href="{{ route('jawaban.index') }}">Kembali</a>

</form>

{{-- Script Dinamis --}}
<script>
document.getElementById('kuesioner_id').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const metode = selected.dataset.metode;

    const label = document.getElementById('label-nilai');
    const ket   = document.getElementById('keterangan-nilai');

    if (metode === 'Skala Likert') {
        label.innerText = 'Nilai Penilaian (Skala Likert)';
        ket.innerText = '1 = Sangat Tidak Puas … 5 = Sangat Puas';
    }
    else if (metode === 'CSI') {
        label.innerText = 'Nilai Penilaian (CSI)';
        ket.innerText = 'Nilai kepuasan responden (digunakan untuk perhitungan CSI)';
    }
    else if (metode === 'SAW') {
        label.innerText = 'Nilai Penilaian (SAW)';
        ket.innerText = 'Nilai kinerja karyawan (digunakan dalam metode SAW)';
    }
    else {
        label.innerText = 'Nilai Penilaian';
        ket.innerText = '';
    }
});
</script>

</body>
</html>
