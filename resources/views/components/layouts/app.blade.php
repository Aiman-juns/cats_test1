<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          theme: $persist(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
      }"
      x-bind:class="theme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'C.A.T.S. Dashboard' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="font-display bg-background-light dark:bg-background-dark">
<div class="relative flex min-h-screen w-full">

    <aside class="flex h-screen flex-col justify-between bg-card-light dark:bg-zinc-900 p-4 shadow-sm sticky top-0 border-r border-border-light dark:border-zinc-800">
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="C.A.T.S. logo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCMPg8SnHmyio9FP_4YWkxf9mTnSFjPlQm6HO30PcURDEPMc5ZBSWvYZUFboEAYmkBwQzfFS2j44oGq4gbqGMHFSh-BrlQgUedumUBzTLaW7HldS-0pAmZ_sfsb0LxokG537TlVCDnR5kM_Z4SqXV-vCawpUwa23XdVdOxe5xY5Wsb3WT6p4OVigm54-BJQscTGTZ6G0QF286LW_JvPpa3lgvBDmxzmviulV3lWTIopSnX1pjbfgn4AnLL1UCDy3bWG5_9ZOHThPoue");'></div>
                <div class="flex flex-col">
                    <h1 class="text-text-primary-light dark:text-white text-base font-bold leading-normal">C.A.T.S</h1>
                    <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-normal leading-normal">Cybersecurity Awareness</p>
                </div>
            </div>
            <nav class="flex flex-col gap-2 mt-4">
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary" href="{{ route('dashboard') }}" wire:navigate>
                    <span class="material-symbols-outlined text-primary">dashboard</span>
                    <p class="text-sm font-semibold leading-normal">Dashboard</p>
                </a>
                <div>
                    <button class="w-full flex items-center justify-between gap-3 px-3 py-2 text-text-secondary-light hover:bg-gray-200 dark:hover:bg-zinc-700 dark:text-zinc-300 rounded-lg">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined">smart_display</span>
                            <p class="text-sm font-medium leading-normal">Training Modules</p>
                        </div>
                        <span class="material-symbols-outlined transition-transform">expand_more</span>
                    </button>
                    <div class="mt-2 pl-6 flex flex-col gap-1 border-l border-gray-200 dark:border-zinc-700 ml-5">
                        <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light ..." href="#">
                            <span class="material-symbols-outlined !text-xl">phishing</span>
                            <p class="text-sm font-medium leading-normal">Phishing</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light ..." href="#">
                            <span class="material-symbols-outlined !text-xl">password</span>
                            <p class="text-sm font-medium leading-normal">Password Hygiene</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light ..." href="#">
                            <span class="material-symbols-outlined !text-xl">report</span>
                            <p class="text-sm font-medium leading-normal">Incident Response</p>
                        </a>
                    </div>
                </div>
                <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light ..." href="#">
                    <span class="material-symbols-outlined">description</span>
                    <p class="text-sm font-medium leading-normal">Resources</p>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light ..." href="{{ route('profile.edit') }}" wire:navigate>
                    <span class="material-symbols-outlined">person</span>
                    <p class="text-sm font-medium leading-normal">Profile</p>
                </a>
            </nav>
        </div>
        <div class="flex flex-col gap-1">
            <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light ..." href="{{ route('settings.profile') }}" wire:navigate>
                <span class="material-symbols-outlined">settings</span>
                <p class="text-sm font-medium leading-normal">Settings</p>
            </a>
            <livewire:auth.logout />
        </div>
    </aside>

    <main class="flex-1 p-6 lg:p-8 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            {{ $slot }}
        </div>
    </main>

</div>
@livewireScripts
</body>
</html>