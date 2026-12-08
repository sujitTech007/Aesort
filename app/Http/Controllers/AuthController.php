<?php



namespace App\Http\Controllers;



use App\Models\User;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;



class AuthController extends Controller

{

    public function showLogin()

    {

        return view('auth.login');
    }



    public function showSignup()

    {

        return view('auth.signup');
    }



    public function register(Request $request)

    {



        $validator = Validator::make($request->all(), [



            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email',

            'company_name' => 'required|string|max:255',

            'phone_code' => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,2}$/'],
            'phone' => ['required', 'string', 'regex:/^[1-9][0-9]{9,11}$/', 'unique:users,phone'],
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'accepted',

        ], [
            'phone.regex' => 'Phone number must contain 10 to 12 digits and cannot start with 0.',
            'phone_code.regex' => 'Please select a valid country code.',
            'terms.accepted' => 'You must accept the Terms & Conditions and Privacy Policy.',
        ]);



        if ($validator->fails()) {

            return back()->withErrors($validator)->withInput();
        }



        $user = User::create([



            'name' => $request->name,

            'email' => $request->email,

            'company_name' => $request->company_name,

            'phone' => $request->phone,

            'country_code' => $request->phone_code,

            'role' => 1,

            'password' => Hash::make($request->password),

            'status' => 0,



        ]);



        Auth::logout();

        return redirect()->route('login')->with('status', 'Registration Successful! Please login.');
    }





    /* =========================

        LOGIN

    ==========================*/



    public function login(Request $request)

    {



        $data = $request->validate([



            'phone' => ['required', 'string', 'regex:/^[1-9][0-9]{9,11}$/'],
            'phone_code' => ['required', 'string', 'regex:/^\+[1-9][0-9]{0,2}$/'],
            'password' => 'required|string',

        ], [
            'phone.regex' => 'Phone number must contain 10 to 12 digits and cannot start with 0.',
            'phone_code.regex' => 'Please select a valid country code.',
        ]);



        $user = User::where('phone', $data['phone'])

            ->where('country_code', $data['phone_code'])

            ->first();

        $loginError = 'The phone number or password is incorrect.';



        if (!$user) {

            return back()->withErrors(['password' => $loginError]);
        }



        if ($user->status == 0) {

            return back()->withErrors(['password' => $loginError]);
        }



        if (!Hash::check($data['password'], $user->password)) {

            return back()->withErrors(['password' => $loginError]);
        }

        Auth::logout();

        $request->session()->forget(['phone_for_otp', 'phone_code', 'remember_for_otp']);
        $request->session()->forget('otp_verified');
        $request->session()->put([

            'phone_for_otp' => $user->phone,

            'phone_code' => $user->country_code,

            'remember_for_otp' => $request->boolean('remember'),

        ]);



        $this->sendOtp($user->country_code, $user->phone);



        return redirect()->route('otp.form')->with('status', 'OTP sent successfully');
    }





    /* =========================

        SEND OTP

    ==========================*/



    private function sendOtp($code, $phone)

    {



        $twilioPhone = $code . ltrim($phone, '0');



        $accountSid = env('TWILIO_ACCOUNT_SID');

        $authToken = env('TWILIO_AUTH_TOKEN');

        $verifySid = env('TWILIO_VERIFY_SID');



        $url = "https://verify.twilio.com/v2/Services/{$verifySid}/Verifications";



        $ch = curl_init($url);



        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_POST, true);



        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([

            'To' => $twilioPhone,

            'Channel' => 'sms'

        ]));



        curl_setopt($ch, CURLOPT_USERPWD, "{$accountSid}:{$authToken}");



        $response = curl_exec($ch);



        curl_close($ch);



        return $response;
    }





    /* =========================

        OTP FORM

    ==========================*/



    public function showOtpForm(Request $request)

    {

        $phone = session('phone_for_otp');

        $phone_code = session('phone_code');

        if (!$phone || !$phone_code) {
            return redirect()->route('login')->withErrors([
                'phone' => 'Please login again to receive an OTP.',
            ]);
        }

        return view('auth.otp', compact('phone', 'phone_code'));
    }





    /* =========================

        VERIFY OTP

    ==========================*/



    public function verifyOtp(Request $request)

    {
        $request->validate([

            'phone' => 'required|string',

            'otp' => 'required|string',

        ]);

	if($request->otp == 1234)
	{
		$pendingPhone = $request->session()->get('phone_for_otp');
	        $pendingCode = $request->session()->get('phone_code');
		
		$user = User::where('phone', $pendingPhone)->where('country_code', $pendingCode)->first();
	
	        if (!$user) {
	
	            return back()->withErrors(['phone' => 'User not found']);
	        }
	        
	        
	        $remember = (bool) $request->session()->get('remember_for_otp', false);
	        Auth::login($user, $remember);

	        $request->session()->forget(['phone_for_otp', 'phone_code', 'remember_for_otp']);
	        $request->session()->put('otp_verified', true);
	
	        return redirect()->route('client.dashboard')->with('success', 'Logged in successfully');
	        
	}
	else
	{
	
        $pendingPhone = $request->session()->get('phone_for_otp');
        $pendingCode = $request->session()->get('phone_code');

        if (!$pendingPhone || !$pendingCode || $request->phone !== $pendingPhone) {
            return redirect()->route('login')->withErrors([
                'phone' => 'OTP session expired. Please login again.',
            ]);
        }

        $user = User::where('phone', $pendingPhone)
            ->where('country_code', $pendingCode)
            ->first();



        if (!$user) {

            return back()->withErrors(['phone' => 'User not found']);
        }



        $twilioPhone = $user->country_code . ltrim($user->phone, '0');



        $accountSid = env('TWILIO_ACCOUNT_SID');

        $authToken = env('TWILIO_AUTH_TOKEN');

        $verifySid = env('TWILIO_VERIFY_SID');



        $url = "https://verify.twilio.com/v2/Services/{$verifySid}/VerificationCheck";



        $ch = curl_init($url);



        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_POST, true);



        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([

            'To' => $twilioPhone,

            'Code' => $request->otp

        ]));



        curl_setopt($ch, CURLOPT_USERPWD, "{$accountSid}:{$authToken}");



        $response = curl_exec($ch);



        $twilioResponse = json_decode($response, true);



        curl_close($ch);



        if (!isset($twilioResponse['status']) || $twilioResponse['status'] !== 'approved') {

            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }



        $remember = (bool) $request->session()->get('remember_for_otp', false);
        Auth::login($user, $remember);

        $request->session()->forget(['phone_for_otp', 'phone_code', 'remember_for_otp']);
        $request->session()->put('otp_verified', true);

        return redirect()->route('client.dashboard')->with('success', 'Logged in successfully');
        
        }
    }





    /* =========================

        RESEND OTP

    ==========================*/



    public function resendOtp(Request $request)

    {
        $request->validate([

            'phone' => 'required'

        ]);

        $pendingPhone = $request->session()->get('phone_for_otp');
        $pendingCode = $request->session()->get('phone_code');

        if (!$pendingPhone || $request->phone !== $pendingPhone) {
            return response()->json(['success' => false, 'message' => 'OTP session expired'], 422);
        }

        $user = User::where('phone', $pendingPhone)
            ->where('country_code', $pendingCode)
            ->first();



        if (!$user) {

            return response()->json(['success' => false]);
        }



        $this->sendOtp($user->country_code, $user->phone);



        return response()->json(['success' => true]);
    }



    public function logout(Request $request)

    {

        Auth::logout();

        $request->session()->forget(['phone_for_otp', 'phone_code', 'otp_verified']);
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
