<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Services\AlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    protected AlertService $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    public function index()
    {
        $alerts = $this->alertService->getAllAlerts(Auth::id());

        return view('alerts.index', compact('alerts'));
    }

    public function markAsRead(Alert $alert)
    {
        $this->authorize('view', $alert);

        $this->alertService->markAsRead($alert);

        return back()->with('success', 'Alert marked as read.');
    }

    public function markAllAsRead()
    {
        Auth::user()->alerts()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'All alerts marked as read.');
    }

    public function clearRead()
    {
        $this->alertService->clearReadAlerts(Auth::id());

        return back()->with('success', 'Read alerts cleared.');
    }
}
