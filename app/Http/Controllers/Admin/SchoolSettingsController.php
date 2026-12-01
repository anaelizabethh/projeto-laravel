<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolSettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SchoolSetting::query()->findOrFail(1),
        ]);
    }

    public function update(Request $request, AdminActivityLogger $activity): RedirectResponse
    {
        $attributes = $request->validate([
            'school_name' => ['nullable', 'string', 'max:160'],
            'academic_year' => ['required', 'integer', 'between:2000,2100'],
        ], [
            'academic_year.required' => 'Informe o ano letivo atual.',
            'academic_year.between' => 'Informe um ano letivo entre 2000 e 2100.',
        ]);

        DB::transaction(function () use ($attributes, $activity): void {
            $settings = SchoolSetting::query()->findOrFail(1);
            $settings->update([
                ...$attributes,
                'updated_by' => auth()->id(),
            ]);

            $activity->record(
                auth()->user(),
                'Configurações atualizadas',
                (string) ($settings->school_name ?: 'EduConnect')
            );
        });

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Configurações da escola atualizadas.');
    }
}
