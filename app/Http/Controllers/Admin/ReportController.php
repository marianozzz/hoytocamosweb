<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Listado de reportes.
     */
    public function index(Request $request)
    {
        $query = Report::with([
                'user',
                'reportable' => function ($morphTo) {
                    $morphTo->morphWith([
                        \App\Models\WallPost::class => ['user'],
                        \App\Models\WallComment::class => ['user', 'wallPost'],
                    ]);
                },
            ])
            ->latest();

        $status = $request->get('status', 'pending');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reports = $query->paginate(20)->withQueryString();

        $pendingCount = Report::where('status', 'pending')->count();
        $reviewedCount = Report::where('status', 'reviewed')->count();
        $dismissedCount = Report::where('status', 'dismissed')->count();

        return view('admin.report.index', compact(
            'reports',
            'status',
            'pendingCount',
            'reviewedCount',
            'dismissedCount'
        ));
    }

    /**
     * Marca el reporte como revisado sin tomar acción sobre el contenido.
     */
    public function review(Report $report)
    {
        $report->update([
            'status' => 'reviewed',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Reporte marcado como revisado.');
    }

    /**
     * Desestima el reporte (falso positivo, el contenido es válido).
     */
    public function dismiss(Report $report)
    {
        $report->update([
            'status' => 'dismissed',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Reporte desestimado.');
    }

    /**
     * Elimina el contenido reportado (post o comentario).
     */
    public function deleteContent(Report $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('error', 'Este reporte ya fue procesado.');
        }

        if (!$report->reportable) {
            return back()->with('error', 'El contenido ya no existe.');
        }

        $report->reportable->delete();

        $report->update([
            'status' => 'reviewed',
            'action_taken' => 'content_deleted',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Contenido eliminado y reporte marcado como revisado.');
    }

    /**
     * Suspende al autor del contenido reportado.
     */
    public function suspendAuthor(Report $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('error', 'Este reporte ya fue procesado.');
        }

        if (!$report->reportable || !$report->reportable->user) {
            return back()->with('error', 'No se encontró el autor del contenido.');
        }

        $author = $report->reportable->user;

        if ($author->id === auth()->id()) {
            return back()->with('error', 'No puedes suspenderte a ti mismo.');
        }

        $author->suspend();

        $report->update([
            'status' => 'reviewed',
            'action_taken' => 'author_suspended',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', "Autor ({$author->name}) suspendido y reporte marcado como revisado.");
    }

    /**
     * Suspende al usuario que hizo el reporte (por falso reporte).
     */
    public function suspendReporter(Report $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('error', 'Este reporte ya fue procesado.');
        }

        if (!$report->user) {
            return back()->with('error', 'No se encontró el usuario que reportó.');
        }

        $reporter = $report->user;

        if ($reporter->id === auth()->id()) {
            return back()->with('error', 'No puedes suspenderte a ti mismo.');
        }

        $reporter->suspend();

        $report->update([
            'status' => 'dismissed',
            'action_taken' => 'reporter_suspended',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('status', "Usuario que reportó ({$reporter->name}) suspendido. Reporte desestimado.");
    }
}