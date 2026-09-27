<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasRole('super-admin'), 403);
        $permissions = Permission::query()
            ->with(['roles:id,name,slug'])
            ->where('status', 'active')
            ->orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy('module');

        return view('permissions.index', compact('permissions'));
    }
}
