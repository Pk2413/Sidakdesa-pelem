@extends('admin.layouts.app')

@section('title', 'Setting Absen')

@push('styles')
    <style>
        .soft-card {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(16, 24, 40, .06);
        }

        .btn-simpan {
            background: #0f766e;
            color: #fff;
        }

        .btn-simpan:hover {
            background: #0f766e;
            color: #fff;
            opacity: .92;
        }

        .workday-item {
            min-width: 120px;
        }
    </style>
@endpush

@php
    $effectiveWorkdays = old('effective_workdays', $setting->effective_workdays ?? [1, 2, 3, 4, 5]);
    $effectiveWorkdays = collect($effectiveWorkdays)->map(fn($d) => (int) $d)->all();

    $dayLabels = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    $toTimeValue = static function ($value, $fallback = '') {
        if (empty($value)) {
            return $fallback;
        }

        return \Illuminate\Support\Str::of((string) $value)->substr(0, 5)->value();
    };
@endphp

@section('content')
    <div class="card soft-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0">Setting Absensi</h4>
                    <small style="color:#0f766e">Pengaturan waktu dan aturan absensi harian</small>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.attendance.setting.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label">Mulai Check-in</label>
                        <input type="time" name="checkin_start" class="form-control @error('checkin_start') is-invalid @enderror"
                            value="{{ old('checkin_start', $toTimeValue($setting->checkin_start, '07:00')) }}">
                        @error('checkin_start')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label">Batas Check-in</label>
                        <input type="time" name="checkin_end" class="form-control @error('checkin_end') is-invalid @enderror"
                            value="{{ old('checkin_end', $toTimeValue($setting->checkin_end, '09:00')) }}">
                        @error('checkin_end')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label">Mulai Check-out</label>
                        <input type="time" name="checkout_start"
                            class="form-control @error('checkout_start') is-invalid @enderror"
                            value="{{ old('checkout_start', $toTimeValue($setting->checkout_start, '15:00')) }}">
                        @error('checkout_start')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label">Toleransi Telat (menit)</label>
                        <input type="number" min="0" max="1440" name="late_grace_minutes"
                            class="form-control @error('late_grace_minutes') is-invalid @enderror"
                            value="{{ old('late_grace_minutes', $setting->late_grace_minutes ?? 0) }}">
                        @error('late_grace_minutes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-8">
                        <label class="form-label">Timezone</label>
                        <input type="text" name="timezone" class="form-control @error('timezone') is-invalid @enderror"
                            value="{{ old('timezone', $setting->timezone ?? 'Asia/Jakarta') }}"
                            placeholder="Contoh: Asia/Jakarta">
                        @error('timezone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label d-block mb-2">Hari Kerja Efektif</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($dayLabels as $dayNumber => $dayLabel)
                                <div class="form-check workday-item">
                                    <input class="form-check-input" type="checkbox" name="effective_workdays[]"
                                        value="{{ $dayNumber }}" id="day-{{ $dayNumber }}"
                                        {{ in_array($dayNumber, $effectiveWorkdays, true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="day-{{ $dayNumber }}">
                                        {{ $dayLabel }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="allow_checkin_after_end"
                                id="allow_checkin_after_end" value="1"
                                {{ old('allow_checkin_after_end', $setting->allow_checkin_after_end) ? 'checked' : '' }}>
                            <label class="form-check-label" for="allow_checkin_after_end">
                                Izinkan check-in setelah batas check-in
                            </label>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="require_checkout" id="require_checkout"
                                value="1" {{ old('require_checkout', $setting->require_checkout) ? 'checked' : '' }}>
                            <label class="form-check-label" for="require_checkout">
                                Wajib check-out
                            </label>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-simpan px-5">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
