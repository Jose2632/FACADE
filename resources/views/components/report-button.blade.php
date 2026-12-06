@props(['type', 'model'])

@auth
    @php
        $user = auth()->user();

        $isOwnContent = match ($type) {
            'user' => $model->is($user),
            default => (int) $model->user_id === (int) $user->getKey(),
        };

        $modalName = 'report-'.$type.'-'.$model->getKey();
    @endphp

    @if ($user->hasVerifiedEmail() && ! $isOwnContent)
        <flux:modal.trigger name="{{ $modalName }}">
            <flux:button variant="ghost" size="sm" icon="flag" square aria-label="Reportar" tooltip="Reportar" />
        </flux:modal.trigger>

        <flux:modal name="{{ $modalName }}" class="max-w-md">
            <form method="POST" action="{{ route('reports.store') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="reportable_type" value="{{ $type }}">
                <input type="hidden" name="reportable_id" value="{{ $model->getKey() }}">

                <div>
                    <flux:heading size="lg">Reportar contenido</flux:heading>
                    <flux:text class="mt-2 text-zinc-500">
                        Cuéntanos qué ocurre y nuestro equipo lo revisará.
                    </flux:text>
                </div>

                <flux:field>
                    <flux:label>Motivo</flux:label>
                    <flux:select name="reason">
                        @foreach (\App\Models\Report::REASONS as $value => $label)
                            <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:error name="reason" />
                </flux:field>

                <flux:field>
                    <flux:label>Detalle (opcional)</flux:label>
                    <flux:textarea name="details" rows="3" maxlength="1000" placeholder="Añade contexto para la revisión." />
                    <flux:error name="details" />
                </flux:field>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button type="button" variant="ghost">Cancelar</flux:button>
                    </flux:modal.close>

                    <flux:button type="submit" variant="primary">Enviar reporte</flux:button>
                </div>
            </form>
        </flux:modal>
    @endif
@endauth
