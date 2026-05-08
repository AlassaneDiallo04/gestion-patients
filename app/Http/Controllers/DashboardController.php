<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Medecin;
use App\Models\RendezVous;
use App\Models\Consultation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Vérifier si l'utilisateur est admin
        if (Auth::user()->role !== 'admin') {
            return redirect('/patient/dashboard');
        }

        // Statistiques de base
        $totalPatients = Patient::count();
        $totalMedecins = Medecin::count();
        $totalRendezVous = RendezVous::count();
        $totalConsultations = Consultation::count();

        // Rendez-vous aujourd'hui
        $todayRendezVous = RendezVous::whereDate('appointment_date', Carbon::today())->count();
        $todayCompleted = RendezVous::whereDate('appointment_date', Carbon::today())
            ->where('status', 'completed')
            ->count();

        // Rendez-vous par statut
        $scheduledCount = RendezVous::where('status', 'scheduled')->count();
        $completedCount = RendezVous::where('status', 'completed')->count();
        $cancelledCount = RendezVous::where('status', 'cancelled')->count();

        // Évolution des rendez-vous par mois (12 derniers mois)
        $appointmentsByMonth = RendezVous::select(
                DB::raw('DATE_FORMAT(appointment_date, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('appointment_date', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Évolution des patients par mois
        $patientsByMonth = Patient::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top 5 médecins les plus consultés
        $topMedecins = Medecin::withCount('consultations')
            ->orderBy('consultations_count', 'desc')
            ->limit(5)
            ->get();

        // Répartition par spécialité
        $specialties = Medecin::select('specialty', DB::raw('COUNT(*) as count'))
            ->groupBy('specialty')
            ->get();

        // Rendez-vous par jour de la semaine
        $appointmentsByWeekDay = RendezVous::select(
                DB::raw('DAYOFWEEK(appointment_date) as day_num'),
                DB::raw('DAYNAME(appointment_date) as day'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('day_num', 'day')
            ->orderBy('day_num')
            ->get();

        // Consultations récentes
        $recentConsultations = Consultation::with(['patient', 'medecin'])
            ->orderBy('consultation_date', 'desc')
            ->limit(10)
            ->get();

        // Prochains rendez-vous (7 jours)
        $upcomingAppointments = RendezVous::with(['patient', 'medecin'])
            ->where('appointment_date', '>=', Carbon::now())
            ->where('status', 'scheduled')
            ->orderBy('appointment_date', 'asc')
            ->limit(10)
            ->get();

        // Taux d'occupation par heure
        $appointmentsByHour = RendezVous::select(
                DB::raw('HOUR(appointment_date) as hour'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Préparer les données pour les graphiques
        $months = $appointmentsByMonth->pluck('month')->map(function($month) {
            $date = Carbon::createFromFormat('Y-m', $month);
            return $date->format('M Y');
        });

        $appointmentsData = $appointmentsByMonth->pluck('count');
        $patientsData = $patientsByMonth->pluck('count');

        $weekDays = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        $weekDaysData = array_fill(0, 7, 0);
        foreach ($appointmentsByWeekDay as $item) {
            $index = $item->day_num - 1;
            if ($index >= 0 && $index < 7) {
                $weekDaysData[$index] = $item->count;
            }
        }

        $hours = range(8, 18);
        $hoursData = array_fill(0, count($hours), 0);
        foreach ($appointmentsByHour as $item) {
            $index = $item->hour - 8;
            if ($index >= 0 && $index < count($hours)) {
                $hoursData[$index] = $item->count;
            }
        }

        return view('dashboard', compact(
            'totalPatients',
            'totalMedecins',
            'totalRendezVous',
            'totalConsultations',
            'todayRendezVous',
            'todayCompleted',
            'scheduledCount',
            'completedCount',
            'cancelledCount',
            'months',
            'appointmentsData',
            'patientsData',
            'topMedecins',
            'specialties',
            'weekDays',
            'weekDaysData',
            'hours',
            'hoursData',
            'recentConsultations',
            'upcomingAppointments'
        ));
    }
}
