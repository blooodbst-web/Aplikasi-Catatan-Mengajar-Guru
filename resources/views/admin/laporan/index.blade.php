{{-- resources/views/admin/laporan/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan Kegiatan Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-file-earmark-text"></i> Laporan Kegiatan Mengajar</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.laporan.generate') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="guru_id" class="form-label">Pilih Guru <span class="text-danger">*</span></label>
                        <select class="form-select" id="guru_id" name="guru_id" required>
                            <option value="">Pilih Guru</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="bulan" class="form-label">Bulan <span class="text-danger">*</span></label>
                        <select class="form-select" id="bulan" name="bulan" required>
                            <option value="">Pilih Bulan</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                        <select class="form-select" id="tahun" name="tahun" required>
                            <option value="">Pilih Tahun</option>
                            @for($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Preview Laporan
                    </button>
                    <button type="submit" formaction="{{ route('admin.laporan.download-pdf') }}" class="btn btn-danger">
                        <i class="bi bi-file-pdf"></i> Download PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Informasi</h5>
        </div>
        <div class="card-body">
            <p class="mb-0">
                <i class="bi bi-info-circle"></i> 
                Pilih guru, bulan, dan tahun untuk melihat atau mengunduh laporan kegiatan mengajar bulanan.
            </p>
        </div>
    </div>
</div>
@endsection