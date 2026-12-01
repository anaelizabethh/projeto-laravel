<form method="POST" action="{{ isset($event) ? route('admin.calendar.update', $event) : route('admin.calendar.store') }}">
    @csrf
    @if (isset($event))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="title">Título</label>
            <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $event?->title) }}" maxlength="160" required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="starts_at">Início</label>
            <input class="form-control @error('starts_at') is-invalid @enderror" id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}" required>
            @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="ends_at">Término <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control @error('ends_at') is-invalid @enderror" id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $event?->ends_at?->format('Y-m-d\TH:i')) }}">
            @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="location">Local <span class="text-secondary fw-normal">(opcional)</span></label>
            <input class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $event?->location) }}" maxlength="160">
            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="description">Descrição <span class="text-secondary fw-normal">(opcional)</span></label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" maxlength="10000">{{ old('description', $event?->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <input type="hidden" name="is_published" value="0">
            <div class="form-check">
                <input class="form-check-input" id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $event?->is_published ?? true))>
                <label class="form-check-label" for="is_published">Publicar para os professores</label>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit">{{ isset($event) ? 'Salvar alterações' : 'Adicionar evento' }}</button>
        <a class="btn btn-soft" href="{{ isset($event) ? route('admin.calendar.show', $event) : route('admin.calendar.index') }}">Cancelar</a>
    </div>
</form>
