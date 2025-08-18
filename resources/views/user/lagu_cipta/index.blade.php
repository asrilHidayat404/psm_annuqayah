@extends('user.layout.app')

@section('title', 'Ukm-PSM | Lagu')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-warning text-white d-flex align-items-center justify-content-between">
                <h4 class="mb-0"><i class="bi bi-music-note-beamed me-2"></i> Daftar Lagu Cipta UKM Paduan Suara</h4>
                <span class="badge bg-light text-dark">{{ $lagu->count() }} Lagu</span>
            </div>

            <div class="card-body">
                @if ($lagu->isEmpty())
                    <div class="alert alert-info text-center p-4 rounded">
                        <i class="bi bi-info-circle fs-4 me-2"></i>
                        Belum ada lagu cipta yang tersedia.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-success text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Judul Lagu</th>
                                    <th>Pencipta</th>
                                    <th>Tahun</th>
                                    <th>Deskripsi</th>
                                    <th>Audio</th>
                                    <th>Partitur</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lagu as $index => $l)
                                    <tr>
                                        <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                        <td><strong>{{ $l->judul_lagu }}</strong></td>
                                        <td>{{ $l->pencipta }}</td>
                                        <td class="text-center">{{ $l->tahun_dibuat }}</td>
                                        <td>{{ $l->deskripsi }}</td>
                                        <td class="text-center">
                                            @if ($l->file_audio)
                                                <audio controls style="width: 150px;">
                                                    <source src="{{ asset('storage/' . $l->file_audio) }}"
                                                        type="audio/mpeg">
                                                    Browser Anda tidak mendukung pemutar audio.
                                                </audio>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($l->file_partitur)
                                                <a href="{{ asset('storage/' . $l->file_partitur) }}" target="_blank"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-file-earmark-music"></i> Lihat
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>

@endsection
