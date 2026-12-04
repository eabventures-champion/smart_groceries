<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckMaintenanceMode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function index()
    {
        $maintenance = CheckMaintenanceMode::getState();
        return view('back.admin.setting.maintenance', compact('maintenance'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:1000'],
            'retry_after' => ['nullable', 'string', 'max:100'],
            'allow_admins' => ['nullable', 'boolean'],
        ]);

        $state = CheckMaintenanceMode::getState();
        $state['title'] = $validated['title'];
        $state['message'] = $validated['message'];
        $state['retry_after'] = $validated['retry_after'] ?: null;
        $state['allow_admins'] = $request->boolean('allow_admins');

        $this->saveState($state);

        return redirect()->route('admin.maintenance.index')->with([
            'message' => 'Maintenance notice settings saved.',
            'alert-type' => 'success',
        ]);
    }

    public function toggle(Request $request)
    {
        $state = CheckMaintenanceMode::getState();
        $enable = $request->input('action') === 'enable'
            ? true
            : ($request->input('action') === 'disable' ? false : !$state['enabled']);

        if ($request->filled('title')) {
            $request->validate([
                'title' => ['required', 'string', 'max:120'],
                'message' => ['required', 'string', 'max:1000'],
                'retry_after' => ['nullable', 'string', 'max:100'],
            ]);
            $state['title'] = $request->input('title');
            $state['message'] = $request->input('message');
            $state['retry_after'] = $request->input('retry_after') ?: null;
            $state['allow_admins'] = $request->boolean('allow_admins', true);
        }

        $state['enabled'] = $enable;
        if ($enable) {
            $user = Auth::user();
            $state['enabled_by'] = $user ? ($user->name . ' (' . $user->email . ')') : 'Developer';
            $state['enabled_at'] = now()->toDateTimeString();
        } else {
            $state['enabled_by'] = null;
            $state['enabled_at'] = null;
        }

        $this->saveState($state);

        return redirect()->route('admin.maintenance.index')->with([
            'message' => $enable
                ? 'System is now in Maintenance Mode. Customers will see the maintenance page.'
                : 'Maintenance Mode disabled. The storefront is live again!',
            'alert-type' => $enable ? 'warning' : 'success',
        ]);
    }

    private function saveState(array $state): void
    {
        $path = CheckMaintenanceMode::statePath();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        file_put_contents($path, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }
}
