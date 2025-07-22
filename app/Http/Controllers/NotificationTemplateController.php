<?php

namespace App\Http\Controllers;

use App\Models\NotificationTemplate;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class NotificationTemplateController extends Controller
{
    public function index(): View
    {
        $templates = NotificationTemplate::orderBy('channel')->orderBy('type')->get();
        return view('notification_templates.index', compact('templates'));
    }

    public function create(): View
    {
        return view('notification_templates.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'channel' => 'required|string|in:email,whatsapp,sms',
            'type' => 'required|string',
            'name' => 'required|string|min:3',
            'subject' => 'nullable|string',
            'content' => 'required|string|min:10',
            'enabled' => 'boolean'
        ]);

        NotificationTemplate::create($data);

        return redirect()
            ->route('notification-templates.index')
            ->with('success', 'Template créé avec succès');
    }

    public function edit(NotificationTemplate $template): View
    {
        return view('notification_templates.form', compact('template'));
    }

    public function update(Request $request, NotificationTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
            'subject' => 'nullable|string',
            'content' => 'required|string|min:10',
            'enabled' => 'boolean'
        ]);

        $template->update($data);

        return redirect()
            ->route('notification-templates.index')
            ->with('success', 'Template mis à jour avec succès');
    }

    public function destroy(NotificationTemplate $template): JsonResponse
    {
        $template->delete();

        return response()->json([
            'success' => true,
            'message' => 'Template supprimé avec succès'
        ]);
    }

    public function toggle(NotificationTemplate $template): JsonResponse
    {
        $template->update([
            'enabled' => !$template->enabled
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès',
            'enabled' => $template->enabled
        ]);
    }
}
