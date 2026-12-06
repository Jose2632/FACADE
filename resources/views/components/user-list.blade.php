@props(['users', 'emptyMessage' => 'No se encontraron usuarios.', 'followingIds' => null])

@forelse ($users as $listedUser)
    <flux:card class="flex items-center justify-between gap-4 p-4">
        <div class="flex min-w-0 items-center gap-3">
            <flux:avatar
                circle
                size="md"
                :src="$listedUser->imagen ? asset('perfiles/' . $listedUser->imagen) : null"
                :name="$listedUser->username"
            />

            <div class="min-w-0">
                <flux:link href="{{ route('post.index', $listedUser) }}" class="block truncate font-semibold">
                    {{ $listedUser->username }}
                </flux:link>

                @if ($listedUser->name)
                    <flux:text size="sm" class="block truncate text-zinc-500">
                        {{ $listedUser->name }}
                    </flux:text>
                @endif
            </div>
        </div>

        <x-follow-button :user="$listedUser" :following-ids="$followingIds" />
    </flux:card>
@empty
    <flux:callout icon="users" class="mx-auto max-w-xl">
        <flux:callout.heading>{{ $emptyMessage }}</flux:callout.heading>
    </flux:callout>
@endforelse

@if ($users->hasPages())
    <div class="pt-2">
        <x-pagination :paginator="$users" />
    </div>
@endif
