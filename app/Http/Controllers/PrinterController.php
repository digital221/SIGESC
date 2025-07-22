<?php

namespace App\Http\Controllers;

use App\Models\Printer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrinterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Printer::withCount('printJobs')
            ->orderBy('is_default', 'desc')
            ->orderBy('name');

        // Apply filters
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('driver')) {
            $query->where('driver', $request->driver);
        }

        // Search in name and model
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('model', 'like', '%' . $request->search . '%')
                    ->orWhere('ip_address', 'like', '%' . $request->search . '%');
            });
        }

        $printers = $query->paginate(15);

        // Get filter options
        $drivers = Printer::distinct()->pluck('driver')->filter()->sort();

        // Statistics
        $stats = [
            'total_printers' => Printer::count(),
            'active_printers' => Printer::where('is_active', true)->count(),
            'inactive_printers' => Printer::where('is_active', false)->count(),
            'default_printer' => Printer::where('is_default', true)->first(),
        ];

        return view('printing.printers.index', compact('printers', 'drivers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('printing.printers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'port' => 'nullable|integer|min:1|max:65535',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'driver' => 'required|string|in:cups,windows,network',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        // Si cette imprimante est définie comme par défaut, retirer le statut des autres
        if ($validated['is_default'] ?? false) {
            Printer::where('is_default', true)->update(['is_default' => false]);
        }

        $printer = Printer::create($validated);

        return redirect()
            ->route('printing.printers')
            ->with('success', 'Imprimante ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Printer $printer): View
    {
        $printer->load([
            'printJobs' => function ($query) {
                $query->orderBy('created_at', 'desc')->limit(10);
            }
        ]);

        return view('printing.printers.show', compact('printer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Printer $printer): View
    {
        return view('printing.printers.edit', compact('printer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Printer $printer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'port' => 'nullable|integer|min:1|max:65535',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'driver' => 'required|string|in:cups,windows,network',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        // Si cette imprimante est définie comme par défaut, retirer le statut des autres
        if ($validated['is_default'] ?? false) {
            Printer::where('id', '!=', $printer->id)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        $printer->update($validated);

        return redirect()
            ->route('printing.printers')
            ->with('success', 'Imprimante mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Printer $printer)
    {
        // Vérifier s'il y a des tâches d'impression en cours
        $activePrintJobs = $printer->printJobs()
            ->whereIn('status', ['pending', 'processing'])
            ->count();

        if ($activePrintJobs > 0) {
            return redirect()
                ->route('printing.printers')
                ->with('error', 'Impossible de supprimer cette imprimante car elle a des tâches d\'impression en cours.');
        }

        $printer->delete();

        return redirect()
            ->route('printing.printers')
            ->with('success', 'Imprimante supprimée avec succès.');
    }
}
