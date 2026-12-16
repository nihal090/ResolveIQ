<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ticket;

class AdminController extends Controller
{

    public function reports()
    {
        $totalTickets = Ticket::count();

        $openTickets = Ticket::where('status', 'open')->count();

        $inProgressTickets = Ticket::where('status', 'in_progress')->count();

        $resolvedTickets = Ticket::where('status', 'resolved')->count();

        $highPriority = Ticket::where('priority', 'high')->count();

        $mediumPriority = Ticket::where('priority', 'medium')->count();

        $lowPriority = Ticket::where('priority', 'low')->count();

        $agentReports = User::where('role', 'agent')
            ->withCount('assignedTickets')
            ->get();

        return view('admin.reports', compact(
            'totalTickets',
            'openTickets',
            'inProgressTickets',
            'resolvedTickets',
            'highPriority',
            'mediumPriority',
            'lowPriority',
            'agentReports'
        ));
    }
    public function dashboard()
    {
        $totalCustomers = User::where('role', 'customer')->count();

        $totalAgents = User::where('role', 'agent')->count();

        $totalTickets = Ticket::count();

        $openTickets = Ticket::where('status', 'open')->count();

        $inProgressTickets = Ticket::where('status', 'in_progress')->count();

        $resolvedTickets = Ticket::where('status', 'resolved')->count();

        $recentTickets = Ticket::with(['customer', 'agent'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalAgents',
            'totalTickets',
            'openTickets',
            'inProgressTickets',
            'resolvedTickets',
            'recentTickets'
        ));
    }
    // Manage Agents
    public function agents(Request $request)
    {
        $query = User::where('role', 'agent');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $agents = $query->latest()->paginate(10);

        $totalAgents = User::where('role', 'agent')->count();

        return view('admin.agents', compact('agents', 'totalAgents'));
    }
    // Manage Tickets
    public function tickets(Request $request)
    {
        $query = Ticket::with(['customer', 'agent']);

        // Search tickets
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('subject', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->latest()->paginate(10);

        $totalTickets = Ticket::count();

        $agents = User::where('role', 'agent')
            ->where('status', true)
            ->get();

        return view('admin.tickets', compact(
            'tickets',
            'totalTickets',
            'agents'
        ));
    }


    // Assign Agent to Ticket
    public function assignAgent(Request $request, $id)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $agent = User::where('id', $request->assigned_to)
            ->where('role', 'agent')
            ->where('status', true)
            ->first();

        if (!$agent) {
            return back()->withErrors([
                'assigned_to' => 'Please select an active agent.'
            ]);
        }

        $ticket = Ticket::findOrFail($id);

        $ticket->assigned_to = $agent->id;

        if ($ticket->status === 'open') {
            $ticket->status = 'in_progress';
        }

        $ticket->save();

        return redirect()->route('admin.tickets')
            ->with('success', 'Agent assigned successfully!');
    }

    // Create New Agent
    public function storeAgent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $agent = new User();

        $agent->name = $request->name;
        $agent->email = $request->email;
        $agent->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $agent->role = 'agent';
        $agent->status = true;

        $agent->save();

        return redirect()->route('admin.agents')
            ->with('success', 'Agent created successfully!');
    }
    public function users(Request $request)
    {
        $query = User::where('role', 'customer');

        // Search customer by name or email
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");

            });
        }

        // Get customers with pagination
        $users = $query->latest()->paginate(10);

        $totalUsers = User::where('role', 'customer')->count();

        return view('admin.users', compact(
            'users',
            'totalUsers'
        ));
    }
    // Show Admin Settings
    public function settings()
    {
        return view('admin.settings');
    }

    // Update Admin Profile and Password
    public function updateSettings(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email,' . auth()->id(),

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        $user->name = $request->name;
        $user->email = $request->email;

        // Update password only if entered
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.settings')
            ->with('success', 'Profile updated successfully!');
    }
}