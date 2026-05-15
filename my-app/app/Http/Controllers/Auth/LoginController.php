<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $staff = Staff::where('email', $request->email)->first();

        if ($staff && Hash::check($request->password, $staff->password)) {
            Auth::guard('staff')->login($staff);

            $branch = $staff->branch;

            switch ($staff->role) {
                case 'Admin':
                    return redirect()->route('admin.dashboard');
                case 'Cashier':
                    return redirect()->route('cashier.page')->with('branch', $branch);
                case 'Inventory Manager':
                    return redirect()->route('inv.view');
            }
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('staff')->logout();

        $request->session()->invalidate();
        
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

