@extends('user.layout.app')

@section('title', 'Ukm-PSM | Jadwal')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-warning text-white d-flex align-items-center justify-content-between">
                <h4 class="mb-0"><i class="bi bi-calendar-event me-2"></i> Jadwal Kegiatan UKM Paduan Suara</h4>
                <span class="badge bg-light text-dark">{{ $kegiatan->count() }} Kegiatan</span>
            </div>

            <div class="card-body">
                @if ($kegiatan->isEmpty())
                    <div class="alert alert-info text-center p-4 rounded">
                        <i class="bi bi-info-circle fs-4 me-2"></i>
                        Belum ada kegiatan yang dijadwalkan.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama Kegiatan</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Lokasi</th>
                                    <th scope="col">Jenis</th>
                                    <th scope="col">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kegiatan as $index => $k)
                                    <tr>
                                        <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $k->nama_kegiatan }}</strong>
                                        </td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($k->tanggal_mulai)->format('d M Y') }}
                                            @if ($k->tanggal_selesai)
                                                <br>
                                                <span class="badge bg-secondary">s.d
                                                    {{ \Carbon\Carbon::parse($k->tanggal_selesai)->format('d M Y') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $k->lokasi }}</td>
                                        <td>
                                            <span
                                                class="badge 
                                            @if ($k->jenis_kegiatan == 'Latihan') bg-success
                                            @elseif($k->jenis_kegiatan == 'Penampilan') bg-warning text-dark
                                            @elseif($k->jenis_kegiatan == 'Rapat') bg-info text-dark
                                            @else bg-secondary @endif">
                                                {{ $k->jenis_kegiatan }}
                                            </span>
                                        </td>
                                        <td>{{ $k->deskripsi }}</td>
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
    <br>
    <br>
    <br>
@endsection
