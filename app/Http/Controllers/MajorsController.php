<?php

namespace App\Http\Controllers;

use App\Models\Majors;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use App\Ai\Agents\AcedemicAgent;
use Laravel\Ai\Enums\Lab;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class MajorsController extends Controller
{
    public function index(): View
    {
        if (! Gate::allows('view-major')) {
            abort(401);
        }
        $majors = Majors::query()->latest()->get();
        return view('majors.index', compact('majors'));
    }

    public function show(string $id): View
    {
        if (! Gate::allows('view-major')) {
            abort(401);
        }
        $major = Majors::query()->findOrFail($id);

        return view('majors.show', compact('major'));
    }

    public function create(): View
    {
        if (! Gate::allows('store-major')) {
            abort(401);
        }
        return view('majors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Gate::allows('store-major')) {
            abort(401);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:majors,code',
            'description' => 'required|string'
        ]);

        Majors::create($validated);
        return redirect()->route('majors.index')->with('success', 'Major added successfully!');
    }

    public function edit(string $id): View
    {
        if (! Gate::allows('edit-major')) {
            abort(401);
        }
        $major = Majors::findOrFail($id);
        return view('majors.edit', compact('major'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (! Gate::allows('edit-major')) {
            abort(401);
        }
        $major = Majors::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:majors,code,' . $id,
            'description' => 'required|string'
        ]);

        $major->update($validated);
        return redirect()->route('majors.index')->with('success', 'Major updated successfully!');
    }

    public function destroy(string $id): RedirectResponse
    {
        if (! Gate::allows('destroy-major')) {
            abort(401);
        }
        Majors::findOrFail($id)->delete();
        return redirect()->route('majors.index')->with('success', 'Major deleted successfully!');
    }

    public function majorInsights(string $id)
    {
        if (! Gate::allows('view-major')) {
            abort(401);
        }
        $major = Majors::query()->findOrFail($id);

        $stats = Student::with('major')
            ->where('major_id', $id)
            ->select('major_id', 'status', DB::raw('count(*) as total'))
            ->groupBy('major_id', 'status')
            ->get();

        $dataTeks = $stats->map(function ($item) {
            return "Jurusan {$item->major?->name} (Status {$item->status}: {$item->total} orang)";
        })->implode(', ');

        $insight = AcedemicAgent::make()->prompt(
            "Berikut adalah data statistik pada {$dataTeks}.
            Tolong berikan:
            1. Deskripsi singkat kondisi jurusan.
            2. Evaluasi akademik.
            3. Kritik dan saran untuk dosen.",
            provider: Lab::Gemini
        );

        return view('majors.insight', compact('insight', 'stats', 'major'));
    }
}