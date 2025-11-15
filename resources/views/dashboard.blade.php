<x-layouts.app title="Dashboard">

    <div class="flex items-center justify-between gap-4 mb-8">
         <div class="flex items-center gap-4">
            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-16" data-alt="User avatar" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBcghSRvrJcWpP4PHJwIxRlsIu1FaYQyS0K6jIP1k9u-QH-urKArN9yGJYuR5Kck9wN5pe8ZipsyUXowLmmGNCJ8iaIQ0wmc4oKNnro-ZPVXsvhz1nbWKyWCxStrfNwTl9tif8omzob6pyiNZAhHt5lhBtyiY873_rcsdPYRztwQQZRxHj8BMyf5s41CTJ0rJW_8B3lbcd56w7A_6RIJPng0MJH0q4XeBkmBinJGtHRrjzzdXK5sUO4GYpnj1_DbS5AM7YDWIbX7i1i");'></div>
            <div class="flex flex-col">
                <p class="text-text-primary-light dark:text-white text-2xl font-bold">Good morning, {{ Auth::user()->name }}!</p>
                <p class="text-text-secondary-light dark:text-zinc-400 text-base font-normal">Let's continue your cybersecurity training.</p>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 @container">
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="flex flex-col md:flex-row items-start gap-4 p-5 rounded-xl bg-card-light dark:bg-zinc-800 shadow-sm border-l-4 border-accent-orange">
                <span class="material-symbols-outlined text-accent-orange !text-4xl mt-1">warning</span>
                <div class="flex w-full flex-col items-start gap-3">
                    <p class="text-accent-orange text-sm font-semibold uppercase tracking-wider">High Priority Alert</p>
                    <p class="text-text-primary-light dark:text-white text-xl font-bold">Malaysia Cyber Threat Alert: Rise in SMiShing Scams</p>
                    <div class="text-text-secondary-light dark:text-zinc-400 text-base space-y-2">
                        <p>
                            There have been over <strong class="font-bold text-text-primary-light dark:text-white">15,000+ phishing attempts</strong> reported this month. These scams target you through text messages to steal personal information.
                        </p>
                        <p>
                            <strong class="font-bold text-text-primary-light dark:text-white">Why this matters to you:</strong> Scammers are using localized tactics that can easily trick unsuspecting users into compromising their bank accounts and personal data.
                        </p>
                    </div>
                    <button class="mt-2 flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-5 bg-primary text-white text-sm font-medium leading-normal shadow-sm hover:bg-primary/90 transition-colors">
                        <span>Learn How to Protect Yourself</span>
                    </button>
                </div>
            </div>

            <h2 class="text-text-primary-light dark:text-white text-xl font-bold">Your Training Modules</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-4 p-5 rounded-xl bg-card-light dark:bg-zinc-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-primary/10 rounded-lg"><span class="material-symbols-outlined text-primary">phishing</span></div>
                        <p class="text-text-primary-light dark:text-white text-lg font-bold">Phishing</p>
                    </div>
                    <p class="text-text-secondary-light dark:text-zinc-400 text-sm">Learn to identify and avoid malicious emails and messages.</p>
                    <div class="space-y-1">
                        <div class="flex justify-between items-baseline">
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-medium">Progress</p>
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-medium">Level 2 / 5</p>
                        </div>
                        <div class="w-full bg-background-light dark:bg-zinc-700 rounded-full h-2">
                            <div class="bg-primary h-2 rounded-full" style="width: 40%"></div>
                        </div>
                    </div>

                    <a href="{{ route('training.phishing') }}" wire:navigate class="w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary/90 transition-colors">
                        <span>Continue Training</span>
                    </a>
                    </div>

                <div class="flex flex-col gap-4 p-5 rounded-xl bg-card-light dark:bg-zinc-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-primary/10 rounded-lg"><span class="material-symbols-outlined text-primary">password</span></div>
                        <p class="text-text-primary-light dark:text-white text-lg font-bold">Password Hygiene</p>
                    </div>
                    <p class="text-text-secondary-light dark:text-zinc-400 text-sm">Create and manage strong, unique passwords for your accounts.</p>
                    <div class="space-y-1">
                        <div class="flex justify-between items-baseline">
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-medium">Progress</p>
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-medium">Level 1 / 5</p>
                        </div>
                        <div class="w-full bg-background-light dark:bg-zinc-700 rounded-full h-2">
                            <div class="bg-primary h-2 rounded-full" style="width: 20%"></div>
                        </div>
                    </div>
                    <button class="w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary/90 transition-colors">
                        <span>Continue Training</span>
                    </button>
                </div>

                <div class="flex flex-col gap-4 p-5 rounded-xl bg-card-light dark:bg-zinc-800 shadow-sm opacity-60">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-secondary/10 rounded-lg"><span class="material-symbols-outlined text-text-secondary-light">report</span></div>
                        <p class="text-text-primary-light dark:text-white text-lg font-bold">Incident Response</p>
                    </div>
                    <p class="text-text-secondary-light dark:text-zinc-400 text-sm">Understand the steps to take when a security incident occurs.</p>
                    <div class="space-y-1">
                        <div class="flex justify-between items-baseline">
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-medium">Progress</p>
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-medium">Locked</p>
                        </div>
                        <div class="w-full bg-background-light dark:bg-zinc-700 rounded-full h-2">
                            <div class="bg-secondary h-2 rounded-full" style="width: 0%"></div>
                        </div>
                    </div>
                    <button class="w-full flex cursor-not-allowed items-center justify-center gap-2 overflow-hidden rounded-lg h-10 px-4 bg-gray-300 dark:bg-zinc-700 text-gray-500 dark:text-zinc-400 text-sm font-medium" disabled="">
                        <span class="material-symbols-outlined !text-base">lock</span>
                        <span>Locked</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="flex flex-col gap-4 p-5 rounded-xl bg-card-light dark:bg-zinc-800 shadow-sm sticky top-8">
                <h3 class="text-text-primary-light dark:text-white text-xl font-bold">Your Statistics</h3>
                <div class="grid grid-cols-2 gap-x-4 gap-y-6">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">timer</span>
                        <div>
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm">Total Time</p>
                            <p class="text-text-primary-light dark:text-white text-lg font-bold">4h 32m</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">school</span>
                        <div>
                            <p class="text-text-secondary-light dark:text-zinc-4to0 text-sm">Modules Done</p>
                            <p class="text-text-primary-light dark:text-white text-lg font-bold">2 / 10</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">local_fire_department</span>
                        <div>
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm">Current Streak</p>
                            <p class="text-text-primary-light dark:text-white text-lg font-bold">12 Days</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">monitoring</span>
                        <div>
                            <p class="text-text-secondary-light dark:text-zinc-400 text-sm">Overall Score</p>
                            <p class="text-text-primary-light dark:text-white text-lg font-bold">88%</p>
                        </div>
                    </div>
                </div>
                <button class="mt-2 w-full flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-background-light dark:bg-zinc-700 text-text-primary-light dark:text-white text-sm font-medium border border-border-light dark:border-zinc-600 shadow-sm hover:bg-gray-200 dark:hover:bg-zinc-600 transition-colors">
                    <span>View Full Results</span>
                </button>
            </div>
        </div>
    </div>

</x-layouts.app>