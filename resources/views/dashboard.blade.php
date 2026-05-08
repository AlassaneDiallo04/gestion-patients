@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Statistiques Cards -->
    <!-- Statistiques Cards - Version avec meilleur contraste -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Carte Patients -->
    <div class="rounded-lg shadow-lg p-6 text-white" style="background: linear-gradient(135deg, #56d4eb 0%, #3288f8 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Patients</p>
                <p class="text-4xl font-bold mt-1">{{ $totalPatients }}</p>
            </div>
            <div class="bg-white/20 rounded-full p-3">
                <i class="fas fa-users text-3xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/20">
            <span class="text-blue-100 text-sm">
                <i class="fas fa-chart-line mr-1"></i>+{{ $patientsData->last() ?? 0 }} ce mois
            </span>
        </div>
    </div>

    <!-- Carte Médecins -->
    <div class="rounded-lg shadow-lg p-6 text-white" style="background: linear-gradient(135deg, #7dff8f 0%, #2ef027 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Total Médecins</p>
                <p class="text-4xl font-bold mt-1">{{ $totalMedecins }}</p>
            </div>
            <div class="bg-white/20 rounded-full p-3">
                <i class="fas fa-user-md text-3xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/20">
            <span class="text-green-100 text-sm">
                <i class="fas fa-stethoscope mr-1"></i>{{ $specialties->count() }} spécialités
            </span>
        </div>
    </div>

    <!-- Carte Rendez-vous -->
    <div class="rounded-lg shadow-lg p-6 text-white" style="background: linear-gradient(135deg, #fcff57 0%, #f07400 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm font-medium">Total Rendez-vous</p>
                <p class="text-4xl font-bold mt-1">{{ $totalRendezVous }}</p>
            </div>
            <div class="bg-white/20 rounded-full p-3">
                <i class="fas fa-calendar-check text-3xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/20">
            <span class="text-yellow-100 text-sm">
                <i class="fas fa-calendar-day mr-1"></i>{{ $todayRendezVous }} aujourd'hui
            </span>
        </div>
    </div>

    <!-- Carte Consultations -->
    <div class="rounded-lg shadow-lg p-6 text-white" style="background: linear-gradient(135deg, #ff9f9f 0%, #ff1f1f 100%);">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Total Consultations</p>
                <p class="text-4xl font-bold mt-1">{{ $totalConsultations }}</p>
            </div>
            <div class="bg-white/20 rounded-full p-3">
                <i class="fas fa-stethoscope text-3xl"></i>
            </div>
        </div>
        <div class="mt-4 pt-3 border-t border-white/20">
            <span class="text-purple-100 text-sm">
                <i class="fas fa-chart-line mr-1"></i>{{ $completedCount }} effectuées
            </span>
        </div>
    </div>
</div>
    <!-- Aujourd'hui -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-calendar-day text-blue-500 mr-2"></i>Aujourd'hui
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center">
                    <p class="text-3xl font-bold text-blue-600">{{ $todayRendezVous }}</p>
                    <p class="text-gray-600 text-sm">Rendez-vous</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold text-green-600">{{ $todayCompleted }}</p>
                    <p class="text-gray-600 text-sm">Effectués</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-chart-pie text-purple-500 mr-2"></i>Statut des rendez-vous
            </h3>
            <canvas id="statusChart" height="150"></canvas>
        </div>
    </div>

    <!-- Graphiques d'évolution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-chart-line text-green-500 mr-2"></i>Évolution des rendez-vous
            </h3>
            <canvas id="appointmentsChart" height="200"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-users text-blue-500 mr-2"></i>Évolution des patients
            </h3>
            <canvas id="patientsChart" height="200"></canvas>
        </div>
    </div>

    <!-- Répartition et Top médecins -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-chart-bar text-yellow-500 mr-2"></i>Rendez-vous par jour de la semaine
            </h3>
            <canvas id="weekDaysChart" height="200"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-tachometer-alt text-red-500 mr-2"></i>Top 5 Médecins
            </h3>
            <canvas id="topMedecinsChart" height="200"></canvas>
        </div>
    </div>

    <!-- Spécialités et Créneaux horaires -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-stethoscope text-indigo-500 mr-2"></i>Répartition par spécialité
            </h3>
            <canvas id="specialtiesChart" height="200"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-clock text-orange-500 mr-2"></i>Créneaux horaires populaires
            </h3>
            <canvas id="hoursChart" height="200"></canvas>
        </div>
    </div>

    <!-- Prochains rendez-vous -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>Prochains rendez-vous
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Médecin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date et heure</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($upcomingAppointments as $rdv)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $rdv->patient->full_name }}</td>
                        <td class="px-6 py-4">Dr. {{ $rdv->medecin->first_name }} {{ $rdv->medecin->last_name }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($rdv->appointment_date)->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">Programmé</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Aucun rendez-vous à venir</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique des statuts (Pie chart)
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Programmés', 'Effectués', 'Annulés'],
            datasets: [{
                data: [{{ $scheduledCount }}, {{ $completedCount }}, {{ $cancelledCount }}],
                backgroundColor: ['#fbbf24', '#10b981', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Graphique des rendez-vous par mois
    const appointmentsCtx = document.getElementById('appointmentsChart').getContext('2d');
    new Chart(appointmentsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Rendez-vous',
                data: {!! json_encode($appointmentsData) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Graphique des patients par mois
    const patientsCtx = document.getElementById('patientsChart').getContext('2d');
    new Chart(patientsCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Nouveaux patients',
                data: {!! json_encode($patientsData) !!},
                backgroundColor: '#3b82f6',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Graphique des jours de la semaine
    const weekDaysCtx = document.getElementById('weekDaysChart').getContext('2d');
    new Chart(weekDaysCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($weekDays) !!},
            datasets: [{
                label: 'Nombre de rendez-vous',
                data: {!! json_encode($weekDaysData) !!},
                backgroundColor: '#f59e0b',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Graphique Top médecins
    const topMedecinsCtx = document.getElementById('topMedecinsChart').getContext('2d');
    new Chart(topMedecinsCtx, {
        type: 'horizontalBar',
        data: {
            labels: {!! json_encode($topMedecins->map(function($m) { return 'Dr. ' . $m->first_name . ' ' . $m->last_name; })) !!},
            datasets: [{
                label: 'Nombre de consultations',
                data: {!! json_encode($topMedecins->pluck('consultations_count')) !!},
                backgroundColor: '#ef4444',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            plugins: {
                legend: { position: 'top' }
            }
        }
    });

    // Graphique des spécialités
    const specialtiesCtx = document.getElementById('specialtiesChart').getContext('2d');
    new Chart(specialtiesCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($specialties->pluck('specialty')) !!},
            datasets: [{
                data: {!! json_encode($specialties->pluck('count')) !!},
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Graphique des créneaux horaires
    const hoursCtx = document.getElementById('hoursChart').getContext('2d');
    new Chart(hoursCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($hours) !!},
            datasets: [{
                label: 'Rendez-vous',
                data: {!! json_encode($hoursData) !!},
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });
</script>
@endpush
