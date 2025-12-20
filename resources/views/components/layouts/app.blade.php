@props(['title' => 'Bibliothèque Numérique'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>

<body class="font-sans antialiased">

    {{-- The navbar with `sticky` and `full-width` --}}
    <x-nav sticky full-width>

        <x-slot:brand>
            <x-app-brand class="px-5 " />

        </x-slot:brand>

        {{-- Right side actions --}}
        <x-slot:actions>
            @include('components.theme-toggle')
            <x-button label="Notifications" icon="o-bell" link="###" class="btn-ghost btn-sm" responsive />
        </x-slot:actions>
    </x-nav>

    <x-main with-nav full-width>
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-200" collapsible class="bg-base-100">

            @auth
            @php($user = Auth::user())

            <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover class="pt-2">
                <x-slot:actions>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <x-button type="submit" class="btn btn-sm btn-primary btn-ghost">
                            <x-icon name="o-arrow-left-on-rectangle" class="w-5 h-5" />
                            Logout
                        </x-button>
                    </form>
                </x-slot:actions>
            </x-list-item>

            <x-menu-separator />
            @endauth

            <x-menu activate-by-route>
                <x-menu-item title="Books" icon="o-book-open" link="/dashboard/books" />
                <x-menu-item title="Users" icon="o-bookmark" link="/dashboard/users" />
                <x-menu-item title="Loans" icon="o-bookmark" link="/dashboard/loans" />
            </x-menu>
        </x-slot:sidebar>

        <x-slot:content>
            <div class="flex gap-4 p-6 relative">

                <div class="flex-1 transition-all duration-300">
                    {{ $slot }}
                </div>
            </div>
        </x-slot:content>
    </x-main>


    <x-toast />
</body>

</html>
