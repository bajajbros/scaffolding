<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = Reminder::with('vendor')->latest()->paginate(10);
        $vendors = Vendor::all();

        return view('reminders.index', compact('reminders', 'vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
            'reminder_type' => 'required|string',
        ]);

        $validated['status'] = 'Pending';

        Reminder::create($validated);

        return redirect()->route('reminders.index')->with('success', 'Reminder schedule created successfully!');
    }
}
