<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\UserOtpMail;
use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $data = User::find(Auth::user()->id);
        if (in_array($data->getOtp->otp_status, ['active', 'reset'])) {
            return redirect(route('auth.dashboard.index'));
        } else {
            return view('auth.passwords.otp');
        }
    }

    public function check(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:4|numeric',
        ]);

        $data = User::find(Auth::user()->id);
        if ($data) {
            if (Hash::check($request->otp, $data->getOtp->otp)) {
                UserOtp::where('user_id', $data->id)->update([
                    'otp_status' => 'active'
                ]);
                $data->update([
                    'email_verified_at' => now(),
                    'status'            => true,
                ]);
                return redirect(route('auth.dashboard.index'));
            } else {
                return redirect()->back()->with('failed', Lang::get('auth.otp'));
            }
        } else {
            return redirect()->back()->with('failed', Lang::get('auth.failed'));
        }
    }

    public function send()
    {
        $data = User::find(Auth::user()->id);
        if ($data) {
            $generateNumber = (rand(1000, 9999));

            $otp = UserOtp::where('user_id', $data->id)->first()->update([
                'otp'     => Hash::make($generateNumber),
            ]);

            $dataOtp = [
                'name'   => $data->name,
                'number' => $generateNumber,
            ];

            Mail::to($data->email)->send(new UserOtpMail($dataOtp));
            return redirect()->back()->with('success', Lang::get('passwords.otp'));
        } else {
            return redirect()->back()->with('failed', Lang::get('auth.failed'));
        }
    }
}
