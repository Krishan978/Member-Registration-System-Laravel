<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{

     public function index()
    {
        $members = User::all(); // get all enrolled members
        return view('welcome', compact('members'));
    }

    public function submit(Request $request)
    {
        $request->validate([
        'name'    => 'required|string|max:100',
        'nic'     => 'required|string|max:12|unique:users,nic',
        'tel'     => 'required|string|min:10|unique:users,tel',
        'gender'  => 'required',
        'address' => 'required|string|max:255',
        ], 
    [
        'nic.unique' => 'This NIC is already registered.',
        'tel.unique' => 'This telephone number is already registered.',
    ]);

    User::create($request->only([
        'name', 'nic', 'tel', 'gender', 'address'
    ]));

    return redirect()->back()->with('success', 'Member added successfully!');
    }

    public function printMembers()
    {
        $members = User::all();
        $pdf = Pdf::loadView('members-pdf', compact('members'));
        // stream() opens in browser (new tab), NOT download
        return $pdf->stream('enrolled-members.pdf');
    }

    public function edit($id)
    {
        $member = User::findOrFail($id);
        return view('edit-member', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'name'    => 'required|string|max:100',
        'nic'     => 'required|string|max:10|unique:users,nic',
        'tel'     => 'required|string|min:10|unique:users,tel',
        'gender'  => 'required',
        'address' => 'required|string|max:100',
        ], 
    [
        'nic.unique' => 'This NIC is already registered.',
        'tel.unique' => 'This telephone number is already registered.',
    ]);

        $member = User::findOrFail($id);
        $member->update($request->all());

        return redirect('/')->with('success', 'Member updated successfully!');
    }

    // ✅ DELETE
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect('/')->with('success', 'Member deleted successfully!');
    }
}

