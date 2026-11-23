<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PracticeRegistrationRequest;
use App\Http\Requests\Auth\SpecialistRegistrationRequest;
use App\Models\PracticeProfile;
use App\Models\SpecialistCertificate;
use App\Models\SpecialistProfile;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewUserRegistered;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function practieRegistration(PracticeRegistrationRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try{
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'status' => 1,
                'approve' => 0,
                'password' => Hash::make($request->password),
            ]);

            if($user){
                PracticeProfile::create([
                    'user_id' => $user->id,
                    'company_name' => $request->company_name,
                    'address' => $request->address,
                    'city' => $request->city,
                    'postal_code' => $request->postcode,
                    'country' => $request->country,
                    'uid' => $request->uid,
                    'website' => $request->website,
                ]);
            }

            $user->assignRole('practice');
            DB::commit();

            event(new Registered($user));
            $superadmins = User::role('super admin', 'admin')->where('status', 1)->get();
            if(count($superadmins)){
                Notification::send($superadmins, new NewUserRegistered($user));
            }

            // Notification::route('mail', 'hafij@test.com')
            //     ->notify(new NewUserRegistered($user)); // admin email

        }catch(Exception $e){
            DB::rollBack();
            throw ValidationException::withMessages([
                'email' => __('Registration failed. Please try again later.'),
            ]);
        }


        return back(303);
    }

    public function specialistRegistration(SpecialistRegistrationRequest $request): RedirectResponse
    {

        DB::beginTransaction();
        try{
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'status' => 1,
                'approve' => 0,
                'password' => Hash::make($request->password),
            ]);

            if($user){
                $sp_profile = SpecialistProfile::create([
                    'user_id' => $user->id,
                    'address' => $request->address,
                    'city' => $request->city,
                    'postal_code' => $request->postcode,
                    'country' => $request->country,
                    'birth_date' => Carbon::createFromFormat('d.m.Y', $request->date_of_birth),
                    'functions' => $request->functions,
                    'note' => $request->note,
                ]);

                if ($request->hasFile('certificates')) {
                    foreach ($request->file('certificates') as $file) {

                        $path = $file->store("specialist/certificates", 'public');

                        SpecialistCertificate::create([
                            'specialist_profile_id' => $sp_profile->id,
                            'certificate_name'      => '',
                            'certificate_path'      => $path,
                        ]);
                    }
                }
            }

            $user->assignRole('specialist');
            DB::commit();
            event(new Registered($user));
            $superadmins = User::role('super admin', 'admin')->where('status', 1)->get();
            if(count($superadmins)){
                Notification::send($superadmins, new NewUserRegistered($user));
            }

        }catch(Exception $e){
            DB::rollBack();
            throw ValidationException::withMessages([
                'email' => __('Registration failed. Please try again later.'),
            ]);
        }


        return back(303);
    }
}
