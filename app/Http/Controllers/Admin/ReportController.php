<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Post;
use App\Models\Report;
use App\Services\ImageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', Report::STATUS_PENDING);
        $type = (string) $request->query('type', '');

        $reports = Report::query()
            ->with(['reporter', 'reportable'])
            ->when(array_key_exists($status, Report::STATUSES), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when(isset(Report::TYPES[$type]), function (Builder $query) use ($type): void {
                $query->where('reportable_type', Report::TYPES[$type]);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'status' => $status,
            'type' => $type,
        ]);
    }

    public function show(Report $report): View
    {
        $report->load(['reporter', 'reviewer', 'reportable']);

        return view('admin.reports.show', [
            'report' => $report,
        ]);
    }

    public function dismiss(Request $request, Report $report): RedirectResponse
    {
        $this->ensurePending($report);

        $report->update([
            'status' => Report::STATUS_DISMISSED,
            'reviewed_by_id' => $request->user()->getKey(),
            'reviewed_at' => now(),
            'resolution_note' => 'Reporte descartado.',
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('mensaje', 'El reporte fue descartado.');
    }

    public function destroyContent(Report $report, ImageService $images): RedirectResponse
    {
        $this->ensurePending($report);

        $reportable = $report->reportable;

        abort_if($reportable === null, 404);
        abort_unless($reportable instanceof Post || $reportable instanceof Comentario, 403);

        $reportableType = $report->reportable_type;
        $reportableId = $report->reportable_id;

        $commentIds = $reportable instanceof Post
            ? $reportable->comentarios()->pluck('id')
            : collect([$reportable->getKey()]);

        DB::transaction(function () use ($reportable, $reportableType, $reportableId, $commentIds): void {
            Report::query()
                ->where(function (Builder $query) use ($reportableType, $reportableId, $commentIds): void {
                    $query->where(function (Builder $query) use ($reportableType, $reportableId): void {
                        $query->where('reportable_type', $reportableType)
                            ->where('reportable_id', $reportableId);
                    })->orWhere(function (Builder $query) use ($commentIds): void {
                        $query->where('reportable_type', (new Comentario)->getMorphClass())
                            ->whereIn('reportable_id', $commentIds);
                    });
                })
                ->delete();

            $reportable->delete();
        });

        if ($reportable instanceof Post) {
            $images->deletePostImage($reportable->imagen);
        }

        return redirect()
            ->route('admin.reports.index')
            ->with('mensaje', 'El contenido fue eliminado y sus reportes quedaron resueltos.');
    }

    public function suspendAuthor(Request $request, Report $report): RedirectResponse
    {
        $this->ensurePending($report);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $author = $report->author();

        abort_if($author === null, 404);
        abort_if($author->is($request->user()), 403, 'No puedes suspenderte a ti mismo.');
        abort_if($author->isAdmin(), 403, 'No puedes suspender a otro administrador.');

        $author->suspend($validated['reason']);

        $report->update([
            'status' => Report::STATUS_ACTIONED,
            'reviewed_by_id' => $request->user()->getKey(),
            'reviewed_at' => now(),
            'resolution_note' => 'Autor suspendido: '.$validated['reason'],
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('mensaje', 'El autor fue suspendido y el reporte quedó resuelto.');
    }

    private function ensurePending(Report $report): void
    {
        abort_unless($report->isPending(), 403, 'Este reporte ya fue revisado.');
    }
}
