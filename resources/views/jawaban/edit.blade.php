<!DOCTYPE html>
<html>
<head>
    <title>Edit Jawaban</title>
</head>
<body>

<h2>Edit Jawaban Kuesioner</h2>

@if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('jawaban.update', $jawaban->id) }}" method="POST">
@csrf
@method('PUT')

<label>Responden</label><br>
<select name="responden_id" required>
    @foreach($responden as $r)
        <option value="{{ $r->id }}" {{ $jawaban->responden_id == $r->id ? 'selected' : '' }}>
            {{ $r->nim }} - {{ $r->nama_lengkap }}
        </option>
    @endforeach
</select><br><br>

<label>Kuesioner</label><br>
<select name="kuesioner_id" required>
    @foreach($kuesioner as $k)
        <option value="{{ $k->id }}" {{ $jawaban->kuesioner_id == $k->id ? 'selected' : '' }}>
            {{ $k->judul_kuesioner }} ({{ $k->jenis_evaluasi }})
        </option>
    @endforeach
</select><br><br>

<label>Nilai Jawaban (1-5)</label><br>
<select name="nilai_jawaban">
    <option value="">-- Pilih Nilai --</option>
    @for($i = 1; $i <= 5; $i++)
        <option value="{{ $i }}" {{ old('nilai_jawaban', $jawaban->nilai_jawaban) == $i ? 'selected' : '' }}>{{ $i }}</option>
    @endfor
</select><br><br>

<label>Jawaban Teks (opsional)</label><br>
<textarea name="teks_jawaban" rows="3" cols="50">{{ old('teks_jawaban', $jawaban->teks_jawaban) }}</textarea><br><br>

<button type="submit">Update</button>
<a href="{{ route('jawaban.index') }}">Kembali</a>

</form>
</body>
</html>
