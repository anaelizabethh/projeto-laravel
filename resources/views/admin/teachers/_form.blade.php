<form method="POST" action="{{ $teacher ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($teacher)
        @method('PUT')
    @endif
    <div class="mb-3">
        <label class="form-label" for="name">Nome completo</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $teacher?->name) }}" maxlength="120" required autofocus>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $teacher?->email) }}" autocomplete="email" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="profile_photo">Foto do professor <span class="text-secondary fw-normal">(opcional, até 2 MB)</span></label>
        <input class="form-control @error('profile_photo') is-invalid @enderror" id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp">
        @error('profile_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($teacher?->profile_photo_path)
            <img class="teacher-avatar mt-3" src="{{ Storage::disk('public')->url($teacher->profile_photo_path) }}" alt="Foto de {{ $teacher->name }}">
        @endif
    </div>
    @unless ($teacher)
        <p class="small text-secondary mb-0">Uma senha temporária aleatória será criada e um link seguro será enviado para o professor definir sua senha.</p>
    @endunless
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit">{{ $teacher ? 'Salvar alterações' : 'Cadastrar professor' }}</button>
        <a class="btn btn-soft" href="{{ route('admin.teachers.index') }}">Cancelar</a>
    </div>
</form>
