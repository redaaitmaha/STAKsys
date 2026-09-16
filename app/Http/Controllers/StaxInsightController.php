<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaxInsightController extends Controller
{
    /**
     * Dismiss the Stax Insight banner for the current session, keyed by
     * mood + state so a changed underlying state reappears.
     */
    public function dismiss(Request $request)
    {
        $validated = $request->validate([
            'mood' => ['required', 'in:alert,celebration,idle'],
            'state' => ['required', 'string', 'max:255'],
        ]);

        session(['stax_dismissed_'.$validated['mood'] => $validated['state']]);

        return response()->json(['dismissed' => true]);
    }
}
