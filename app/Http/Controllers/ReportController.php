<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use App\Notifications\NewReport;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', Rule::in(array_keys(Report::TYPES))],
            'reportable_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(array_keys(Report::REASONS))],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $type = $validated['reportable_type'];
        $modelClass = Report::TYPES[$type];

        $reportable = $modelClass::query()->findOrFail($validated['reportable_id']);

        $user = $request->user();

        if ($this->isOwnContent($user, $type, $reportable)) {
            return back()->with('error', 'No puedes reportar tu propio contenido.');
        }

        $alreadyReported = Report::query()
            ->where('reporter_id', $user->getKey())
            ->where('reportable_type', $reportable->getMorphClass())
            ->where('reportable_id', $reportable->getKey())
            ->exists();

        if ($alreadyReported) {
            return back()->with('error', 'Ya reportaste este contenido.');
        }

        $report = Report::create([
            'reporter_id' => $user->getKey(),
            'reportable_id' => $reportable->getKey(),
            'reportable_type' => $reportable->getMorphClass(),
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => Report::STATUS_PENDING,
        ]);

        $admins = User::query()
            ->where('is_admin', true)
            ->whereKeyNot($user->getKey())
            ->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new NewReport($report));
        }

        return back()->with('mensaje', 'Gracias por tu reporte. Nuestro equipo lo revisará.');
    }

    private function isOwnContent(User $user, string $type, Model $reportable): bool
    {
        return match ($type) {
            'user' => $reportable->is($user),
            default => (int) $reportable->user_id === (int) $user->getKey(),
        };
    }
}
