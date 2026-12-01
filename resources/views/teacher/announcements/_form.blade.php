<form method="POST" action="{{ isset($announcement) ? route('teacher.announcements.update', $announcement) : route('teacher.announcements.store') }}">
    @csrf
    @if (isset($announcement))
        @method('PUT')
    @endif
    <div class="mb-3">
        <label class="form-label" for="school_class_id">Turma</label>
        <select class="form-select @error('school_class_id') is-invalid @enderror" id="school_class_id" name="school_class_id" required>
            <option value="">Selecione</option>
            @foreach ($classes as $schoolClass)
                <option value="{{ $schoolClass->id }}" @selected(old('school_class_id', $announcement?->school_class_id) == $schoolClass->id)>
                    {{ $schoolClass->name }}{{ $schoolClass->section ? ' · '.$schoolClass->section : '' }} · {{ $schoolClass->school_year }}
                </option>
            @endforeach
        </select>
        @error('school_class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="title">Título</label>
        <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $announcement?->title) }}" maxlength="160" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="body">Mensagem</label>
        <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="6" maxlength="10000" required>{{ old('body', $announcement?->body) }}</textarea>
        @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if ($classes->isEmpty())
        <div class="alert alert-info">Você precisa estar associado a uma turma para publicar avisos.</div>
    @endif
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit" @disabled($classes->isEmpty())>{{ isset($announcement) ? 'Salvar alterações' : 'Publicar aviso' }}</button>
        <a class="btn btn-soft" href="{{ route('teacher.announcements.index') }}">Cancelar</a>
    </div>
</form>
