@csrf

<div>
    <label for="dept_name" class="form-label">Nama Departemen</label>
    <input
        id="dept_name"
        name="dept_name"
        type="text"
        maxlength="50"
        value="{{ old('dept_name', $department->dept_name) }}"
        class="form-input"
        placeholder="Contoh: Human Resources"
    >
    @error('dept_name')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div class="mt-6 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('departments.index') }}" class="btn-muted">Batal</a>
</div>
