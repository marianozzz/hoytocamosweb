<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\WallComment;
use App\Models\WallPost;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Crea un reporte de un post o comentario.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reportable_type' => ['required', 'string', 'in:post,comment'],
            'reportable_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'in:spam,acoso,contenido_inapropiado,informacion_falsa,otro'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        // Mapeo de alias a clases reales
        $typeMap = [
            'post' => WallPost::class,
            'comment' => WallComment::class,
        ];

        $modelClass = $typeMap[$validated['reportable_type']];
        $reportable = $modelClass::findOrFail($validated['reportable_id']);

        $userId = auth()->id();

        // No puedes reportar tu propio contenido
        if ($reportable->user_id === $userId) {
            return back()->with('error', 'No puedes reportar tu propio contenido.');
        }

        // No puedes reportar dos veces el mismo objeto
        if ($reportable->hasReportedBy($userId)) {
            return back()->with('error', 'Ya reportaste este contenido. El equipo lo revisará.');
        }

        Report::create([
            'user_id' => $userId,
            'reportable_id' => $reportable->id,
            'reportable_type' => $modelClass,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Reporte enviado. Gracias por ayudar a mantener la comunidad.');
    }
    
}