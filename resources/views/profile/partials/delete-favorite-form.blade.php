<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Favorite cities') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Manage and remove cities from your favorites.') }}
        </p>
    </header>

    @if ($favorites->isEmpty())
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('You do not have any favorite cities yet.') }}
        </p>
    @else
        <div class="space-y-3">
            @foreach ($favorites as $favorite)
                <div
                    class="flex items-center justify-between rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-gray-100">
                            {{ $favorite->name }}
                        </p>

                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $favorite->latitude }}, {{ $favorite->longitude }}
                        </p>
                    </div>

                    <x-danger-button x-data=""
                        x-on:click.prevent="$dispatch(
                            'open-modal',
                            'confirm-favorite-deletion-{{ $favorite->id }}'
                        )">
                        {{ __('Remove') }}
                    </x-danger-button>
                </div>

                <x-modal name="confirm-favorite-deletion-{{ $favorite->id }}" focusable>
                    <form method="post" action="{{ route('profile.favorites.destroy', $favorite) }}" class="p-6">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Remove this favorite city?') }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ __('Are you sure you want to remove :city from your favorites?', ['city' => $favorite->name]) }}
                        </p>

                        <div class="mt-6 flex justify-end">
                            <x-secondary-button x-on:click="$dispatch('close')">
                                {{ __('Cancel') }}
                            </x-secondary-button>

                            <x-danger-button class="ms-3">
                                {{ __('Remove') }}
                            </x-danger-button>
                        </div>
                    </form>
                </x-modal>
            @endforeach
        </div>
    @endif

    @if (session('status') === 'favorite-deleted')
        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
            class="text-sm text-green-600 dark:text-green-400">
            {{ __('Favorite city removed.') }}
        </p>
    @endif
</section>
