<!DOCTYPE html>
<html lang="en"
      x-data="{
          theme: $persist(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
      }"
      x-bind:class="theme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'C.A.T.S. Admin' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>

    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="font-display bg-background-light dark:bg-background-dark">
<div class="relative flex h-auto min-h-screen w-full">
<div class="flex h-full grow">

    <aside class="flex h-screen min-h-full w-64 flex-col justify-between border-r border-border-light bg-card-light dark:bg-zinc-900 p-4 sticky top-0 shadow-soft">
        <div class="flex flex-col gap-6">
            <div class="flex items-center gap-3 px-2">
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="C.A.T.S. platform logo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB7_U-Xi-yhT7S8giAWFPrMf5LBrKvoI_Q7jHVzztr3VsDpZYreeuiO5YvEDMqVh-5Hi5avYNkoDsCuNdvdq3IeeuTIz-J9rdxZ3WW7tth_0PoR-vkZaKVDT_kTDc0Wa3hwX9x-Ceejvmt2g0x8rSDbVjM1BIFcE6GeMa85gA2nADpyr0voDhllhZd1FezL7JkK6ECLrfvM8sS5AyO5n_s4StU7Z9pHTpQcx34SXH2WHsos7LCh0Q5SXO12gBDpmJdC-vrLq86qqEzW");'></div>
                <div class="flex flex-col">
                    <h1 class="text-text-primary-light dark:text-white text-base font-bold leading-normal">Admin</h1>
                    <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-normal leading-normal">C.A.T.S. Platform</p>
                </div>
            </div>

            <nav class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-3 py-2 rounded-DEFAULT bg-primary/10 text-primary" href="{{ route('admin.dashboard') }}" wire:navigate>
                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                    <p class="text-sm font-semibold leading-normal">Dashboard</p>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100 rounded-DEFAULT" href="#">
                    <span class="material-symbols-outlined">group</span>
                    <p class="text-sm font-medium leading-normal">User Management</p>
                </a>

                <div x-data="{ open: false }">
                    <button @click="open = !open" class="flex w-full items-center justify-between gap-3 px-3 py-2 text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100 rounded-DEFAULT">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined">model_training</span>
                            <p class="text-sm font-medium leading-normal">Training Modules</p>
                        </div>
                        <span :class="{ 'rotate-180': open }" class="material-symbols-outlined text-base transition-transform">expand_more</span>
                    </button>
                    <div class="mt-1 space-y-1 pl-6" x-collapse x-show="open">
                        <a class="flex items-center gap-3 rounded-DEFAULT px-3 py-2 text-sm font-normal text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100" href="#">
                           Phishing Email Mgt.
                        </a>
                        <a class="flex items-center gap-3 rounded-DEFAULT px-3 py-2 text-sm font-normal text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100" href="#">
                           Password Challenge Mgt.
                        </a>
                        <a class="flex items-center gap-3 rounded-DEFAULT px-3 py-2 text-sm font-normal text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100" href="#">
                           Incident Scenario Mgt.
                        </a>
                    </div>
                </div>

                <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100 rounded-DEFAULT" href="#">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <p class="text-sm font-medium leading-normal">Reports</p>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-text-secondary-light dark:text-zinc-400 hover:bg-gray-100 rounded-DEFAULT" href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <p class="text-sm font-medium leading-normal">Settings</p>
                </a>
            </nav>
        </div>
        <div class="flex flex-col gap-2 border-t border-border-light dark:border-zinc-700 pt-4">
            <livewire:auth.logout />
        </div>
    </aside>

    <main class="flex-1 p-8">
        {{ $slot }}
    </main>

</div>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@livewireScripts
</body>
</html>