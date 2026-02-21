<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    public function userPage(){
        $users = User::all();
        return view('admin.users.user',compact('users'));
    }

    public function userEdit(User $user){
        return view('admin.users.userEdit',compact('user'));
    }


    public function UserUpdate(Request $request, User $user)
    {
        $requestData = $request->validate([
            'name' => 'required|string|min:2|max:255',

            'password' => 'required|string|min:2|max:255',

            'phone' => [
                'required',
                'regex:/^[0-9]{9}$/'
            ],

            'email' => [
                'required',
                'email',
                'unique:users,email,' . $user->id
            ],

            'role' => 'required|string|min:2|max:255',

            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);


        // eski rasm
        $imagePath = $user->image;


        // yangi rasm yuklansa
        if ($request->hasFile('image')) {

            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $imagePath = $request->file('image')->store('user_images', 'public');
        }


        // password hash
        $requestData['password'] = Hash::make($requestData['password']);

        // image ni qo‘shish
        $requestData['image'] = $imagePath;


        // update
        $user->update($requestData);


        return redirect()->route('admin.user.page')->with('success',"Foydalanuvchi tahrirlandi");
    }

    public function userDelete(User $user){
        $user->delete();

        return redirect()->back()->with('success',"Foydalanuvchi o'chirildi");
    }
}
