<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OfficerController extends Controller
{
    
    public function index()
    {
        $officers = User::whereRoleIs('tourismOfficer')->get();
        return view('portal.admin.officers.index', compact('officers'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'contact_no' => 'required', 'string',
            'municipality' => 'required', 'string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'contact_no' => $request->contact_no,
            // 'position' => $data['position'],
            'municipality' => $request->municipality,
        ]);

        $user->attachRole('2');

        return redirect()->route('officers')->with('message', 'Officer added successfully!');
    }

}
