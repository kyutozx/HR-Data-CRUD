@csrf

<div class="grid gap-5 md:grid-cols-2">
    @if ($employee->exists)
        <div>
            <label class="form-label">Employee ID</label>
            <input type="text" value="{{ $employee->id }}" class="form-input bg-slate-50 font-mono text-xs" readonly>
        </div>
    @endif

    <div>
        <label for="nik" class="form-label">NIK</label>
        <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="13" value="{{ old('nik', $employee->nik) }}" class="form-input" placeholder="13 digit">
        @error('nik')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="full_name" class="form-label">Nama Lengkap</label>
        <input id="full_name" name="full_name" type="text" maxlength="50" value="{{ old('full_name', $employee->full_name) }}" class="form-input">
        @error('full_name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="dept_id" class="form-label">Department</label>
        <select id="dept_id" name="dept_id" class="form-select">
            <option value="">Pilih departemen</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" {{ old('dept_id', $employee->dept_id) === $department->id ? 'selected' : '' }}>
                    {{ $department->dept_name }}
                </option>
            @endforeach
        </select>
        @error('dept_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="designation" class="form-label">Jabatan</label>
        <input id="designation" name="designation" type="text" maxlength="50" value="{{ old('designation', $employee->designation) }}" class="form-input">
        @error('designation')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="gender" class="form-label">Gender</label>
        <select id="gender" name="gender" class="form-select">
            <option value="">Pilih gender</option>
            <option value="Male" {{ old('gender', $employee->gender) === 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $employee->gender) === 'Female' ? 'selected' : '' }}>Female</option>
        </select>
        @error('gender')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="birth_place" class="form-label">Tempat Lahir</label>
        <input id="birth_place" name="birth_place" type="text" maxlength="50" value="{{ old('birth_place', $employee->birth_place) }}" class="form-input">
        @error('birth_place')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="birth_date" class="form-label">Tanggal Lahir</label>
        <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', optional($employee->birth_date)->format('Y-m-d')) }}" class="form-input">
        @error('birth_date')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone_no" class="form-label">Nomor Telepon</label>
        <input id="phone_no" name="phone_no" type="text" maxlength="13" value="{{ old('phone_no', $employee->phone_no) }}" class="form-input">
        @error('phone_no')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="join_date" class="form-label">Tanggal Masuk</label>
        <input id="join_date" name="join_date" type="date" value="{{ old('join_date', optional($employee->join_date)->format('Y-m-d')) }}" class="form-input">
        @error('join_date')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="join_end" class="form-label">Tanggal Selesai</label>
        <input id="join_end" name="join_end" type="date" value="{{ old('join_end', optional($employee->join_end)->format('Y-m-d')) }}" class="form-input">
        @error('join_end')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('employees.index') }}" class="btn-muted">Batal</a>
</div>
