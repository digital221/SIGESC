<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\ConsularCard;
use App\Models\ActivityLog;
use App\Models\PrintJob;
use App\Models\Consulate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirection automatique supprimée (mono-consulat)
        // Statistiques principales
        $stats = $this->getMainStats();

        // Activités récentes
        $recent_activities = $this->getRecentActivities();

        // Performance du consulat
        $consulate_performance = $this->getConsulatePerformance();

        // Données pour les graphiques
        $charts_data = $this->getChartsData();

        return view('dashboard', compact(
            'stats',
            'recent_activities',
            'consulate_performance',
            'charts_data'
        ));
    }

    private function getMainStats()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // Statistiques de base
        $total_citizens = Citizen::count();
        $total_cards = ConsularCard::whereMonth('created_at', Carbon::now()->month)->count();

        // Cartes par statut
        $active_cards = ConsularCard::where('status', 'delivered')->where('is_active', true)->count();
        $pending_cards = ConsularCard::where('status', 'pending')->count();
        $approved_cards = ConsularCard::where('status', 'approved')->count();
        $printed_cards = ConsularCard::where('status', 'printed')
            ->whereDate('printed_at', Carbon::today())
            ->count();
        $delivered_cards = ConsularCard::where('status', 'delivered')->count();

        // Passeports expirés
        $expired_passports = Citizen::where('passport_expiry', '<', Carbon::now())
            ->whereNotNull('passport_expiry')
            ->count();

        // File d'impression
        $print_queue = PrintJob::where('status', 'pending')->count();

        // Calcul de la croissance mensuelle
        $current_month_cards = ConsularCard::whereBetween('created_at', [$currentMonth, Carbon::now()])->count();
        $last_month_cards = ConsularCard::whereBetween('created_at', [$lastMonth, $currentMonth])->count();

        $growth_percentage = $last_month_cards > 0
            ? round((($current_month_cards - $last_month_cards) / $last_month_cards) * 100, 1)
            : 0;

        // Croissance hebdomadaire
        $current_week = Carbon::now()->startOfWeek();
        $last_week = Carbon::now()->subWeek()->startOfWeek();

        $current_week_cards = ConsularCard::whereBetween('created_at', [$current_week, Carbon::now()])->count();
        $last_week_cards = ConsularCard::whereBetween('created_at', [$last_week, $current_week])->count();

        $weekly_growth = $last_week_cards > 0
            ? round((($current_week_cards - $last_week_cards) / $last_week_cards) * 100, 1)
            : 0;

        return [
            'total_citizens' => $total_citizens,
            'total_cards' => $total_cards,
            'active_cards' => $active_cards,
            'pending_cards' => $pending_cards,
            'approved_cards' => $approved_cards,
            'printed_cards' => $printed_cards,
            'delivered_cards' => $delivered_cards,
            'expired_passports' => $expired_passports,
            'print_queue' => $print_queue,
            'growth_percentage' => $growth_percentage,
            'weekly_growth' => $weekly_growth,
        ];
    }

    private function getRecentActivities()
    {
        $activities = ActivityLog::with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($activity) {
                return [
                    'type' => $activity->action,
                    'description' => $activity->description,
                    'user' => $activity->user->name ?? 'Système',
                    'time' => $activity->created_at->diffForHumans(),
                ];
            });

        return $activities->toArray();
    }

    private function getConsulatePerformance()
    {
        $citizens_count = Citizen::count();
        $cards_count = ConsularCard::count();
        $monthly_cards = ConsularCard::whereMonth('created_at', Carbon::now()->month)->count();
        $last_month_cards = ConsularCard::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();

        $trend = $monthly_cards >= $last_month_cards ? 'up' : 'down';
        $percentage = $last_month_cards > 0
            ? round((($monthly_cards - $last_month_cards) / $last_month_cards) * 100, 1)
            : 0;

        return [
            'name' => \App\Services\ConsulateConfigService::getName(),
            'cards_count' => $cards_count,
            'citizens_count' => $citizens_count,
            'monthly_cards' => $monthly_cards,
            'trend' => $trend,
            'percentage' => abs($percentage),
        ];
    }

    private function getChartsData()
    {
        // Données pour le graphique des cartes émises par semaine
        $weekly_cards = [];
        $start_date = Carbon::now()->startOfWeek();

        for ($i = 0; $i < 7; $i++) {
            $date = $start_date->copy()->addDays($i);
            $count = ConsularCard::whereDate('created_at', $date)->count();
            $weekly_cards[] = $count;
        }

        return [
            'weekly_cards' => $weekly_cards,
        ];
    }

    public function getStats()
    {
        return response()->json($this->getMainStats());
    }

    public function getActivities()
    {
        return response()->json($this->getRecentActivities());
    }
}
