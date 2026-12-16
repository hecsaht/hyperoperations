<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Eliminar Cuenta</h2>
        <p class="mt-1 text-sm text-gray-600">Una vez eliminada, no se podrá recuperar.</p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" class="mt-6 space-y-6">
        @csrf
        @method('delete')

        <x-danger-button>{{ __('Eliminar cuenta') }}</x-danger-button>
    </form>
</section>
