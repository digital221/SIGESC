<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\ConsularCard;
use App\Models\ActivityLog;
use App\Models\PrintJob;
use App\Models\Consulate;
use App\Models\VisaApplication;
use App\Models\CivilStatusRecord;
use App\Models\Legalization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // === DASHBOARD GLOBAL SIGESC ===
        
        // Appliquer les filtres si présents
        $filters = $this->getFiltersFromRequest($request);
        
        // Statistiques principales (tous modules)
        $stats = $this->getMainStats($filters);

        // Activités récentes
        $recent_activities = $this->getRecentActivities();

        // Performance du consulat
        $consulate_performance = $this->getConsulatePerformance();

        // Données pour les graphiques globaux
        $charts_data = $this->getGlobalChartsData($filters);
        
        // Si c'est une requête AJAX, retourner les données JSON
        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'stats' => $stats,
                'chartData' => $charts_data,
                'recent_activities' => $recent_activities
            ]);
        }
        
        // Si c'est un export PDF
        if ($request->has('export') && $request->export === 'pdf') {
            return $this->exportToPDF($stats, $charts_data);
        }

        return view('dashboard', compact(
            'stats',
            'recent_activities',
            'consulate_performance',
            'charts_data'
        ));
    }

    private function getMainStats($filters = [])
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // === STATISTIQUES GLOBALES SIGESC ===
        
        // Citoyens
        $total_citizens = Citizen::count();
        $expired_passports = Citizen::where('passport_expiry', '<', Carbon::now())
            ->whereNotNull('passport_expiry')
            ->count();

        // === MODULE CARTES CONSULAIRES ===
        $cards_stats = $this->getCardsStats($currentMonth, $lastMonth, $filters);

        // === MODULE VISAS ===
        $visas_stats = $this->getVisasStats($currentMonth, $lastMonth, $filters);

        // === MODULE ÉTAT CIVIL ===
        $civil_status_stats = $this->getCivilStatusStats($currentMonth, $lastMonth, $filters);

        // === MODULE LÉGALISATION ===
        $legalization_stats = $this->getLegalizationStats($currentMonth, $lastMonth, $filters);

        // === STATISTIQUES TRANSVERSALES ===
        $total_requests = $cards_stats['total'] + $visas_stats['total'] + 
                         $civil_status_stats['total'] + $legalization_stats['total'];
        
        $pending_requests = $cards_stats['pending'] + $visas_stats['pending'] + 
                           $civil_status_stats['pending'] + $legalization_stats['pending'];
        
        $approved_requests = $cards_stats['approved'] + $visas_stats['approved'] + 
                            $civil_status_stats['approved'] + $legalization_stats['approved'];

        // Croissance globale mensuelle
        $current_month_total = $cards_stats['current_month'] + $visas_stats['current_month'] + 
                              $civil_status_stats['current_month'] + $legalization_stats['current_month'];
        
        $last_month_total = $cards_stats['last_month'] + $visas_stats['last_month'] + 
                           $civil_status_stats['last_month'] + $legalization_stats['last_month'];

        $growth_percentage = $last_month_total > 0
            ? round((($current_month_total - $last_month_total) / $last_month_total) * 100, 1)
            : 0;

        // File d'impression
        $print_queue = PrintJob::where('status', 'pending')->count();

        return [
            // Statistiques globales
            'total_citizens' => $total_citizens,
            'total_requests' => $total_requests,
            'pending_requests' => $pending_requests,
            'approved_requests' => $approved_requests,
            'expired_passports' => $expired_passports,
            'print_queue' => $print_queue,
            'growth_percentage' => $growth_percentage,
            
            // Statistiques par module
            'cards' => $cards_stats,
            'visas' => $visas_stats,
            'civil_status' => $civil_status_stats,
            'legalization' => $legalization_stats,
            
            // Revenus totaux
            'total_revenue' => $cards_stats['revenue'] + $visas_stats['revenue'] + 
                              $civil_status_stats['revenue'] + $legalization_stats['revenue']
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
    
    /**
     * Recherche intelligente dans tous les modules
     */
    public function search(Request $request)
    {
        $query = $request->input('query');
        $results = [];
        
        if (strlen($query) >= 2) {
            // Recherche dans les citoyens
            $citizens = Citizen::where('first_name', 'LIKE', "%{$query}%")
                ->orWhere('last_name', 'LIKE', "%{$query}%")
                ->orWhere('consular_number', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get();
                
            foreach ($citizens as $citizen) {
                $results[] = [
                    'type' => 'citizen',
                    'id' => $citizen->id,
                    'title' => $citizen->first_name . ' ' . $citizen->last_name,
                    'subtitle' => 'Citoyen • ' . $citizen->consular_number,
                    'icon' => 'account',
                    'color' => 'primary'
                ];
            }
            
            // Recherche dans les cartes consulaires
            $cards = ConsularCard::where('reference_number', 'LIKE', "%{$query}%")
                ->orWhereHas('citizen', function($q) use ($query) {
                    $q->where('first_name', 'LIKE', "%{$query}%")
                      ->orWhere('last_name', 'LIKE', "%{$query}%");
                })
                ->with('citizen')
                ->limit(3)
                ->get();
                
            foreach ($cards as $card) {
                $results[] = [
                    'type' => 'card',
                    'id' => $card->id,
                    'title' => $card->reference_number,
                    'subtitle' => 'Carte Consulaire • ' . $card->citizen->first_name . ' ' . $card->citizen->last_name,
                    'icon' => 'card-account-details',
                    'color' => 'success'
                ];
            }
            
            // Recherche dans les visas
            $visas = VisaApplication::where('reference_number', 'LIKE', "%{$query}%")
                ->orWhereHas('citizen', function($q) use ($query) {
                    $q->where('first_name', 'LIKE', "%{$query}%")
                      ->orWhere('last_name', 'LIKE', "%{$query}%");
                })
                ->with('citizen')
                ->limit(3)
                ->get();
                
            foreach ($visas as $visa) {
                $results[] = [
                    'type' => 'visa',
                    'id' => $visa->id,
                    'title' => $visa->reference_number,
                    'subtitle' => 'Visa • ' . $visa->citizen->first_name . ' ' . $visa->citizen->last_name,
                    'icon' => 'passport',
                    'color' => 'info'
                ];
            }
            
            // Recherche dans l'état civil
            $civilStatus = CivilStatus::where('reference_number', 'LIKE', "%{$query}%")
                ->orWhereHas('citizen', function($q) use ($query) {
                    $q->where('first_name', 'LIKE', "%{$query}%")
                      ->orWhere('last_name', 'LIKE', "%{$query}%");
                })
                ->with('citizen')
                ->limit(3)
                ->get();
                
            foreach ($civilStatus as $civil) {
                $results[] = [
                    'type' => 'civil_status',
                    'id' => $civil->id,
                    'title' => $civil->reference_number,
                    'subtitle' => 'État Civil • ' . $civil->citizen->first_name . ' ' . $civil->citizen->last_name,
                    'icon' => 'file-document',
                    'color' => 'warning'
                ];
            }
            
            // Recherche dans les légalisations
            $legalizations = Legalization::where('reference_number', 'LIKE', "%{$query}%")
                ->orWhereHas('citizen', function($q) use ($query) {
                    $q->where('first_name', 'LIKE', "%{$query}%")
                      ->orWhere('last_name', 'LIKE', "%{$query}%");
                })
                ->with('citizen')
                ->limit(3)
                ->get();
                
            foreach ($legalizations as $legalization) {
                $results[] = [
                    'type' => 'legalization',
                    'id' => $legalization->id,
                    'title' => $legalization->reference_number,
                    'subtitle' => 'Légalisation • ' . $legalization->citizen->first_name . ' ' . $legalization->citizen->last_name,
                    'icon' => 'certificate',
                    'color' => 'secondary'
                ];
            }
        }
        
        return response()->json([
            'results' => array_slice($results, 0, 10) // Limiter à 10 résultats
        ]);
    }
    
    /**
     * Obtenir les tâches urgentes
     */
    public function getUrgentTasks()
    {
        $tasks = [];
        
        // Cartes consulaires expirées ou à renouveler
        $expiredCards = ConsularCard::where('expiry_date', '<', Carbon::now())
            ->orWhere('expiry_date', '<', Carbon::now()->addDays(30))
            ->with('citizen')
            ->limit(5)
            ->get();
            
        foreach ($expiredCards as $card) {
            $isExpired = $card->expiry_date < Carbon::now();
            $tasks[] = [
                'id' => 'card_' . $card->id,
                'type' => 'renewal',
                'title' => $isExpired ? 'Carte expirée' : 'Renouvellement proche',
                'description' => $card->citizen->first_name . ' ' . $card->citizen->last_name,
                'reference' => $card->reference_number,
                'urgency' => $isExpired ? 'critical' : 'high',
                'due_date' => $card->expiry_date,
                'module' => 'Cartes Consulaires',
                'action_url' => route('consular-cards.show', $card->id)
            ];
        }
        
        // Demandes en attente depuis plus de 7 jours
        $pendingVisas = VisaApplication::where('status', 'submitted')
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->with('citizen')
            ->limit(5)
            ->get();
            
        foreach ($pendingVisas as $visa) {
            $tasks[] = [
                'id' => 'visa_' . $visa->id,
                'type' => 'pending',
                'title' => 'Demande en attente',
                'description' => $visa->citizen->first_name . ' ' . $visa->citizen->last_name,
                'reference' => $visa->reference_number,
                'urgency' => 'medium',
                'due_date' => $visa->created_at->addDays(10),
                'module' => 'Visas',
                'action_url' => route('visas.show', $visa->id)
            ];
        }
        
        // Documents manquants
        $missingDocs = ConsularCard::whereNull('passport_copy')
            ->orWhereNull('photo')
            ->with('citizen')
            ->limit(3)
            ->get();
            
        foreach ($missingDocs as $card) {
            $tasks[] = [
                'id' => 'doc_' . $card->id,
                'type' => 'missing_document',
                'title' => 'Documents manquants',
                'description' => $card->citizen->first_name . ' ' . $card->citizen->last_name,
                'reference' => $card->reference_number,
                'urgency' => 'high',
                'due_date' => Carbon::now()->addDays(3),
                'module' => 'Cartes Consulaires',
                'action_url' => route('consular-cards.edit', $card->id)
            ];
        }
        
        // Trier par urgence
        usort($tasks, function($a, $b) {
            $urgencyOrder = ['critical' => 0, 'high' => 1, 'medium' => 2, 'low' => 3];
            return $urgencyOrder[$a['urgency']] - $urgencyOrder[$b['urgency']];
        });
        
        return response()->json([
            'tasks' => array_slice($tasks, 0, 15)
        ]);
    }
    
    /**
     * Obtenir les données des agents
     */
    public function getAgentsData()
    {
        $agents = User::whereHas('roles', function($q) {
            $q->whereIn('name', ['employee', 'supervisor']);
        })
        ->with(['roles', 'department'])
        ->get()
        ->map(function($agent) {
            // Calculer les statistiques de l'agent
            $todayTasks = $this->getAgentTodayTasks($agent->id);
            $avgProcessingTime = $this->getAgentAvgProcessingTime($agent->id);
            $productivity = $this->getAgentProductivity($agent->id);
            
            return [
                'id' => $agent->id,
                'name' => $agent->name,
                'email' => $agent->email,
                'department' => $agent->department->name ?? 'Non assigné',
                'role' => $agent->roles->first()->name ?? 'employee',
                'status' => $this->getAgentStatus($agent->id),
                'avatar' => $agent->avatar ?? '/assets/img/avatars/default.png',
                'today_tasks' => $todayTasks,
                'avg_processing_time' => $avgProcessingTime,
                'productivity' => $productivity,
                'current_workload' => $this->getAgentWorkload($agent->id)
            ];
        });
        
        return response()->json([
            'agents' => $agents
        ]);
    }
    
    /**
     * Export Excel avancé
     */
    public function exportExcel(Request $request)
    {
        $filters = $this->getFiltersFromRequest($request);
        $stats = $this->getMainStats($filters);
        $chartsData = $this->getGlobalChartsData($filters);
        
        // Créer le fichier Excel avec toutes les données
        $export = new DashboardExport($stats, $chartsData, $filters);
        
        return Excel::download($export, 'dashboard-sigesc-' . date('Y-m-d-Hi') . '.xlsx');
    }
    
    /**
     * Obtenir les alertes critiques
     */
    public function getCriticalAlerts()
    {
        $alerts = [];
        
        // Documents à valider
        $pendingValidation = ConsularCard::where('status', 'submitted')
            ->where('created_at', '<', Carbon::now()->subDays(3))
            ->count();
            
        if ($pendingValidation > 0) {
            $alerts[] = [
                'type' => 'validation',
                'title' => 'Documents à valider',
                'message' => "{$pendingValidation} demandes en attente de validation",
                'urgency' => 'high',
                'icon' => 'file-check',
                'action_url' => route('consular-cards.index', ['status' => 'submitted'])
            ];
        }
        
        // Tâches en retard
        $overdueTasks = VisaApplication::where('status', 'under_review')
            ->where('created_at', '<', Carbon::now()->subDays(10))
            ->count();
            
        if ($overdueTasks > 0) {
            $alerts[] = [
                'type' => 'overdue',
                'title' => 'Tâches en retard',
                'message' => "{$overdueTasks} demandes dépassent les délais",
                'urgency' => 'critical',
                'icon' => 'clock-alert',
                'action_url' => route('visas.index', ['status' => 'under_review'])
            ];
        }
        
        // Renouvellements urgents
        $urgentRenewals = ConsularCard::where('expiry_date', '<', Carbon::now()->addDays(7))
            ->where('expiry_date', '>', Carbon::now())
            ->count();
            
        if ($urgentRenewals > 0) {
            $alerts[] = [
                'type' => 'renewal',
                'title' => 'Renouvellements urgents',
                'message' => "{$urgentRenewals} cartes expirent dans 7 jours",
                'urgency' => 'medium',
                'icon' => 'card-refresh',
                'action_url' => route('consular-cards.index', ['expiring' => 'soon'])
            ];
        }
        
        // Anomalies IA (simulation)
        $aiAnomalies = rand(0, 3);
        if ($aiAnomalies > 0) {
            $alerts[] = [
                'type' => 'ai_anomaly',
                'title' => 'Anomalies détectées',
                'message' => "{$aiAnomalies} patterns suspects identifiés par l'IA",
                'urgency' => 'medium',
                'icon' => 'robot',
                'action_url' => '#'
            ];
        }
        
        return response()->json([
            'alerts' => $alerts
        ]);
    }
    
    /**
     * Méthodes auxiliaires pour les statistiques des agents
     */
    private function getAgentTodayTasks($agentId)
    {
        $today = Carbon::today();
        
        $cards = ConsularCard::where('assigned_to', $agentId)
            ->whereDate('updated_at', $today)
            ->count();
            
        $visas = VisaApplication::where('assigned_to', $agentId)
            ->whereDate('updated_at', $today)
            ->count();
            
        $civilStatus = CivilStatus::where('assigned_to', $agentId)
            ->whereDate('updated_at', $today)
            ->count();
            
        $legalizations = Legalization::where('assigned_to', $agentId)
            ->whereDate('updated_at', $today)
            ->count();
            
        return $cards + $visas + $civilStatus + $legalizations;
    }
    
    private function getAgentAvgProcessingTime($agentId)
    {
        // Calculer le temps moyen de traitement pour cet agent
        $completedTasks = ConsularCard::where('assigned_to', $agentId)
            ->where('status', 'approved')
            ->whereNotNull('approved_at')
            ->get()
            ->map(function($card) {
                return $card->approved_at->diffInHours($card->created_at);
            });
            
        if ($completedTasks->isEmpty()) {
            return '0h';
        }
        
        $avgHours = $completedTasks->avg();
        return round($avgHours) . 'h';
    }
    
    private function getAgentProductivity($agentId)
    {
        $thisWeek = Carbon::now()->startOfWeek();
        $lastWeek = Carbon::now()->subWeek()->startOfWeek();
        
        $thisWeekTasks = ConsularCard::where('assigned_to', $agentId)
            ->where('updated_at', '>=', $thisWeek)
            ->count();
            
        $lastWeekTasks = ConsularCard::where('assigned_to', $agentId)
            ->whereBetween('updated_at', [$lastWeek, $thisWeek])
            ->count();
            
        if ($lastWeekTasks == 0) {
            return $thisWeekTasks > 0 ? 100 : 0;
        }
        
        return round((($thisWeekTasks - $lastWeekTasks) / $lastWeekTasks) * 100);
    }
    
    private function getAgentStatus($agentId)
    {
        // Simuler le statut de l'agent basé sur l'activité récente
        $lastActivity = ActivityLog::where('user_id', $agentId)
            ->latest()
            ->first();
            
        if (!$lastActivity) {
            return 'offline';
        }
        
        $minutesSinceLastActivity = $lastActivity->created_at->diffInMinutes(Carbon::now());
        
        if ($minutesSinceLastActivity <= 5) {
            return 'online';
        } elseif ($minutesSinceLastActivity <= 30) {
            return 'busy';
        } else {
            return 'offline';
        }
    }
    
    private function getAgentWorkload($agentId)
    {
        $pendingTasks = ConsularCard::where('assigned_to', $agentId)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();
            
        $pendingVisas = VisaApplication::where('assigned_to', $agentId)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();
            
        $pendingCivil = CivilStatus::where('assigned_to', $agentId)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();
            
        $pendingLegal = Legalization::where('assigned_to', $agentId)
            ->whereIn('status', ['submitted', 'under_review'])
            ->count();
            
        return $pendingTasks + $pendingVisas + $pendingCivil + $pendingLegal;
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

    /**
     * Statistiques du module Cartes Consulaires
     */
    private function getCardsStats($currentMonth, $lastMonth, $filters = [])
    {
        $query = ConsularCard::query();
        
        // Appliquer les filtres
        if (!empty($filters['period'])) {
            $query = $this->applyPeriodFilter($query, $filters['period']);
        }
        
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
        
        $total = (clone $query)->count();
        $pending = (clone $query)->where('status', 'pending')->count();
        $approved = (clone $query)->where('status', 'approved')->count();
        $current_month = (clone $query)->where('created_at', '>=', $currentMonth)->count();
        $last_month = (clone $query)->whereBetween('created_at', [$lastMonth, $currentMonth])->count();
        
        // Estimation des revenus (50€ par carte)
        $revenue = $approved * 50;
        
        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'current_month' => $current_month,
            'last_month' => $last_month,
            'revenue' => $revenue
        ];
    }

    /**
     * Statistiques du module Visas
     */
    private function getVisasStats($currentMonth, $lastMonth, $filters = [])
    {
        $query = VisaApplication::query();
        
        // Appliquer les filtres
        if (!empty($filters['period'])) {
            $query = $this->applyPeriodFilter($query, $filters['period']);
        }
        
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
        
        $total = (clone $query)->count();
        $pending = (clone $query)->whereIn('status', ['draft', 'submitted', 'under_review'])->count();
        $approved = (clone $query)->where('status', 'approved')->count();
        $issued = (clone $query)->where('status', 'issued')->count();
        $current_month = (clone $query)->where('created_at', '>=', $currentMonth)->count();
        $last_month = (clone $query)->whereBetween('created_at', [$lastMonth, $currentMonth])->count();
        
        // Calcul du revenu basé sur les types de visa
        $revenue = (clone $query)->where('status', '!=', 'draft')
            ->get()
            ->sum(function($visa) {
                $fees = [
                    'tourist' => 50,
                    'business' => 75,
                    'family' => 60,
                    'student' => 40,
                    'work' => 100,
                    'transit' => 25,
                    'medical' => 80,
                    'diplomatic' => 150,
                    'official' => 120
                ];
                return $fees[$visa->visa_type] ?? 50;
            });

        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'issued' => $issued,
            'current_month' => $current_month,
            'last_month' => $last_month,
            'revenue' => $revenue
        ];
    }

    /**
     * Statistiques du module État Civil
     */
    private function getCivilStatusStats($currentMonth, $lastMonth, $filters = [])
    {
        $query = CivilStatusRecord::query();
        
        // Appliquer les filtres
        if (!empty($filters['period'])) {
            $query = $this->applyPeriodFilter($query, $filters['period']);
        }
        
        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }
        
        $total = (clone $query)->count();
        $pending = (clone $query)->whereIn('status', ['draft', 'submitted', 'under_review'])->count();
        $approved = CivilStatusRecord::where('status', 'approved')->count();
        $completed = CivilStatusRecord::where('status', 'completed')->count();
        $current_month = CivilStatusRecord::whereBetween('created_at', [$currentMonth, Carbon::now()])->count();
        $last_month = CivilStatusRecord::whereBetween('created_at', [$lastMonth, $currentMonth])->count();
        
        // Calcul du revenu basé sur les types d'actes
        $revenue = CivilStatusRecord::where('status', '!=', 'draft')
            ->get()
            ->sum(function($record) {
                $fees = [
                    'birth' => 25,
                    'marriage' => 30,
                    'death' => 20,
                    'transcription' => 35
                ];
                return $fees[$record->record_type] ?? 25;
            });

        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'completed' => $completed,
            'current_month' => $current_month,
            'last_month' => $last_month,
            'revenue' => $revenue
        ];
    }

    /**
     * Statistiques du module Légalisation
     */
    private function getLegalizationStats($currentMonth, $lastMonth)
    {
        $total = Legalization::count();
        $pending = Legalization::whereIn('status', ['draft', 'submitted', 'document_received', 'under_review'])->count();
        $approved = Legalization::where('status', 'legalized')->count();
        $completed = Legalization::where('status', 'completed')->count();
        $current_month = Legalization::whereBetween('created_at', [$currentMonth, Carbon::now()])->count();
        $last_month = Legalization::whereBetween('created_at', [$lastMonth, $currentMonth])->count();
        
        // Calcul du revenu basé sur les types de légalisation
        $revenue = Legalization::where('status', '!=', 'draft')
            ->get()
            ->sum(function($legalization) {
                $fees = [
                    'apostille' => 25,
                    'consular_legalization' => 35,
                    'authentication' => 20,
                    'certification' => 30,
                    'translation_certification' => 40
                ];
                $baseFee = $fees[$legalization->legalization_type] ?? 25;
                
                // Ajouter frais de traduction et urgence si applicable
                $totalFee = $baseFee;
                if ($legalization->requires_translation) {
                    $totalFee += 15;
                }
                if ($legalization->is_urgent) {
                    $totalFee += 20;
                }
                
                return $totalFee;
            });

        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'completed' => $completed,
            'current_month' => $current_month,
            'last_month' => $last_month,
            'revenue' => $revenue
        ];
    }

    /**
     * Obtenir les données des graphiques globaux
     */
    private function getGlobalChartsData()
    {
        return [
            'monthlyActivity' => $this->getMonthlyActivityData(),
            'moduleDistribution' => $this->getModuleDistributionData(),
            'statusDistribution' => $this->getGlobalStatusDistribution(),
            'revenueEvolution' => $this->getRevenueEvolutionData()
        ];
    }

    /**
     * Activité mensuelle globale
     */
    private function getMonthlyActivityData()
    {
        $months = [];
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('Y-m');
            $months[] = $date->format('M Y');
            
            $cards = ConsularCard::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)->count();
            $visas = VisaApplication::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)->count();
            $civil = CivilStatusRecord::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)->count();
            $legal = Legalization::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)->count();
            
            $data[] = $cards + $visas + $civil + $legal;
        }
        
        return [
            'categories' => $months,
            'series' => $data
        ];
    }

    /**
     * Distribution par module
     */
    private function getModuleDistributionData()
    {
        $cards = ConsularCard::count();
        $visas = VisaApplication::count();
        $civil = CivilStatusRecord::count();
        $legal = Legalization::count();
        
        return [
            'labels' => ['Cartes Consulaires', 'Visas', 'État Civil', 'Légalisation'],
            'series' => [$cards, $visas, $civil, $legal]
        ];
    }

    /**
     * Distribution globale des statuts
     */
    private function getGlobalStatusDistribution()
    {
        $pending = ConsularCard::where('status', 'pending')->count() +
                  VisaApplication::whereIn('status', ['draft', 'submitted', 'under_review'])->count() +
                  CivilStatusRecord::whereIn('status', ['draft', 'submitted', 'under_review'])->count() +
                  Legalization::whereIn('status', ['draft', 'submitted', 'document_received', 'under_review'])->count();
        
        $approved = ConsularCard::where('status', 'approved')->count() +
                   VisaApplication::where('status', 'approved')->count() +
                   CivilStatusRecord::where('status', 'approved')->count() +
                   Legalization::where('status', 'legalized')->count();
        
        $completed = ConsularCard::where('status', 'delivered')->count() +
                    VisaApplication::where('status', 'issued')->count() +
                    CivilStatusRecord::where('status', 'completed')->count() +
                    Legalization::where('status', 'completed')->count();
        
        return [
            'labels' => ['En cours', 'Approuvés', 'Finalisés'],
            'series' => [$pending, $approved, $completed]
        ];
    }

    /**
     * Évolution des revenus
     */
    private function getRevenueEvolutionData()
    {
        $months = [];
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            // Calculer les revenus du mois
            $monthlyRevenue = 0;
            
            // Cartes consulaires
            $monthlyRevenue += ConsularCard::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', '!=', 'draft')
                ->count() * 25;
            
            // Visas (calcul simplifié)
            $monthlyRevenue += VisaApplication::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', '!=', 'draft')
                ->count() * 60; // Moyenne
            
            // État civil
            $monthlyRevenue += CivilStatusRecord::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', '!=', 'draft')
                ->count() * 27; // Moyenne
            
            // Légalisation
            $monthlyRevenue += Legalization::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', '!=', 'draft')
                ->count() * 30; // Moyenne
            
            $data[] = $monthlyRevenue;
        }
        
        return [
            'categories' => $months,
            'series' => $data
        ];
    }
    
    /**
     * Extraire les filtres de la requête
     */
    private function getFiltersFromRequest(Request $request)
    {
        return [
            'period' => $request->get('period', '30d'),
            'module' => $request->get('module', 'all'),
            'status' => $request->get('status', 'all')
        ];
    }
    
    /**
     * Appliquer un filtre de période à une requête
     */
    private function applyPeriodFilter($query, $period)
    {
        switch ($period) {
            case '7d':
                return $query->where('created_at', '>=', Carbon::now()->subDays(7));
            case '30d':
                return $query->where('created_at', '>=', Carbon::now()->subDays(30));
            case '90d':
                return $query->where('created_at', '>=', Carbon::now()->subDays(90));
            case '1y':
                return $query->where('created_at', '>=', Carbon::now()->subYear());
            case 'ytd':
                return $query->where('created_at', '>=', Carbon::now()->startOfYear());
            default:
                return $query;
        }
    }
    
    /**
     * Exporter le dashboard en PDF
     */
    private function exportToPDF($stats, $charts_data)
    {
        try {
            // Générer le contenu HTML pour le PDF
            $html = view('dashboard.export-pdf', compact('stats', 'charts_data'))->render();
            
            // Configuration du PDF
            $pdf = app('dompdf.wrapper');
            $pdf->loadHTML($html);
            $pdf->setPaper('A4', 'landscape');
            
            // Nom du fichier avec timestamp
            $filename = 'sigesc-dashboard-' . Carbon::now()->format('Y-m-d-H-i-s') . '.pdf';
            
            return $pdf->download($filename);
        } catch (\Exception $e) {
            \Log::error('Erreur export PDF dashboard: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de l\'export PDF'], 500);
        }
    }
}
