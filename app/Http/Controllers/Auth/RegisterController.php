<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateAccountDefault;
use App\Models\Team;
use App\Models\User;
use App\Models\Company;
use App\Models\BankAccount;
use App\Providers\RouteServiceProvider;
use App\Providers\UserRouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Jobs\SendWelcomeEmail;
use App\Models\Package;
use App\Models\Subscription;
use Carbon\Carbon;
use Hashids\Hashids;
use App\Models\Industry;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = UserRouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        $industries = Industry::all();
        $listMonthly = [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];

        $packages = Package::where('status', 'active')->get();

        return view('auth.register', compact('industries', 'listMonthly','packages'));
    }
    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'company_name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // 'url' => ['required', 'string', 'min:4','max:20'],
            'agreement' => ['required'],
            'industry_id' => ['required'],
            'other_industry' => ['required_if:industry_id,Others'],
            'financial_end' => ['required'],
            // 'plan' => ['required'],
        ],
        [
            'name.required'          => 'The name is required.',
            'email.required'         => 'The email is required.',
            'email.email'            => 'Please enter a valid email address.',
            'email.unique'           => 'The email address is already taken.',
            'company_name.required'  => 'The company name is required.',
            'password.required'      => 'The password is required.',
            'password.min'           => 'The password must be at least :min characters.',
            'url.required'           => 'The URL/Subdomain is required.',
            'url.min'                => 'The URL/Subdomain must be at least :min characters.',
            'url.max'                => 'The URL/Subdomain may not be greater than :max characters.',
            'agreement.required'     => 'You must agree to the terms and conditions.',
            'industry_id.required'   => 'Please select an industry.',
            'other_industry.required_if'   => 'The other industry is required when industry is Others.',
            'financial_end.required'   => 'Please select an financial year end.',
            // 'plan.required'   => 'Please select an package plan.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        DB::beginTransaction();

        $team = Team::create([
            'name' => $data['company_name'],
        ]);

        $financial_start = Carbon::createFromFormat('F', $data['financial_end']);

        $company = Company::create([
            'name' => $data['company_name'],
            'team_id' => $team->id,
            'industry_id' => $data['industry_id'] !== 'Others' ? $data['industry_id'] : null,
            'industry_name' => $data['industry_id'] == 'Others' ? $data['other_industry'] : null,
            'financial_start' => $financial_start->addMonth()->format('F'),
            'financial_end' => $data['financial_end'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'team_id' => $team->id,
            'company_id' => $company->id,
        ]);

        $team->update([
            'owner_id' => $user->id,
        ]);
        
        $user->attachRoleUser();

        // Dispatch the job to generate account default
        GenerateAccountDefault::dispatch($team->id);

        $package = Package::where('status', 'active')->orderBy('price', 'desc')->first();

        // if ($data['type'] == 'yearly')
        // {
        //     $start_date = Carbon::now()->startOfDay();
        //     $end_date = $start_date->copy()->addYear()->endOfDay();
        // } else {
            $start_date = Carbon::now()->startOfDay();
            $end_date = $start_date->copy()->addMonth()->endOfDay();
        // }

        $subscription = Subscription::create([
            'start_date' => $start_date,
            'end_date' => $end_date,
            'user_id' => $user->id,
            'package_id' => $package->id,
            'company_id' => $user->company_id,
            'status' => 'active',
            'price' => 0,
            'package_type' => 'monthly',
            'status_payment' => 'paid',
        ]);

        // $start_date = Carbon::now()->startOfDay();
        // $end_date = $start_date->copy()->addYear()->startOfDay();

        // $subscription = Subscription::create([
        //     'start_date' => $start_date,
        //     'end_date' => $end_date,
        //     'user_id' => $user->id,
        //     'package_id' => $package->id,
        //     'company_id' => $user->company_id,
        //     'status' => 'pending',
        //     'price' => $package->annual_price,
        //     'package_type' => 'annually',
        //     'status_payment' => 'pending',
        // ]);

        $subscription->order_ref = $this->getHashidNo($subscription->id);
        $subscription->save();

        DB::commit();

        // Dispatch the job to send the welcome email
        SendWelcomeEmail::dispatch($user);

        return $user;
    }

    public function getHashidNo($order_id)
    {
        $hashids = new Hashids('Akaunsimple', 8, '123456789abcdefghijklmnopqrstuvwxyz');
        $ids = round(microtime(true) * 1000);
        $reference_no = $hashids->encode((int)$ids);

        $checking = Subscription::where('order_ref', $reference_no)->first();

        if ($checking) {
            return $this->getHashidNo($order_id);
        }

        return $reference_no;
    }
}