<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        return view('notifications.index', [
            'notifications' => Auth::user()->notificationsRecues()->latest()->paginate(20),
        ]);
    }

    public function marquerLues(): RedirectResponse
    {
        Auth::user()->notificationsRecues()->update(['est_lue' => true]);

        return back()->with('succes', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function marquerLue(int $id): RedirectResponse
    {
        $notification = Auth::user()->notificationsRecues()->findOrFail($id);
        $notification->update(['est_lue' => true]);

        return $notification->lien ? redirect($notification->lien) : back();
    }
}
