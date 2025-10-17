<?php

namespace App\Actions\Fortify;

use App\Mail\UserOtpMail;
use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */
    public function create(array $input)
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'phone_number' => ['required', 'regex:/(0)[0-9]/', 'not_regex:/[a-z]/', 'min:9', Rule::unique(User::class),],
            'password'     => $this->passwordRules(),
        ])->validate();

        $member = User::create([
            'name'         => $input['name'],
            'email'        => $input['email'],
            'phone_number' => $input['phone_number'],
            'password'     => Hash::make($input['password']),
        ]);

        $generateNumber = (rand(1000, 9999));

        $otp = UserOtp::create([
            'user_id' => $member->id,
            'otp'     => Hash::make($generateNumber),
        ]);

        $data = [
            'name'   => $member->name,
            'number' => $generateNumber,
        ];

        $member->assignRole('Member');
        Mail::to($member->email)->send(new UserOtpMail($data));
        return $member;
    }
}
