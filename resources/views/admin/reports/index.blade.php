@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Reports & Exports')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex gap-2">
            @foreach ($types as $key => $label)
                <a href="{{ request()->fullUrlWithQuery(['type' => $key]) }}" class="btn btn-soft btn-sm {{ $type === $key ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.export', ['type' => $type, 'format' => 'csv']) }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-file-csv me-1"></i>CSV</a>
            <a href="{{ route('admin.reports.export', ['type' => $type, 'format' => 'xls']) }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-file-excel me-1"></i>XLS</a>
            <a href="{{ route('admin.reports.export', ['type' => $type, 'format' => 'pdf']) }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-file-pdf me-1"></i>PDF</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        @foreach ($summary as $label => $value)
            <div class="col-md-3">
                <div class="card p-3 text-center">
                    <div class="small text-muted">{{ $label }}</div>
                    <div class="fs-4 fw-800 text-gradient">{{ $value }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    @if ($data->isNotEmpty())
                        @foreach (array_keys($data->first()->toArray()) as $key)
                            <th>{{ ucwords(str_replace('_', ' ', $key)) }}</th>
                        @endforeach
                    @else
                        <th>Data</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    <tr>
                        @foreach ($row->toArray() as $key => $cell)
                            <td class="small">
                                @if (is_array($cell))
                                    {{ collect($cell)->take(3)->join(', ') }}
                                @else
                                    {{ $cell }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td class="text-center text-muted py-4">No data for this report.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
