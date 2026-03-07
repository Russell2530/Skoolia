@extends('layouts.dashboard')
@section('title','Detail Tugas — Skoolia')
@section('page-title','Detail Tugas')
@section('page-subtitle', $tuga->judul)

@section('content')

@push('styles')
<style>
@media(max-width:1024px){
    .rg-stat{grid-template-columns:repeat(2,1fr)!important}
    .rg-main{grid-template-columns:1fr!important}
    .rg-half{grid-template-columns:1fr!important}
    .form-grid{grid-template-columns:1fr!important}
}
@media(max-width:768px){
    .rg-stat{grid-template-columns:1fr 1fr!important;gap:10px!important}
    .rg-main{grid-template-columns:1fr!important;gap:12px!important}
    .rg-half{grid-template-columns:1fr!important;gap:12px!important}
    .form-grid{grid-template-columns:1fr!important;gap:12px!important}
    .table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}
    .hide-mobile{display:none!important}
    .card{border-radius:10px}
    .btn-group{flex-wrap:wrap;gap:8px!important}
}
@media(max-width:480px){
    .rg-stat{grid-template-columns:1fr!important}
}
</style>
@endpush

<div style="max-width:760px;margin:0 auto">

    {{-- Header --}}
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:28px;margin-bottom:20px">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px">
            <div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1.2rem;margin-bottom:6px">{{ $tuga->judul }}</h2>
                <div style="font-size:.85rem;color:#0D9488">{{ $tuga->mata_pelajaran }} · Kelas {{ $tuga->kelas }}</div>
                <div style="font-size:.8rem;color:#94A3B8;margin-top:2px">Oleh: {{ $tuga->guru->name ?? '—' }}</div>
            </div>
            @php $daysLeft = (int) now()->startOfDay()->diffInDays($tuga->deadline->startOfDay(), false); $isPast = $tuga->deadline->isPast(); @endphp
            <div style="text-align:center;padding:12px 20px;border-radius:12px;background:{{ $isPast ? 'rgba(239,68,68,.08)' : '#F8FAFB' }};border:1px solid {{ $isPast ? 'rgba(239,68,68,.2)' : '#E2E8F0' }};flex-shrink:0">
                <div style="font-size:.68rem;color:#94A3B8;margin-bottom:4px">Deadline</div>
                <div style="font-size:1rem;font-weight:700;color:{{ $isPast ? '#EF4444' : 'white' }}">{{ $tuga->deadline->format('d M Y') }}</div>
                <div style="font-size:.7rem;margin-top:2px;color:{{ $isPast ? '#EF4444' : '#94A3B8' }}">
                    {{ $isPast ? 'Sudah lewat' : ($daysLeft === 0 ? 'Hari ini!' : $daysLeft.' hari lagi') }}
                </div>
            </div>
        </div>

        @if($tuga->deskripsi)
        <div style="background:#F8FAFB;border:1px solid #E8ECF0;border-radius:10px;padding:16px">
            <div style="font-size:.7rem;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px">Instruksi</div>
            <p style="font-size:.9rem;line-height:1.7;color:#374151;white-space:pre-wrap;margin:0">{{ $tuga->deskripsi }}</p>
        </div>
        @endif
    </div>

    {{-- Sudah dikumpulkan --}}
    @if($pengumpulan)
    <div style="background:rgba(5,150,105,.06);border:1px solid rgba(5,150,105,.2);border-radius:16px;padding:24px;margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:{{ ($pengumpulan->feedback || $pengumpulan->file_path) ? '16px' : '0' }}">
            <span style="font-size:1.4rem"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            <div style="flex:1">
                <div style="font-weight:700;font-size:.9rem;color:#059669">Tugas Sudah Dikumpulkan</div>
                <div style="font-size:.75rem;color:#94A3B8">{{ $pengumpulan->dikumpulkan_at?->format('d M Y, H:i') }}</div>
            </div>
            @if($pengumpulan->status === 'dinilai')
            <div style="text-align:center;padding:10px 20px;border-radius:10px;background:rgba(5,150,105,.15);border:1px solid rgba(5,150,105,.3);margin-bottom:20px">
                <div style="font-size:.68rem;color:#64748B">Nilai</div>
                <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:2rem;font-weight:800;color:#059669">{{ $pengumpulan->nilai }}</div>
            </div>
            @endif
        </div>

        @if($pengumpulan->catatan)
        <div style="font-size:.85rem;color:#64748B;margin-bottom:12px;padding:10px 14px;background:#F8FAFB;border-radius:8px">
            <span style="font-size:.7rem;color:#94A3B8;display:block;margin-bottom:4px">Catatan kamu:</span>
            {{ $pengumpulan->catatan }}
        </div>
        @endif

        @if($pengumpulan->file_path)
        <div style="margin-bottom:12px">
            <div style="font-size:.7rem;color:#94A3B8;margin-bottom:6px">File yang dikumpulkan:</div>
            @php $ext = pathinfo($pengumpulan->file_path, PATHINFO_EXTENSION); @endphp
            @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp']))
            <img src="{{ asset('storage/'.$pengumpulan->file_path) }}" alt="File tugas"
                 style="max-width:100%;max-height:300px;border-radius:10px;border:1px solid #E2E8F0;object-fit:contain;background:rgba(0,0,0,.3)">
            @else
            <a href="{{ asset('storage/'.$pengumpulan->file_path) }}" target="_blank"
               style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:8px;background:rgba(13,148,136,.12);border:1px solid rgba(13,148,136,.2);color:#0D9488;text-decoration:none;font-size:.85rem">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg> Download File
            </a>
            @endif
        </div>
        @endif

        @if($pengumpulan->feedback)
        <div style="padding:12px 14px;background:rgba(13,148,136,.07);border-radius:10px;border:1px solid rgba(13,148,136,.15)">
            <div style="font-size:.7rem;color:#0D9488;font-weight:600;margin-bottom:4px">Feedback Guru:</div>
            <div style="font-size:.875rem;color:#374151">{{ $pengumpulan->feedback }}</div>
        </div>
        @endif
    </div>
    @endif

    {{-- Form kumpulkan --}}
    @if(!$pengumpulan || $pengumpulan->status !== 'dinilai')
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:28px">
        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:16px">
            {{ $pengumpulan ? '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;margin-right:4px"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>Edit Pengumpulan' : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg> Kumpulkan Tugas' }}
        </div>
        <form action="{{ route('siswa.tugas.kumpulkan', $tuga) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">Catatan (opsional)</label>
                <textarea name="catatan" rows="4" placeholder="Tambahkan catatan untuk guru..."
                          style="width:100%;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:10px;padding:12px 16px;color:#1E293B;font-size:.9rem;outline:none;resize:vertical;box-sizing:border-box"
                          onfocus="this.style.borderColor='#0D9488'" onblur="this.style.borderColor='#E2E8F0'">{{ old('catatan', $pengumpulan?->catatan) }}</textarea>
            </div>

            {{-- Upload foto/file --}}
            <div style="margin-bottom:20px">
                <label style="display:block;font-size:.8rem;font-weight:600;color:#475569;margin-bottom:8px">
                    Upload Foto / File Jawaban (opsional)
                </label>
                <div id="dropZone" style="border:2px dashed rgba(13,148,136,.3);border-radius:12px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;background:rgba(13,148,136,.03)"
                     onclick="document.getElementById('fileInput').click()"
                     ondragover="event.preventDefault();this.style.borderColor='#0D9488';this.style.background='rgba(13,148,136,.08)'"
                     ondragleave="this.style.borderColor='rgba(13,148,136,.3)';this.style.background='rgba(13,148,136,.03)'"
                     ondrop="handleDrop(event)">
                    <div id="dropText">
                        <div style="font-size:2rem;margin-bottom:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg></div>
                        <div style="font-size:.875rem;color:#64748B">Klik atau drag file ke sini</div>
                        <div style="font-size:.75rem;color:#94A3B8;margin-top:4px">JPG, PNG, PDF, DOC (maks. 5MB)</div>
                    </div>
                    <div id="filePreview" style="display:none"></div>
                </div>
                <input type="file" id="fileInput" name="file" accept="image/*,.pdf,.doc,.docx"
                       style="display:none" onchange="previewFile(this)">
                @error('file') <p style="color:#EF4444;font-size:.78rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div style="display:flex;gap:10px;align-items:center">
                @if($isPast && !$pengumpulan)
                <button disabled style="background:#F8FAFB;color:#94A3B8;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:not-allowed">
                    Deadline Sudah Lewat
                </button>
                @else
                <button type="submit" style="background:linear-gradient(135deg,#059669,#047857);color:#0F766E;font-weight:700;font-size:.9rem;padding:11px 28px;border-radius:10px;border:none;cursor:pointer">
                    {{ $pengumpulan ? 'Perbarui Jawaban' : 'Kumpulkan Sekarang' }}
                </button>
                @endif
                <a href="{{ route('siswa.tugas.index') }}" style="padding:11px 20px;border-radius:10px;background:#F1F5F9;border:1px solid #E2E8F0;color:#475569;text-decoration:none;font-size:.9rem">Kembali</a>
            </div>
        </form>
    </div>
    @else
    <div style="text-align:center;padding:16px">
        <a href="{{ route('siswa.tugas.index') }}" style="font-size:.875rem;padding:10px 24px;border-radius:10px;background:#F8FAFB;border:1px solid #D1D9E0;color:#475569;text-decoration:none">← Kembali ke daftar tugas</a>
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
                <div style="font-size:.8rem;color:#475569">${file.name}</div>
                <button type="button" onclick="clearFile()" style="margin-top:8px;font-size:.75rem;padding:4px 12px;border-radius:6px;background:rgba(239,68,68,.15);color:#EF4444;border:1px solid rgba(239,68,68,.25);cursor:pointer">Hapus</button>
            `;
        };
        reader.readAsDataURL(file);
    } else {
        prev.innerHTML = `
            <div style="font-size:2rem;margin-bottom:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5z"/><polyline points="14 2 14 8 20 8"/></svg></div>
            <div style="font-size:.875rem;color:#374151">${file.name}</div>
            <div style="font-size:.75rem;color:#94A3B8;margin-top:4px">${(file.size/1024).toFixed(1)} KB</div>
            <button type="button" onclick="clearFile()" style="margin-top:8px;font-size:.75rem;padding:4px 12px;border-radius:6px;background:rgba(239,68,68,.15);color:#EF4444;border:1px solid rgba(239,68,68,.25);cursor:pointer">Hapus</button>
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
    document.getElementById('dropZone').style.borderColor = 'rgba(13,148,136,.3)';
    document.getElementById('dropZone').style.background  = 'rgba(13,148,136,.03)';
}
</script>
@endpush
