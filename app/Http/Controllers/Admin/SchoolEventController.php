<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolEvent;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolEventController extends Controller
{
    public function index(): View
    {
        return view('admin.calendar.index', [
            'events' => SchoolEvent::orderByDesc('starts_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.calendar.create');
    }

    public function store(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        DB::transaction(function () use ($attributes, $activity): void {
            $event = SchoolEvent::create([
                ...$attributes,
                'created_by' => auth()->id(),
            ]);
            $activity->record(auth()->user(), 'Evento escolar criado', $event->title);
        });

        return redirect()->route('admin.calendar.index')->with('status', 'Evento adicionado ao calendário escolar.');
    }

    public function show(SchoolEvent $event): View
    {
        return view('admin.calendar.show', compact('event'));
    }

    public function edit(SchoolEvent $event): View
    {
        return view('admin.calendar.edit', compact('event'));
    }

    public function update(Request $request, SchoolEvent $event, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);

        DB::transaction(function () use ($attributes, $event, $activity): void {
            $event->update([
                ...$attributes,
                'updated_by' => auth()->id(),
            ]);
            $activity->record(auth()->user(), 'Evento escolar atualizado', $event->title);
        });

        return redirect()->route('admin.calendar.show', $event)->with('status', 'Evento atualizado.');
    }

    public function destroy(SchoolEvent $event, AdminActivityLogger $activity): RedirectResponse
    {
        DB::transaction(function () use ($event, $activity): void {
            $activity->record(auth()->user(), 'Evento escolar removido', $event->title);
            $event->delete();
        });

        return redirect()->route('admin.calendar.index')->with('status', 'Evento removido do calendário.');
    }

    private function validatedAttributes(Request $request): array
    {
        $request->merge(['is_published' => $request->boolean('is_published')]);

        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:160'],
            'is_published' => ['required', 'boolean'],
        ], [
            'title.required' => 'Informe o título do evento.',
            'starts_at.required' => 'Informe a data e o horário do evento.',
            'ends_at.after_or_equal' => 'O encerramento deve ocorrer após o início.',
        ]);
    }
}
