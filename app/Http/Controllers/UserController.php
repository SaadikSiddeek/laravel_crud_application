<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function loadAllUsers()
    {
        $all_users = DB::table('users')->get();
        return view('users', compact('all_users'));
    }

    public function loadAddUserForm()
    {
        return view('add-user');
    }

    public function AddUser(Request $request)
    {

        //Validations
        $request->validate([
            'full_name' => 'required|string',
            'email' => 'required|email|unique:users',
            'phone_number' => 'required|integer',
            'password' => 'required|confirmed|min:4|max:8',
        ]);

        try {

            $all_users =  DB::table('users');

            $all_users->insert([

                'name' => $request->full_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'password' => Hash::make($request->password),
                'created_at' => now(),
                'updated_at' => now(),

            ]);

            return redirect('/users')->with('success', 'User Added Successfully');
        } catch (\Exception $e) {

            return redirect('/add/user')->with('fail', $e->getMessage());
        }
    }

    public function EditUser(Request $request)
    {

        try {

            DB::table('users')
                ->where('id', $request->user_id)
                ->update([
                    'name' => $request->full_name,
                    'email' => $request->email,
                    'phone_number' => $request->phone_number,
                    'updated_at' => now(),
                ]);

            return redirect('/users')->with('success', 'User Updated Successfully');
        } catch (\Exception $e) {

            return redirect('/edit/user')->with('fail', $e->getMessage());
        }
    }

    public function loadEditForm($id)
    {

        $all_users =  DB::table('users');

        $user = $all_users->find($id);

        return view('edit-user', compact('user'));
    }

    public function deleteUser($id)
    {
        try {

            $all_users =  DB::table('users');

            $all_users->where('id', $id)->delete();
            return redirect('/users')->with('success', 'User Deleted Successfully');
        } catch (\Exception $e) {
            return redirect('/users')->with('fail', $e->getMessage());
        }
    }
}
