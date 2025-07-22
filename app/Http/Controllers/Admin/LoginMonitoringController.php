<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LoginMonitoringController extends Controller
{
    /**
     * Affiche la page de monitoring des connexions
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Valider les paramètres de filtrage
        $validated = $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'status' => 'nullable|in:success,logout,failed',
            'device' => 'nullable|in:desktop,mobile,tablet',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
            'ip_address' => 'nullable|string',
        ]);
        
        // Construire la requête
        $query = LoginHistory::query()
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc');
            
        // Appliquer les filtres
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        
        if ($request->filled('device')) {
            $query->where('device_type', $request->input('device'));
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }
        
        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->input('ip_address') . '%');
        }
        
        // Récupérer les données paginées
        $logs = $query->paginate(20)->withQueryString();
        
        // Statistiques
        $stats = [
            'total_users' => User::count(),
            'active_sessions' => LoginHistory::where('is_current', true)->count(),
            'logins_today' => LoginHistory::where('status', 'success')
                ->whereDate('created_at', Carbon::today())
                ->count(),
            'failed_attempts' => LoginHistory::where('status', 'failed')
                ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
                ->count(),
            'device_stats' => LoginHistory::select('device_type', DB::raw('count(*) as count'))
                ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('device_type')
                ->pluck('count', 'device_type')
                ->toArray(),
        ];
        
        // Liste des utilisateurs pour le filtre
        $users = User::select('id', 'name', 'email')->orderBy('name')->get();
        
        return view('admin.login-monitoring.index', compact('logs', 'stats', 'users'));
    }
    
    /**
     * Exporter les données d'historique de connexion au format CSV
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function export(Request $request)
    {
        // Construire la requête avec les mêmes filtres que l'index
        $query = LoginHistory::query()
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc');
            
        // Appliquer les filtres
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        
        if ($request->filled('device')) {
            $query->where('device_type', $request->input('device'));
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }
        
        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->input('ip_address') . '%');
        }
        
        $logs = $query->get();
        
        // Générer le fichier CSV
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=login-history-export-' . date('Y-m-d') . '.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // En-têtes CSV
            fputcsv($file, [
                'ID', 
                'Utilisateur', 
                'Email', 
                'Adresse IP', 
                'Appareil', 
                'Navigateur', 
                'Système', 
                'Localisation', 
                'Statut', 
                'Date et heure'
            ]);
            
            // Données
            foreach ($logs as $log) {
                $statusLabels = [
                    'success' => 'Connexion réussie',
                    'logout' => 'Déconnexion',
                    'failed' => 'Échec de connexion'
                ];
                
                $status = $statusLabels[$log->status] ?? $log->status;
                if ($log->is_current) {
                    $status .= ' (session active)';
                }
                
                fputcsv($file, [
                    $log->id,
                    $log->user->name ?? 'N/A',
                    $log->user->email ?? 'N/A',
                    $log->ip_address,
                    $log->device_type,
                    $log->browser,
                    $log->platform,
                    $log->location ?? 'Inconnue',
                    $status,
                    Carbon::parse($log->created_at)->format('d/m/Y H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Supprimer un enregistrement d'historique
     *
     * @param LoginHistory $loginHistory
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(LoginHistory $loginHistory)
    {
        $loginHistory->delete();
        
        return redirect()->route('activity.logs')
            ->with('success', 'L\'enregistrement d\'historique de connexion a été supprimé avec succès.');
    }
    
    /**
     * Vider l'historique des connexions
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clear(Request $request)
    {
        // Validation pour confirmer l'action
        $request->validate([
            'confirm' => 'required|in:confirm',
        ]);
        
        // Conserver uniquement les sessions actives
        LoginHistory::where('is_current', false)->delete();
        
        return redirect()->route('activity.logs')
            ->with('success', 'L\'historique des connexions a été vidé. Les sessions actives ont été conservées.');
    }
}
