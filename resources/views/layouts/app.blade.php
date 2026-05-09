<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HR Data')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @php
        $navigation = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'pattern' => ''],
            ['label' => 'Departments', 'route' => 'departments.index', 'pattern' => 'departments*'],
            ['label' => 'Employees', 'route' => 'employees.index', 'pattern' => 'employees*'],
            ['label' => 'Attendance', 'route' => 'attendances.index', 'pattern' => 'attendances*'],
        ];
    @endphp

    <div class="min-h-screen lg:flex">
        <aside class="border-b border-slate-200 bg-slate-900 px-5 py-4 text-slate-200 lg:min-h-screen lg:w-64 lg:border-b-0 lg:border-r">
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Internal HR</p>
                <h1 class="mt-2 text-xl font-semibold text-white">HR Data</h1>
            </div>

            <nav class="space-y-1">
                @foreach ($navigation as $item)
                    @php
                        $active = $item['pattern'] === '' ? request()->routeIs($item['route']) : request()->is($item['pattern']);
                    @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="{{ $active ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} block rounded-lg px-3 py-2 text-sm font-medium"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="flex-1">
            <header class="border-b border-slate-200 bg-white px-6 py-5">
                <h2 class="text-xl font-semibold text-slate-800">@yield('page-title')</h2>
                @hasSection('page-subtitle')
                    <p class="mt-1 text-sm text-slate-500">@yield('page-subtitle')</p>
                @endif
            </header>

            <div class="p-6">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
