<?php

namespace App\Http\Controllers;

use App\Models\ConsularCard;
use Illuminate\Http\Request;

class ConsularCardValidationController extends Controller
{
    public function submit(Request $request, ConsularCard $card)
    {
        try {
            $card->submit(auth()->user(), $request->comment);
            return redirect()->back()->with('success', 'La carte a été soumise avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function validateCard(Request $request, ConsularCard $card)
    {
        try {
            $card->validate(auth()->user(), $request->comment);
            return redirect()->back()->with('success', 'La carte a été validée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function approve(Request $request, ConsularCard $card)
    {
        try {
            $card->approve(auth()->user(), $request->comment);
            return redirect()->back()->with('success', 'La carte a été approuvée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, ConsularCard $card)
    {
        try {
            $card->reject(auth()->user(), $request->rejection_reason);
            return redirect()->back()->with('success', 'La carte a été rejetée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
