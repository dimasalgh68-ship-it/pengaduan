{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title','Dashboard - Admin')

@section('content')
<div class="page-heading">
    <h3>Profile Statistics</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-9">
            {{-- 4 kartu stats --}}
            <div class="row border">
                {{-- Card 1 --}}
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldShow"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Laporan</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($totalLaporan) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Card 2 --}}
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldProfile"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Diproses</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($laporanDiproses) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Card 3 --}}
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldAdd-User"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Selesai</h6>
                                    <h6 class="font-extrabold mb-0">{{ number_format($laporanSelesai) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Card 4 --}}
               
            </div>

            <div class="row mt-4" >
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Laporan Terbaru</h4>
                        </div>
                        <div class="card-body">
                            @if($recentLaporans->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Judul</th>
                                                <th>Pelapor</th>
                                                <th>Status</th>
                                                <th>Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentLaporans as $index => $laporan)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ Str::limit($laporan->judul, 50) }}</td>
                                                    <td>{{ $laporan->pelapor->name }}</td>
                                                    <td>
                                                        <span class="badge 
                                                            @if($laporan->status == 'selesai') bg-success
                                                            @elseif($laporan->status == 'proses') bg-warning
                                                            @else bg-secondary
                                                            @endif">
                                                            {{ ucfirst($laporan->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <p class="text-muted">Belum ada laporan</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            
            

           
        </div> {{-- /col-9 --}}

        
       
    </section>
</div>
@endsection

@push('scripts-base')
    {{-- Library Charts --}}
    <script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
@endpush

@push('scripts')
    {{-- Script halaman dashboard (jika ada file khusus Mazer) --}}
    <script src="{{ asset('assets/static/js/pages/dashboard.js') }}"></script>
@endpush