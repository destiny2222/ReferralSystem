<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ReferralUsage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function home()
    {
        $totalUsers = User::count(); 
        $totalReferrals = ReferralUsage::count();
        return view('admin.index', [
            'total_users' => $totalUsers, 
            'total_referrals' => $totalReferrals,
        ]);
    }



     public function profile(){
        $admin = Admin::where('id', 1)->first();
        return view('admin.profile', compact('admin'));
    }

    public function update(Request $request, $id){
        try{
            $admin = Admin::findOrFail($id);
            $admin->update([
                // 'image'=>$image_file ?? $users->image,
                'name'=> $request->name,
                'email'=> $request->email,
                'phone'=> $request->phone,
            ]);
            return back()->with('success', 'Profile Updated Successfully');
        }catch(\Exception $exception){
            Log::error($exception->getMessage());
            return back()->with('error', 'Error! Profile Update Failed');
        }
    }

    public function validatepassword(Request  $request){
        $request->validate([
            'current_password'=>['required', 'string'],
            'new_password'=>['required', 'string'],
        ]);
        # check for current password match
        $adminpassword = Admin::where('id', 1)->first();
        if (password_verify($request->current_password, $adminpassword->password)) {
            if ($request->new_password == $request->Confirm_password) {
                session(['new_password'=> $request->new_password]);
                $adminpassword->update([
                    'password'=>Hash::make(session('new_password'))
                ]);
                return redirect(route('admin.profile-page'))->with('success', 'Password Change Successful');
            } else{
                return back()->with('error', 'Error! Password Mismatch');
            } 
        }else{
            return back()->with('error',  'Error! The password does not match the current password?');
        }
    }
}
