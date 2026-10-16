<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ResolveAdminSections;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    /**
     * Show the admin landing page, listing the sections the user can access.
     */
    public function __invoke(Request $request, ResolveAdminSections $resolveAdminSections): Response
    {
        $sections = $resolveAdminSections($request->user());

        abort_if($sections === [], 404);

        return Inertia::render('admin/index', [
            'sections' => $sections,
        ]);
    }
}
