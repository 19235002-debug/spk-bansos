<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-2">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            Dokumentasi & Panduan Sistem SPK Bansos RT
        </h2>
    </x-slot>

    <div class="py-2 bg-slate-50 min-h-screen" x-data="{ activeTab: 'saw' }">
        <div class="max-w-7xl mx-auto space-y-6">

            <!-- Navigation Tabs -->
            <div class="bg-white rounded-2xl border border-slate-200 p-2 shadow-xs flex flex-wrap gap-2">
                <button @click="activeTab = 'saw'"
                    :class="activeTab === 'saw' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 font-semibold' : 'text-slate-600 hover:bg-slate-100 font-medium'"
                    class="px-4 py-2.5 rounded-xl text-xs md:text-sm transition duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Metodologi Algoritma SAW
                </button>

                <button @click="activeTab = 'workflow'"
                    :class="activeTab === 'workflow' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 font-semibold' : 'text-slate-600 hover:bg-slate-100 font-medium'"
                    class="px-4 py-2.5 rounded-xl text-xs md:text-sm transition duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    Alur Kerja Aplikasi (Workflow)
                </button>

                <button @click="activeTab = 'architecture'"
                    :class="activeTab === 'architecture' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 font-semibold' : 'text-slate-600 hover:bg-slate-100 font-medium'"
                    class="px-4 py-2.5 rounded-xl text-xs md:text-sm transition duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>
                    Arsitektur Proyek SI
                </button>

                <button @click="activeTab = 'roles'"
                    :class="activeTab === 'roles' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 font-semibold' : 'text-slate-600 hover:bg-slate-100 font-medium'"
                    class="px-4 py-2.5 rounded-xl text-xs md:text-sm transition duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Hak Akses (Role Matrix)
                </button>

                <button @click="activeTab = 'faq'"
                    :class="activeTab === 'faq' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200 font-semibold' : 'text-slate-600 hover:bg-slate-100 font-medium'"
                    class="px-4 py-2.5 rounded-xl text-xs md:text-sm transition duration-150 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    FAQ & Tanya Jawab
                </button>
            </div>

            @include('dokumentasi.tabs.saw')

            @include('dokumentasi.tabs.workflow')

            @include('dokumentasi.tabs.architecture')

            @include('dokumentasi.tabs.roles')

            @include('dokumentasi.tabs.faq')

        </div>
    </div>
</x-app-layout>