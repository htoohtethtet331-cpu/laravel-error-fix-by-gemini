<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Get search term from request
        $search = $request->get('search');

        // Query users with optional search
        $query = User::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        // Paginate results (10 per page)
        $users = $query->paginate(10);

        // Return view with data
    return view('users.index', compact('users', 'search'));
    }
}

