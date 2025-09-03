<?php

namespace App\Domains\Auth\Http\Requests;

use App\Domains\Auth\Models\User\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class EmailVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        /** @var string $routeId */
        $routeId = $this->route('id');

        /** @var string $currentUserKey */
        $currentUserKey = strval($this->currentUser()->getKey());

        /** @var string $routeHash */
        $routeHash = $this->route('hash');

        if (! hash_equals($routeId, $currentUserKey)) {
            return false;
        }

        if (! hash_equals($routeHash,
            sha1($this->currentUser()->getEmailForVerification()))) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            //
        ];
    }

    /**
     * Fulfill the email verification request.
     *
     * @return void
     */
    public function fulfill()
    {
        if (! $this->currentUser()->hasVerifiedEmail()) {
            $this->currentUser()->markEmailAsVerified();

            event(new Verified($this->currentUser()));
        }
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return \Illuminate\Validation\Validator
     */
    public function withValidator($validator): Validator
    {
        return $validator;
    }

    /**
     * Get Current User
     *
     * @return \App\Domains\Auth\Models\User\User
     */
    public function currentUser(): User
    {
        /** @var User $user */
        $user = User::find($this->route('id'));

        return $user;
    }
}
