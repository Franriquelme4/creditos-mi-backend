<?php

namespace App\Http\Controllers;

use App\Helpers\SendEmails;
use App\Http\Requests\Auth\LoginFormRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiGeneralResponser;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiGeneralResponser;

    /**
     * Create user
     *
     * @param  [string] name
     * @param  [string] email
     * @param  [string] password
     * @return [string] message
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|unique:users',
            'password' => 'required|string',
        ]);

        $user = new User([
            'name'  => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        if ($user->save()) {
            $tokenResult = $user->createToken('Personal Access Token', expiresAt: now()->addMinutes(config('sanctum.expiration')));
            $token = $tokenResult->plainTextToken;

            return response()->json([
                'message' => 'Successfully created user!',
                'access_token' => $token,
            ], 201);
        } else {
            return response()->json(['error' => 'Provide proper details']);
        }
    }

    /**
     * Login user and create token
     *
     * @param  [string] document
     * @param  [string] password
     * @param  [boolean] remember_me
     */

    public function login(LoginFormRequest $request)
    {
        $document = trim($request->document);

        // el username del usuario es su documento; se busca tambien en la persona asociada
        $user = User::where('username', $document)->first()
            ?? User::whereHas('person', fn ($query) => $query->where('document', $document))->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $expiresAt = $request->remember_me === true ? null : now()->addMinutes(config('sanctum.expiration'));
        $tokenResult = $user->createToken('Personal Access Token', expiresAt: $expiresAt);

        $token = $tokenResult->plainTextToken;

        return $this->successResponse(data: [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'token_expire' => $expiresAt !== null ? $expiresAt->diffInSeconds(now()) : null,
            'user_data' => new UserResource($user),
        ]);
    }

    /**
     * Get the authenticated User
     *
     * @return [json] user object
     */
    public function user(Request $request)
    {
        return $this->successResponse(new UserResource($request->user()));
    }

    /**
     * Logout user (Revoke the token)
     *
     * @return [string] message
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse([
            'message' => 'Successfully logged out'
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_confirmation, $user->password)) {
            return $this->errorResponse('Current password is incorrect');
        }

        $user->password = bcrypt($request->password);
        $user->save();


        return $this->successResponse([
            'message' => 'Password changed successfully'
        ]);
    }

    /*public function sendEmail(Request $request) {
        $appointmentModel = Appointment::find($request->id_appointment);
        (new SendEmails)->send('voucher_appointment_comercial', $appointmentModel, $appointmentModel->user->email, null);
        (new SendEmails)->send('voucher_appointment_client', $appointmentModel, $appointmentModel->client->email, null);
        return $this->successResponse(['message' => 'Mensaje enviado']);
    }*/
}
