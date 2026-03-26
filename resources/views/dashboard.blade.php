<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12" style="padding-left:1rem; padding-right:1rem;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Widgets -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.5rem; margin-bottom:2rem;">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-indigo-100 text-indigo-500 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Total Participants</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalParticipants }}</p>
                        </div>
                    </div>
                </div>

                @php 
                    $day1Count = $attendanceByDay->where('day', 1)->first()->total ?? 0;
                    $day2Count = $attendanceByDay->where('day', 2)->first()->total ?? 0;
                    $day3Count = $attendanceByDay->where('day', 3)->first()->total ?? 0;
                @endphp

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Présents Aujourd'hui</p>
                            <p class="text-3xl font-bold text-gray-900">
                                @php
                                    $startDate = \Carbon\Carbon::create(2026, 3, 25);
                                    $todayNum = $startDate->diffInDays(now()) + 1;
                                    echo $attendanceByDay->where('day', $todayNum)->first()->total ?? 0;
                                @endphp
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase">Catégories Actives</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $statsByCategory->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:1.5rem;">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold mb-6 text-gray-800 flex items-center">
                        <span class="w-2 h-6 bg-indigo-500 rounded-full mr-3"></span>
                        Répartition par Catégorie
                    </h3>
                    <div style="position:relative; height:min(256px, 50vw);">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold mb-6 text-gray-800 flex items-center">
                        <span class="w-2 h-6 bg-green-500 rounded-full mr-3"></span>
                        Présence par Jour
                    </h3>
                    <div style="position:relative; height:min(256px, 50vw);">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Chart Catégories
            const ctxCat = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($statsByCategory->pluck('category')) !!},
                    datasets: [{
                        data: {!! json_encode($statsByCategory->pluck('total')) !!},
                        backgroundColor: ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });

            // Chart Présence
            const ctxAt = document.getElementById('attendanceChart').getContext('2d');
            new Chart(ctxAt, {
                type: 'bar',
                data: {
                    labels: ['Jour 1', 'Jour 2', 'Jour 3'],
                    datasets: [{
                        label: 'Nombre de présents',
                        data: [{{ $day1Count }}, {{ $day2Count }}, {{ $day3Count }}],
                        backgroundColor: '#4F46E5',
                        borderRadius: 5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        </script>
    @endpush
</x-app-layout>
