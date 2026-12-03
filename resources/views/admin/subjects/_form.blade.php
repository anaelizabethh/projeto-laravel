<form method="POST" action="{{ isset($subject) ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
    @csrf
    @if (isset($subject))
        @method('PUT')
    @endif
    <div class="mb-3">
        <label class="form-label" for="code">Código</label>
        <input class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $subject->code ?? '') }}" maxlength="20" required autofocus>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="name">Nome da disciplina</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $subject->name ?? '') }}" maxlength="120" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Descrição <span class="text-secondary fw-normal">(opcional)</span></label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="2000">{{ old('description', $subject->description ?? '') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label" for="category">Tipo da matéria</label>
        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
            <option value="formacao_geral_basica" @selected(old('category', $subject->category ?? 'formacao_geral_basica') === 'formacao_geral_basica')>Formação Geral Básica</option>
            <option value="itinerarios_formativos" @selected(old('category', $subject->category ?? '') === 'itinerarios_formativos')>Unidades Curriculares — Itinerários Formativos</option>
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <button class="btn btn-primary" type="submit">{{ isset($subject) ? 'Salvar alterações' : 'Cadastrar disciplina' }}</button>
        <a class="btn btn-soft" href="{{ route('admin.subjects.index') }}">Cancelar</a>
    </div>
</form>
