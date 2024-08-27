<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Deskripsi;
use App\Models\Galeri;
use App\Models\Kontak;
use Hash;
use Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $deskripsi = Deskripsi::all();
        $galeri = Galeri::all();
        $kontak = Kontak::all();

        return view('backend.content.dashboard', compact('deskripsi', 'galeri', 'kontak'));

    }
    public function profile(){
        $id = Auth::guard('user')->user()->id;
        $user = User::findOrFail($id);
        return view('backend.content.profile',compact('user'));


    }

    public function resetPassword(){{

    }
        return view('backend.content.resetPassword');

    }
    public function prosesResetPassword(Request $request){
        $this->validate($request,[
            'old_password'=>'required',
            'new_password'=>'required|min:8',
            'c_new_password'=>'required_with:new_password|same:new_password|min:8',
        ]);

        $old_password = $request->old_password;
        $new_password = $request->new_password;

        $id = Auth::guard('user')->user()->id;
        $user = User::findOrFail($id);

        if (Hash::check($old_password, $user->password)){
            $user->password = bcrypt($new_password);

            try {
                $user->save();
                return redirect(route('dashboard.resetPassword'))->with('pesan',['success','Selamat Anda Berhasil Ubah Password']);
            }catch (\Exception $e){
                return redirect(route('dashboard.resetPassword'))->with('pesan',['danger',' Anda Gagal Ubah Password']);

            }
        }else{
            return redirect(route('dashboard.resetPassword'))->with('pesan',['danger',' Password Lama Salah']);
        }


    }
}

