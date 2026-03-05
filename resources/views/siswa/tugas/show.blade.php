@extends('layouts.dashboard')
@section('title','Detail Tugas — Skoolia')
@section('page-title','Detail Tugas')
@section('page-subtitle', $tuga->judul)

@section('content')
<div style="max-width:760px;margin:0 auto">

    {{-- Header --}}
    <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px;margin-bottom:20px">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px">
            <div>
                <h2 style="font-family:Sora,sans-serif;font-weight:700;font-size:1.2rem;margin-bottom:6px">{{ $tuga->judul }}</h2>
                <div style="font-size:.85rem;color:#4DB8E8">{{ $tuga->mata_pelajaran }} · Kelas {{ $tuga->kelas }}</div>
                <div style="font-size:.8rem;color:rgba(255,255,255,.35);margin-top:2px">Oleh: {{ $tuga->guru->name ?? '—' }}</div>
            </div>
            @php $daysLeft = (int) now()->startOfDay()->diffInDays($tuga->deadline->startOfDay(), false); $isPast = $tuga->deadline->isPast(); @endphp
            <div style="text-align:center;padding:12px 20px;border-radius:12px;background:{{ $isPast ? 'rgba(239,68,68,.08)' : 'rgba(255,255,255,.04)' }};border:1px solid {{ $isPast ? 'rgba(239,68,68,.2)' : 'rgba(255,255,255,.1)' }};flex-shrink:0">
                <div style="font-size:.68rem;color:rgba(255,255,255,.35);margin-bottom:4px">Deadline</div>
                <div style="font-size:1rem;font-weight:700;color:{{ $isPast ? '#f87171' : 'white' }}">{{ $tuga->deadline->format('d M Y') }}</div>
                <div style="font-size:.7rem;margin-top:2px;color:{{ $isPast ? '#f87171' : 'rgba(255,255,255,.3)' }}">
                    {{ $isPast ? 'Sudah lewat' : ($daysLeft === 0 ? 'Hari ini!' : $daysLeft.' hari lagi') }}
                </div>
            </div>
        </div>

        @if($tuga->deskripsi)
        <div style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);border-radius:10px;padding:16px">
            <div style="font-size:.7rem;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px">Instruksi</div>
            <p style="font-size:.9rem;line-height:1.7;color:rgba(255,255,255,.7);white-space:pre-wrap;margin:0">{{ $tuga->deskripsi }}</p>
        </div>
        @endif
    </div>

    {{-- Sudah dikumpulkan --}}
    @if($pengumpulan)
    <div style="background:rgba(126,211,33,.06);border:1px solid rgba(126,211,33,.2);border-radius:16px;padding:24px;margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:{{ ($pengumpulan->feedback || $pengumpulan->file_path) ? '16px' : '0' }}">
            <span style="font-size:1.4rem">✅</span>
            <div style="flex:1">
                <div style="font-weight:700;font-size:.9rem;color:#7ED321">Tugas Sudah Dikumpulkan</div>
                <div style="font-size:.75rem;color:rgba(255,255,255,.35)">{{ $pengumpulan->dikumpulkan_at?->format('d M Y, H:i') }}</div>
            </div>
            @if($pengumpulan->status === 'dinilai')
            <div style="text-align:center;padding:10px 20px;border-radius:10px;background:rgba(126,211,33,.15);border:1px solid rgba(126,211,33,.3)">
                <div style="font-size:.68rem;color:rgba(255,255,255,.45)">Nilai</div>
                <div style="font-family:Sora,sans-serif;font-size:2rem;font-weight:800;color:#7ED321">{{ $pengumpulan->nilai }}</div>
            </div>
            @endif
        </div>

        @if($pengumpulan->catatan)
        <div style="font-size:.85rem;color:rgba(255,255,255,.5);margin-bottom:12px;padding:10px 14px;background:rgba(255,255,255,.03);border-radius:8px;margin-top:20px">
            <span style="font-size:.7rem;color:rgba(255,255,255,.3);display:block;margin-bottom:4px">Catatan kamu:</span>
            {{ $pengumpulan->catatan }}
        </div>
        @endif

        @if($pengumpulan->file_path)
        <div style="margin-bottom:12px">
            <div style="font-size:.7rem;color:rgba(255,255,255,.35);margin-bottom:6px">File yang dikumpulkan:</div>
            @php $ext = pathinfo($pengumpulan->file_path, PATHINFO_EXTENSION); @endphp
            @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp']))
            <img src="{{ asset('storage/'.$pengumpulan->file_path) }}" alt="File tugas"
                 style="max-width:100%;max-height:300px;border-radius:10px;border:1px solid rgba(255,255,255,.1);object-fit:contain;background:rgba(0,0,0,.3)">
            @else
            <a href="{{ asset('storage/'.$pengumpulan->file_path) }}" target="_blank"
               style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:8px;background:rgba(77,184,232,.12);border:1px solid rgba(77,184,232,.2);color:#4DB8E8;text-decoration:none;font-size:.85rem">
                📎 Download File
            </a>
            @endif
        </div>
        @endif

        @if($pengumpulan->feedback)
        <div style="padding:12px 14px;background:rgba(77,184,232,.07);border-radius:10px;border:1px solid rgba(77,184,232,.15)">
            <div style="font-size:.7rem;color:#4DB8E8;font-weight:600;margin-bottom:4px">Feedback Guru:</div>
            <div style="font-size:.875rem;color:rgba(255,255,255,.7)">{{ $pengumpulan->feedback }}</div>
        </div>
        @endif
    </div>
    @endif

    {{-- Form kumpulkan --}}
    @if(!$pengumpulan || $pengumpulan->status !== 'dinilai')
    <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px">
        <div style="font-family:Sora,sans-serif;font-weight:700;font-size:.95rem;margin-bottom:16px">
            {{ $pengumpulan ? '✏️ Edit Pengumpulan' : '📤 Kumpulkan Tugas' }}
        </div>
        <form action="{{ route('siswa.tugas.kumpulkan', $tuga) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.55);margin-bottom:8px">Catatan (opsional)</label>
                <textarea name="catatan" rows="4" placeholder="Tambahkan catatan untuk guru..."
                          style="width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;color:white;font-size:.9rem;outline:none;resize:vertical;box-sizing:border-box"
                          onfocus="this.style.borderColor='#4DB8E8'" onblur="this.style.borderColor='rgba(255,255,255,.1)'">{{ old('catatan', $pengumpulan?->catatan) }}</textarea>
            </div>

            {{-- Upload foto/file --}}
            <div style="margin-bottom:20px">
                <label style="display:block;font-size:.8rem;font-weight:600;color:rgba(255,255,255,.55);margin-bottom:8px">
                    Upload Foto / File Jawaban (opsional)
                </label>
                <div id="dropZone" style="border:2px dashed rgba(77,184,232,.3);border-radius:12px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;background:rgba(77,184,232,.03)"
                     onclick="document.getElementById('fileInput').click()"
                     ondragover="event.preventDefault();this.style.borderColor='#4DB8E8';this.style.background='rgba(77,184,232,.08)'"
                     ondragleave="this.style.borderColor='rgba(77,184,232,.3)';this.style.background='rgba(77,184,232,.03)'"
                     ondrop="handleDrop(event)">
                    <div id="dropText">
                        <div style="font-size:2rem;margin-bottom:8px">📎</div>
                        <div style="font-size:.875rem;color:rgba(255,255,255,.5)">Klik atau drag file ke sini</div>
                        <div style="font-size:.75rem;color:rgba(255,255,255,.3);margin-top:4px">JPG, PNG, PDF, DOC (maks. 5MB)</div>
                    </div>
                    <div id="filePreview" style="display:none"></div>
                </div>
                <input type="file" id="fileInput" name="file" accept="image/*,.pdf,.doc,.docx"
                       style="display:none" onchange="previewFile(this)">
                @error('file') <p style="color:#f87171;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="display:flex;gap:10px;align-items:center">
                @if($isPast && !$pengumpulan)
                <button disabled style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.25);font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:not-allowed">
                    Deadline Sudah Lewat
                </button>
                @else
                <button type="submit" style="background:linear-gradient(135deg,#7ED321,#5EAA15);color:#111E4A;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:pointer">
                    {{ $pengumpulan ? 'Perbarui Jawaban' : 'Kumpulkan Sekarang' }}
                </button>
                @endif
                <a href="{{ route('siswa.tugas.index') }}" style="padding:11px 20px;border-radius:10px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);text-decoration:none;font-size:.9rem">Kembali</a>
            </div>
        </form>
    </div>
    @else
    <div style="text-align:center;padding:16px">
        <a href="{{ route('siswa.tugas.index') }}" style="font-size:.875rem;padding:10px 24px;border-radius:10px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.6);text-decoration:none">← Kembali ke daftar tugas</a>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
