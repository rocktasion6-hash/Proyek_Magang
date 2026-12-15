<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class InitialPasswordController extends Controller {
    public function show(Request $request) {
        return view('auth.initial-password');
    }
    public function store(Request $request) {
        $d=$request->validate(['current_password'=>['required','current_password'],'password'=>['required','string','min:8','max:72','confirmed','different:current_password']]);
        $request->user()->forceFill(['password'=>Hash::make($d['password']),'must_change_password'=>false])->save();
        $request->session()->regenerate();
        return redirect()->route('karyawan.dashboard');
    }
}
