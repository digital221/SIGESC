<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrintJobRequest;
use App\Http\Requests\UpdatePrintJobRequest;
use App\Models\PrintJob;
use App\Models\Printer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrintJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = PrintJob::with(['user', 'printer'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('printer_id')) {
            $query->where('printer_id', $request->printer_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search in name and description
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $jobs = $query->paginate(20);

        // Get filter options
        $printers = Printer::where('is_active', true)->get();
        $users = \App\Models\User::select('id', 'name')->get();

        // Statistics
        $stats = [
            'total_jobs' => PrintJob::count(),
            'pending_jobs' => PrintJob::where('status', 'pending')->count(),
            'processing_jobs' => PrintJob::where('status', 'processing')->count(),
            'completed_jobs' => PrintJob::where('status', 'completed')->count(),
            'failed_jobs' => PrintJob::where('status', 'failed')->count(),
        ];

        return view('printing.jobs.index', compact('jobs', 'printers', 'users', 'stats'));
    }

    /**
     * Process a print job
     */
    public function process(PrintJob $job)
    {
        try {
            $job->update([
                'status' => 'processing',
                'started_at' => now(),
            ]);

            // Simulation du traitement d'impression
            // Dans un vrai système, ici on enverrait les données à l'imprimante

            return response()->json([
                'success' => true,
                'message' => 'Tâche d\'impression démarrée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du démarrage de l\'impression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel a print job
     */
    public function cancel(PrintJob $job)
    {
        try {
            if ($job->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible d\'annuler une tâche terminée'
                ], 400);
            }

            $job->update([
                'status' => 'failed',
                'error_message' => 'Tâche annulée par l\'utilisateur',
                'completed_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tâche d\'impression annulée avec succès'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePrintJobRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(PrintJob $printJob)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PrintJob $printJob)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePrintJobRequest $request, PrintJob $printJob)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PrintJob $printJob)
    {
        //
    }
}
