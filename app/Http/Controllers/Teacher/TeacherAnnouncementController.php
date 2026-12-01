<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassAnnouncement;
use App\Models\SchoolClass;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TeacherAnnouncementController extends Controller
{
    public function index(): View
    {
        $teacherId = auth()->id();

        return view('teacher.announcements.index', [
            'announcements' => ClassAnnouncement::whereHas('schoolClass.teachers', fn ($query) => $query->whereKey($teacherId))
                ->with(['schoolClass', 'publisher'])
                ->latest('published_at')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('teacher.announcements.create', [
            'classes' => $this->assignedClasses()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, ActivityLogger $activity): RedirectResponse
    {
        $attributes = $this->validatedAttributes($request);
        $schoolClass = $this->findAssignedClass((int) $attributes['school_class_id']);

        DB::transaction(function () use ($attributes, $schoolClass, $activity): void {
            $announcement = ClassAnnouncement::create([
                ...$attributes,
                'published_by' => auth()->id(),
                'published_at' => now(),
            ]);

            $activity->record(
                auth()->user(),
                'Professor publicou aviso',
                $schoolClass->name.' — '.$announcement->title
            );
        });

        return redirect()->route('teacher.announcements.index')
            ->with('status', 'Aviso publicado para a turma.');
    }

    public function edit(ClassAnnouncement $announcement): View
    {
        $announcement = $this->findOwnedAnnouncement($announcement);

        return view('teacher.announcements.edit', [
            'announcement' => $announcement,
            'classes' => $this->assignedClasses()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ClassAnnouncement $announcement, ActivityLogger $activity): RedirectResponse
    {
        $announcement = $this->findOwnedAnnouncement($announcement);
        $attributes = $this->validatedAttributes($request);
        $schoolClass = $this->findAssignedClass((int) $attributes['school_class_id']);

        DB::transaction(function () use ($announcement, $attributes, $schoolClass, $activity): void {
            $announcement->update([
                ...$attributes,
                'updated_by' => auth()->id(),
            ]);

            $activity->record(
                auth()->user(),
                'Professor atualizou aviso',
                $schoolClass->name.' — '.$announcement->title
            );
        });

        return redirect()->route('teacher.announcements.index')
            ->with('status', 'Aviso atualizado.');
    }

    public function destroy(ClassAnnouncement $announcement, ActivityLogger $activity): RedirectResponse
    {
        $announcement = $this->findOwnedAnnouncement($announcement);
        $title = $announcement->title;
        $schoolClass = $announcement->schoolClass->name;

        DB::transaction(function () use ($announcement, $activity, $schoolClass, $title): void {
            $activity->record(auth()->user(), 'Professor removeu aviso', $schoolClass.' — '.$title);
            $announcement->delete();
        });

        return redirect()->route('teacher.announcements.index')
            ->with('status', 'Aviso removido.');
    }

    private function validatedAttributes(Request $request): array
    {
        return $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:10000'],
        ], [
            'title.required' => 'Informe o título do aviso.',
            'body.required' => 'Escreva o conteúdo do aviso.',
        ]);
    }

    private function assignedClasses(): Builder
    {
        return SchoolClass::whereHas('teachers', fn ($query) => $query->whereKey(auth()->id()));
    }

    private function findAssignedClass(int $classId): SchoolClass
    {
        return $this->assignedClasses()->whereKey($classId)->firstOrFail();
    }

    private function findOwnedAnnouncement(ClassAnnouncement $announcement): ClassAnnouncement
    {
        return ClassAnnouncement::whereKey($announcement->id)
            ->where('published_by', auth()->id())
            ->whereHas('schoolClass.teachers', fn ($query) => $query->whereKey(auth()->id()))
            ->with('schoolClass')
            ->firstOrFail();
    }
}
