@if(isset($pendingAchievementsCount) && $pendingAchievementsCount > 0)
    <div
        class="bg-blue-50 border-b border-blue-200 px-6 py-3 flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-down relative z-50">
        <div class="flex items-center text-blue-800">
            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                </path>
            </svg>
            <p class="text-sm font-medium">Friendly Reminder: You can showcase your work by adding achievements to your products.</p>
        </div>
        <a href="{{ route('staff_view.achievement') }}"
            class="whitespace-nowrap px-4 py-1.5 bg-blue-600 text-white rounded-full font-bold text-xs shadow-sm hover:bg-blue-700 transition-all transform hover:scale-105">
            Add Achievement Now &rarr;
        </a>
    </div>
@endif