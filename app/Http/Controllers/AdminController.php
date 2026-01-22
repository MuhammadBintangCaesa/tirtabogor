<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->email !== 'danyadhi4149@gmail.com') {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalTransactions = Transaction::count();
        $pendingPayments = Transaction::where('status', 'pending')->count();
        $successfulPayments = Transaction::where('status', 'paid')->count();
        $totalRevenue = Transaction::where('status', 'paid')->sum('total_price');
        $recentTransactions = Transaction::with('details.destination')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTransactions',
            'pendingPayments',
            'successfulPayments',
            'totalRevenue',
            'recentTransactions'
        ));
    }

    public function transactions()
    {
        $transactions = Transaction::with('details.destination')
            ->latest()
            ->paginate(10);

        return view('admin.transactions', compact('transactions'));
    }

    public function searchTransactions(Request $request)
    {
        $email = $request->email;
        $transactions = Transaction::with('details.destination')
            ->where('email', 'like', "%{$email}%")
            ->latest()
            ->paginate(10);

        return view('admin.transactions', compact('transactions', 'email'));
    }

    public function facilities()
    {
        $facilities = \App\Destination::all();
        return view('admin.facilities', compact('facilities'));
    }

    public function users()
    {
        $users = \App\User::where('email', '!=', 'danyadhi4149@gmail.com')->get();
        return view('admin.users', compact('users'));
    }

    public function destroyUser($id)
    {
        $user = \App\User::findOrFail($id);
        if ($user->email === 'danyadhi4149@gmail.com') {
            return redirect()->back()->with('error', 'Cannot delete admin user.');
        }
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
