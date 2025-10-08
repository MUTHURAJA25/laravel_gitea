<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Notifications\ThanksNotification;
use App\Notifications\RegisterNotification;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default, this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|object
     */
    public function showRegistrationForm()
    {
        $metaTags = $this->getMetaTags('login');

        return view('auth.register', compact('metaTags'));
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data): \Illuminate\Contracts\Validation\Validator
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'min:3', 'max:25'],
            'email' => ['required', 'string', 'email', 'max:25', 'unique:users'],
            'phone_number' => ['required', 'numeric', 'digits:10'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * @param array $request
     * @return Authenticatable
     * @throws ValidationException
     */
    public function create(array $request)
    {
        $this->validator($request)->validate();

        $recipient = config('mail.from.address');
        $cc = config('mail.cc.address');

        $thanksData = ['message' => 'Thank you for signing up for Payvance! Your account has been successfully created'];

        if ($user = User::create($request)) {
            Mail::to([$recipient])->cc($cc)->send(new RegisterNotification($request));
            Mail::to([$request['email']])->send(new ThanksNotification($thanksData));
        }

        return $user;
    }
}
