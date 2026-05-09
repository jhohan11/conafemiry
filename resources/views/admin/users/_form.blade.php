@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="name">Nombre</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold" for="email">Correo</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold" for="password">Contrasena</label>
        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" {{ $user->exists ? '' : 'required' }}>
        @if ($user->exists)
            <div class="form-text">Dejala vacia para conservar la actual.</div>
        @endif
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold" for="role">Rol</label>
        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
            @foreach ($roles as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label fw-semibold" for="is_active">Estado</label>
        <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
            <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Activo</option>
            <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Inactivo</option>
        </select>
        @error('is_active') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a class="btn btn-light border" href="{{ route('admin.users.index') }}">Cancelar</a>
    <button class="btn btn-conafe" type="submit">
        <i class="bi bi-check-lg"></i> Guardar
    </button>
</div>
