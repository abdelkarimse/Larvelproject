    <x-nav sticky >
    <x-slot:brand>
            <x-app-brand class="px-5 " />

    </x-slot:brand>


    <x-slot:actions>
        @include('components.theme-toggle')
@auth
    <div class="flex items-center gap-3">
        <x-button
            label="{{ Auth::user()->name }}"
            link="/dashboard"
            icon="o-arrow-right"
            class="btn-primary text-white bg-primary-600 transition-all duration-300 hover:bg-secondary-700"
        />

        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <x-button type="submit" class="btn btn-sm btn-primary btn-ghost">
                <x-icon name="o-arrow-left-on-rectangle" class="w-5 h-5" />
                Logout
            </x-button>
        </form>
    </div>
@else
    <x-button
        label="Login"
        link="{{ route('login.keycloak') }}"
        icon="o-arrow-right-on-rectangle"
        class="btn-secondary"
    />
@endauth

    </x-slot:actions>
</x-nav>
