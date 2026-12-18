@extends('layouts.app')
@section('judul', 'Laporan Hunian')
@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Properti</th>
                    <th>Total kamar</th>
                    <th>Terisi</th>
                    <th>Kosong</th>
                    <th style="width: 28%">Tingkat hunian</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($perProperti as $nama => $rooms)
                    @php
                        $terisi = $rooms->where('status', 'terisi')->count();
                        $persen = round($terisi / $rooms->count() * 100, 1);
                    @endphp
                    <tr>
                        <td class="fw-medium">{{ $nama }}</td>
                        <td class="tabular-nums">{{ $rooms->count() }}</td>
                        <td class="tabular-nums text-success fw-medium">{{ $terisi }}</td>
                        <td class="tabular-nums text-muted">{{ $rooms->count() - $terisi }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar" style="width: {{ $persen }}%"></div>
                                </div>
                                <span class="small fw-semibold tabular-nums" style="min-width: 44px;">{{ $persen }}%</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kamar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
