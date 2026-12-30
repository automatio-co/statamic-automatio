<?php

namespace Automatio\Statamic;

use Automatio\Client;
use Automatio\Desk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Statamic\Facades\User;

/**
 * Answers the research panel. Statamic has checked the sign-in, the permission of the utility
 * and the CSRF token before.
 */
class DeskController
{
    public function __invoke(Request $request, EntryDraft $drafts): JsonResponse
    {
        $key = (string) config('statamic-automatio.key');
        if ($key === '') {
            return response()->json(['ok' => false, 'again' => false, 'message' => 'No API key is set. Add AUTOMATIO_API_KEY to the .env file of the site.']);
        }
        $desk = new Desk(
            new Client($key, null, 'statamic'),
            $key,
            (string) User::current()->id(),
            config('statamic-automatio.collection') ? $drafts->save(...) : null,
        );

        return response()->json($desk->handle($request->post()))->header('Cache-Control', 'no-store');
    }
}