function previewFile(input) {
    const file  = input.files[0];
    if (!file) return;
    const zone  = document.getElementById('dropZone');
    const text  = document.getElementById('dropText');
    const prev  = document.getElementById('filePreview');
    text.style.display = 'none';
    prev.style.display = 'block';

    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
            prev.innerHTML = `
                <img src="${e.target.result}" style="max-height:180px;border-radius:8px;object-fit:contain;margin-bottom:8px">
                <div style="font-size:.8rem;color:rgba(255,255,255,.6)">${file.name}</div>
                <button type="button" onclick="clearFile()" style="margin-top:8px;font-size:.75rem;padding:4px 12px;border-radius:6px;background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25);cursor:pointer">Hapus</button>
            `;
        };
        reader.readAsDataURL(file);
    } else {
        prev.innerHTML = `
            <div style="font-size:2rem;margin-bottom:8px">📄</div>
            <div style="font-size:.875rem;color:rgba(255,255,255,.7)">${file.name}</div>
            <div style="font-size:.75rem;color:rgba(255,255,255,.35);margin-top:4px">${(file.size/1024).toFixed(1)} KB</div>
            <button type="button" onclick="clearFile()" style="margin-top:8px;font-size:.75rem;padding:4px 12px;border-radius:6px;background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25);cursor:pointer">Hapus</button>
        `;
    }
}

function clearFile() {
    document.getElementById('fileInput').value = '';
    document.getElementById('dropText').style.display = 'block';
    document.getElementById('filePreview').style.display = 'none';
}

function handleDrop(e) {
    e.preventDefault();
    const input = document.getElementById('fileInput');
    input.files = e.dataTransfer.files;
    previewFile(input);
    document.getElementById('dropZone').style.borderColor = 'rgba(77,184,232,.3)';
    document.getElementById('dropZone').style.background  = 'rgba(77,184,232,.03)';
}
</script>
@endpush
