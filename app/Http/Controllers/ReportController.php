<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\ConsularCard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    /**
     * Display the main reports dashboard
     */
    public function index()
    {
        // Statistiques principales
        $stats = $this->getMainStats();

        // Données pour les graphiques
        $chartsData = $this->getChartsData();

        // Activités récentes
        $recentActivities = $this->getRecentActivities();

        return view('reports.index', compact('stats', 'chartsData', 'recentActivities'));
    }

    /**
     * Dashboard avancé des rapports et analytics
     */
    public function dashboard(Request $request)
    {
        try {
            // Statistiques globales avancées
            $globalStats = $this->getGlobalStats();
            
            // Analytics par module
            $moduleAnalytics = $this->getModuleAnalytics();
            
            // Tendances et évolutions
            $trends = $this->getTrendsData();
            
            // Rapports les plus consultés
            $popularReports = $this->getPopularReports();
            
            // Performance des agents
            $agentPerformance = $this->getAgentPerformance();
            
            // Alertes et notifications
            $alerts = $this->getSystemAlerts();
            
            // Données pour graphiques avancés
            $chartsData = [
                'monthly_evolution' => $this->getMonthlyEvolution(),
                'service_distribution' => $this->getServiceDistribution(),
                'revenue_trends' => $this->getRevenueTrends(),
                'processing_times' => $this->getProcessingTimes()
            ];

            return view('reports.dashboard', compact(
                'globalStats', 'moduleAnalytics', 'trends', 'popularReports',
                'agentPerformance', 'alerts', 'chartsData'
            ));

        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du dashboard des rapports.');
        }
    }

    /**
     * Display citizens report
     */
    public function citizens(Request $request)
    {
        $query = Citizen::query();

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $citizens = $query->with(['consularCards'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $stats = [
            'total' => Citizen::count(),
            'this_month' => Citizen::whereMonth('created_at', Carbon::now()->month)->count(),
            'with_cards' => Citizen::has('consularCards')->count(),
            'without_cards' => Citizen::doesntHave('consularCards')->count(),
        ];

        return view('reports.citizens', compact('citizens', 'stats'));
    }

    /**
     * Display consular cards report
     */
    public function cards(Request $request)
    {
        $query = ConsularCard::query();

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $cards = $query->with(['citizen'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $stats = [
            'total' => ConsularCard::count(),
            'pending' => ConsularCard::where('status', 'pending')->count(),
            'approved' => ConsularCard::where('status', 'approved')->count(),
            'printed' => ConsularCard::where('status', 'printed')->count(),
            'delivered' => ConsularCard::where('status', 'delivered')->count(),
            'rejected' => ConsularCard::where('status', 'rejected')->count(),
        ];

        return view('reports.cards', compact('cards', 'stats'));
    }

    /**
     * Export reports in various formats
     */
    public function export($type, Request $request)
    {
        switch ($type) {
            case 'pdf':
                return $this->exportPdf($request);
            case 'excel':
                return $this->exportExcel($request);
            case 'csv':
                return $this->exportCsv($request);
            default:
                abort(404, 'Format d\'export non supporté');
        }
    }

    /**
     * Get main statistics for reports
     */
    private function getMainStats()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // Statistiques de base
        $totalCitizens = Citizen::count();
        $totalCards = ConsularCard::count();
        $activeUsers = User::where('is_active', true)->count();

        // Cartes par statut
        $pendingCards = ConsularCard::where('status', 'pending')->count();
        $approvedCards = ConsularCard::where('status', 'approved')->count();
        $printedCards = ConsularCard::where('status', 'printed')->count();
        $deliveredCards = ConsularCard::where('status', 'delivered')->count();
        $rejectedCards = ConsularCard::where('status', 'rejected')->count();

        // Cartes créées ce mois
        $thisMonthCards = ConsularCard::whereBetween('created_at', [$currentMonth, Carbon::now()])->count();
        $lastMonthCards = ConsularCard::whereBetween('created_at', [$lastMonth, $currentMonth])->count();

        // Calcul de la croissance
        $growthPercentage = $lastMonthCards > 0
            ? round((($thisMonthCards - $lastMonthCards) / $lastMonthCards) * 100, 1)
            : 0;

        // Cartes créées aujourd'hui
        $todayCards = ConsularCard::whereDate('created_at', Carbon::today())->count();

        return [
            'total_citizens' => $totalCitizens,
            'total_cards' => $totalCards,
            'active_users' => $activeUsers,
            'pending_cards' => $pendingCards,
            'approved_cards' => $approvedCards,
            'printed_cards' => $printedCards,
            'delivered_cards' => $deliveredCards,
            'rejected_cards' => $rejectedCards,
            'this_month_cards' => $thisMonthCards,
            'last_month_cards' => $lastMonthCards,
            'growth_percentage' => $growthPercentage,
            'today_cards' => $todayCards,
        ];
    }

    /**
     * Get data for charts
     */
    private function getChartsData()
    {
        // Données pour le graphique mensuel (12 derniers mois)
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $count = ConsularCard::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $monthlyData[] = [
                'month' => $date->format('M Y'),
                'count' => $count
            ];
        }

        // Données pour le graphique de statut
        $statusData = [
            'pending' => ConsularCard::where('status', 'pending')->count(),
            'approved' => ConsularCard::where('status', 'approved')->count(),
            'printed' => ConsularCard::where('status', 'printed')->count(),
            'delivered' => ConsularCard::where('status', 'delivered')->count(),
            'rejected' => ConsularCard::where('status', 'rejected')->count(),
        ];

        // Données pour le graphique hebdomadaire (7 derniers jours)
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = ConsularCard::whereDate('created_at', $date)->count();
            $weeklyData[] = [
                'date' => $date->format('d/m'),
                'count' => $count
            ];
        }

        return [
            'monthly' => $monthlyData,
            'status' => $statusData,
            'weekly' => $weeklyData,
        ];
    }

    /**
     * Get recent activities for reports
     */
    private function getRecentActivities()
    {
        $activities = [];

        // Dernières cartes créées
        $recentCards = ConsularCard::with('citizen')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentCards as $card) {
            $activities[] = [
                'type' => 'card_created',
                'description' => "Nouvelle carte consulaire pour {$card->citizen->first_name} {$card->citizen->last_name}",
                'time' => $card->created_at->diffForHumans(),
                'status' => $card->status,
            ];
        }

        // Derniers citoyens enregistrés
        $recentCitizens = Citizen::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($recentCitizens as $citizen) {
            $activities[] = [
                'type' => 'citizen_registered',
                'description' => "Nouveau citoyen enregistré: {$citizen->first_name} {$citizen->last_name}",
                'time' => $citizen->created_at->diffForHumans(),
                'status' => 'success',
            ];
        }

        // Trier par date
        usort($activities, function ($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return array_slice($activities, 0, 10);
    }

    /**
     * Export to PDF
     */
    private function exportPdf(Request $request)
    {
        $stats = $this->getMainStats();
        $chartsData = $this->getChartsData();

        // Pour l'instant, retourner une réponse simple
        // TODO: Implémenter l'export PDF avec une librairie comme DomPDF
        return response()->json([
            'message' => 'Export PDF en cours de développement',
            'stats' => $stats
        ]);
    }

    /**
     * Export to Excel
     */
    private function exportExcel(Request $request)
    {
        $stats = $this->getMainStats();

        // Pour l'instant, retourner une réponse simple
        // TODO: Implémenter l'export Excel avec une librairie comme PhpSpreadsheet
        return response()->json([
            'message' => 'Export Excel en cours de développement',
            'stats' => $stats
        ]);
    }

    /**
     * Export to CSV
     */
    private function exportCsv(Request $request)
    {
        $filename = 'rapport_senid_' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($file, [
                'Date',
                'Total Citoyens',
                'Total Cartes',
                'Cartes En Attente',
                'Cartes Approuvées',
                'Cartes Livrées',
                'Utilisateurs Actifs'
            ]);

            // Données
            $stats = $this->getMainStats();
            fputcsv($file, [
                Carbon::now()->format('d/m/Y H:i'),
                $stats['total_citizens'],
                $stats['total_cards'],
                $stats['pending_cards'],
                $stats['approved_cards'],
                $stats['delivered_cards'],
                $stats['active_users']
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
