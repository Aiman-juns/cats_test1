<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] // Use our main user layout
#[Title('Phishing Simulation')]
class extends Component
{
    public int $emailNumber = 3;
    public int $totalEmails = 10;
    public string $timeElapsed = '01:45';
    public bool $correctAnswer = true;
    
    // This function will run when the user clicks a button
    public function makeDecision(bool $isPhishing)
    {
        // We will add logic here later to:
        // 1. Check if the answer is correct.
        // 2. Add points.
        // 3. Redirect to the "Feedback" page.
        
        if ($isPhishing) {
            // User clicked "This is Phishing"
            // For now, we'll just log it.
            logger('User clicked This is Phishing');
        } else {
            // User clicked "This is Legitimate"
            logger('User clicked This is Legitimate');
        }
        
        // In a future step, we'll redirect to the feedback page:
        // return $this->redirect(route('training.phishing.feedback'));
    }
}; ?>

<div class="flex-1 overflow-y-auto">
    <div class="flex flex-1 justify-center py-5 sm:py-10 px-4">
        <div class="layout-content-container flex flex-col w-full max-w-[960px] flex-1 gap-4">
            
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-4 py-3">
                <div class="flex flex-col gap-3 w-full sm:w-auto">
                    <div class="flex gap-6 justify-between">
                        <p class="text-text-primary-light dark:text-white text-base font-medium leading-normal">Email {{ $emailNumber }} of {{ $totalEmails }}</p>
                    </div>
                    <div class="rounded-full bg-gray-200">
                        <div class="h-2 rounded-full bg-primary" style="width: {{ ($emailNumber / $totalEmails) * 100 }}%;"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <p class="text-sm font-medium text-text-secondary-light dark:text-zinc-400">Time Elapsed:</p>
                    <div class="flex items-center justify-center rounded-md px-3 py-1 bg-gray-100 dark:bg-zinc-800">
                        <p class="text-text-primary-light dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">{{ $timeElapsed }}</p>
                    </div>
                </div>
                <button class="flex w-full sm:w-auto cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 bg-gray-200 dark:bg-zinc-700 hover:bg-gray-300 dark:hover:bg-zinc-600 text-text-secondary-light dark:text-zinc-300 gap-2 text-sm font-bold leading-normal tracking-[0.015em] min-w-0 px-4">
                    <span class="material-symbols-outlined !text-lg">close</span>
                    <span class="truncate">Quit</span>
                </button>
            </div>

            <div class="flex flex-col items-stretch justify-start rounded-xl bg-card-light dark:bg-zinc-800 shadow-lg border border-border-light dark:border-zinc-700">
                <div class="flex items-center gap-4 p-4 sm:p-6 border-b border-border-light dark:border-zinc-700">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center h-12 w-12 rounded-full bg-accent-red/10 text-accent-red">
                            <span class="text-xl font-bold">M</span>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <p class="text-text-primary-light dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">PENTING: Kemaskini Maklumat Akaun Bank Anda Segera</p>
                        <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-normal leading-normal mt-1">From: Maybank Customer Service &lt;support@maybank-online.com.my&gt;</p>
                    </div>
                    <div class="flex-shrink-0 text-right">
                        <p class="text-text-secondary-light dark:text-zinc-400 text-sm font-normal leading-normal whitespace-nowrap">October 26, 8:40 AM</p>
                        <div class="flex items-center justify-end gap-2 mt-2 text-gray-400">
                            <span class="material-symbols-outlined cursor-pointer hover:text-gray-600">reply</span>
                            <span class="material-symbols-outlined cursor-pointer hover:text-gray-600">forward</span>
                            <span class="material-symbols-outlined cursor-pointer hover:text-gray-600">delete</span>
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-6 text-text-primary-light dark:text-white text-base leading-relaxed space-y-4">
                    <p>Pelanggan yang dihormati,</p>
                    <p>Kami telah mengesan aktiviti yang mencurigakan pada akaun anda. Untuk keselamatan anda, kami telah menyekat akaun anda buat sementara waktu. Sila sahkan maklumat anda dengan segera untuk mengelakkan penutupan akaun secara kekal.</p>
                    <p>
                        Sila klik di sini untuk mengesahkan akaun anda:
                        <a class="text-primary font-medium hover:underline" href="#" title="https://verify-maybank-details.xyz/login">
                            https://www.maybank2u.com.my/personal/login/
                        </a>
                    </p>
                    <p>Kegagalan untuk mengesahkan dalam tempoh 24 jam akan menyebabkan penggantungan akaun anda.</p>
                    <p>Terima kasih,<br/>Pasukan Keselamatan Maybank</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row flex-1 gap-4 px-4 py-3 justify-center mt-4">
                <button wire:click="makeDecision(true)" class="flex flex-1 min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-14 px-5 bg-accent-red hover:bg-red-600 text-white text-base font-bold leading-normal tracking-[0.015em] transition-colors">
                    <span class="truncate">This is Phishing</span>
                </button>
                <button wire:click="makeDecision(false)" class="flex flex-1 min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-14 px-5 bg-accent-green hover:bg-green-600 text-white text-base font-bold leading-normal tracking-[0.015em] transition-colors">
                    <span class="truncate">This is Legitimate</span>
                </button>
            </div>

        </div>
    </div>
</div>