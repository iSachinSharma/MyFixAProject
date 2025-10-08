<?php

namespace App\Http\Controllers\Seller\Auth;

use App\Http\Controllers\Controller;
use App\Model\SellerEmployee;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\CPU\Helpers;
use function App\CPU\translate;

class SellerEmployeeLoginController extends Controller
{
    public function captcha(Request $request, $tmp)
    {
        $phrase = new \Gregwar\Captcha\PhraseBuilder;
        $code = $phrase->build(4);
        $builder = new \Gregwar\Captcha\CaptchaBuilder($code, $phrase);
        $builder->setBackgroundColor(220, 210, 230);
        $builder->setMaxAngle(25);
        $builder->setMaxBehindLines(0);
        $builder->setMaxFrontLines(0);
        $builder->build($width = 100, $height = 40, $font = null);
        $phrase = $builder->getPhrase();

        $session_id = $request->captcha_session_id ?? 'default_captcha_code';
        
        if(Session::has($session_id)) {
            Session::forget($session_id);
        }
        Session::put($session_id, $phrase);
        header("Cache-Control: no-cache, must-revalidate");
        header("Content-Type:image/jpeg");
        $builder->output();
    }

    public function login()
    {
        return view('seller-views.auth.employee-login');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        //recaptcha validation
        $recaptcha = Helpers::get_business_settings('recaptcha');
        if (isset($recaptcha) && $recaptcha['status'] == 1) {
            try {
                $request->validate([
                    'g-recaptcha-response' => [
                        function ($attribute, $value, $fail) {
                            $secret_key = Helpers::get_business_settings('recaptcha')['secret_key'];
                            $response = $value;
                            $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . $secret_key . '&response=' . $response;
                            $response = \file_get_contents($url);
                            $response = json_decode($response);
                            if (!$response->success) {
                                $fail(\App\CPU\translate('ReCAPTCHA Failed'));
                            }
                        },
                    ],
                ]);
            } catch (\Exception $exception) {
            }
        } else {
            if (strtolower($request->default_captcha_value) != strtolower(Session('default_captcha_code'))) {
                Session::forget('default_captcha_code');
                Toastr::error(translate('Captcha Failed'));
                return back();
            }
        }

        $employee = SellerEmployee::where('email', $request->email)->first();

        if (!$employee) {
            Toastr::error(translate('credentials_does_not_match'));
            return back();
        }

        if ($employee->status != 1) {
            Toastr::error(translate('you_are_blocked_contact_with_admin'));
            return back();
        }

        // Debug: Check if password matches
        if (!Hash::check($request->password, $employee->password)) {
            Toastr::error(translate('credentials_does_not_match'));
            return back();
        }

        // Cross-guard: logout seller if logged in, then login employee
        if (Auth::guard('seller')->check()) {
            Auth::guard('seller')->logout();
        }

        // Manual login since attempt might not work
        Auth::guard('seller_employee')->login($employee, $request->remember);
        
        return redirect()->route('seller.dashboard.index');
    }

    public function logout()
    {
        Auth::guard('seller_employee')->logout();
        Toastr::success(translate('logged_out_successfully'));
        return redirect()->route('seller.auth.employee.login');
    }
}
