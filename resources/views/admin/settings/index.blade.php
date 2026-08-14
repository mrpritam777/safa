@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="row g-3">
    <div class="col-lg-3">
        <div class="card p-3 d-grid gap-1">
            @foreach ($groups as $key => $group)
                <a href="{{ route('admin.settings.index', ['tab' => $key]) }}"
                   class="btn {{ $active === $key ? 'btn-primary' : 'btn-soft' }} text-start d-flex align-items-center gap-2">
                    <i class="{{ $group['icon'] }}"></i> {{ $group['title'] }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card p-4 p-md-5">
            @php $group = $groups[$active]; @endphp
            <h6 class="fw-800 mb-4"><i class="{{ $group['icon'] }} text-gradient me-1"></i> {{ $group['title'] }}</h6>

            <form method="POST" action="{{ route('admin.settings.save', $active) }}" class="d-grid gap-3">
                @csrf
                @foreach ($group['fields'] as $key => $field)
                    <div>
                        <label class="form-label">{{ $field['label'] }}</label>
                        @if ($field['type'] === 'textarea')
                            <textarea class="form-control" name="{{ $key }}" rows="3">{{ setting($key, $field['default']) }}</textarea>
                        @elseif ($field['type'] === 'number')
                            <input type="number" class="form-control" name="{{ $key }}" step="any" value="{{ setting($key, $field['default']) }}">
                        @elseif ($field['type'] === 'url')
                            <input type="url" class="form-control" name="{{ $key }}" value="{{ setting($key, $field['default']) }}">
                        @elseif ($field['type'] === 'email')
                            <input type="email" class="form-control" name="{{ $key }}" value="{{ setting($key, $field['default']) }}">
                        @elseif ($field['type'] === 'checkbox')
                            <div class="form-check form-switch">
                                <input type="hidden" name="{{ $key }}" value="0">
                                <input class="form-check-input" type="checkbox" name="{{ $key }}" id="chk-{{ $key }}" value="1" {{ (isset($field['default']) && (bool) setting($key, $field['default'])) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="chk-{{ $key }}">{{ $field['label'] }}</label>
                            </div>
                        @elseif ($field['type'] === 'select')
                            <select class="form-select" name="{{ $key }}">
                                @foreach ($field['options'] as $val => $text)
                                    <option value="{{ $val }}" {{ setting($key, $field['default']) == $val ? 'selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="text" class="form-control" name="{{ $key }}" value="{{ setting($key, $field['default']) }}">
                        @endif
                    </div>
                @endforeach

                <button class="btn btn-primary px-5 mt-2"><i class="fa-solid fa-floppy-disk me-1"></i> Save Settings</button>
            </form>
        </div>
    </div>
</div>
@endsection
