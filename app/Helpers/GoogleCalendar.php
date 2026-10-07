<?php

namespace App\Helpers;

use App\Models\Appointment;
use App\Models\AppointmentAttende;
use App\Models\AvailabilitiesDay;
use App\Models\IntegrationAudit;
use App\Models\IntegrationParameter;
use App\Models\ResponseCode;
use App\Models\User;
use App\Models\UserAvailability;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GoogleCalendar
{
    public function getClient()
    {
        try {
            $exists = Storage::disk('google_calendar')->exists('/client_secret_calendar_admin.json');
            if ($exists) {
                $client = new \Google\Client();
                $client->setApplicationName('Mi Aplicación');
                $client->setAuthConfig(storage_path('app/google_calendar') . '/client_secret_calendar_admin.json');
                $scope = [
                    \Google\Service\Calendar::CALENDAR,
                    \Google\Service\PeopleService::USERINFO_PROFILE,
                    \Google\Service\Oauth2::USERINFO_EMAIL
                ];
                $client->setScopes($scope);
                $client->setAccessType('offline');
                $client->setPrompt('select_account consent');
                return $client;
            }
            $this->errorLog(__FUNCTION__, 'Archivo configuración OAuth de Google no existe.');
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
        }
        return ['status' => 500];
    }

    private function errorLog($nameFunction, $message)
    {
        Log::error("Error en la funcion:" . $nameFunction . " Mensaje:" . $message);
    }


    public function handleGoogleCallback(Request $request, \Google\Client $client, $emailUser)
    {
        try {
            $accessToken = $client->fetchAccessTokenWithAuthCode($request->code);
            $oauth2 = new \Google\Service\Oauth2($client);
            $userInfo = $oauth2->userinfo->get();
            $email = $userInfo->getEmail();

            if ($email != $emailUser) {
                return ['status' => 500, 'message' => 'El correo seleccionado no corresponde a la organización'];
            }
            $user = User::where('email', $emailUser)->first();
            if (!is_null($user)) {
                $url = $this->saveAvatar($user->id, $userInfo['picture']);
                $user->update([
                    // TODO: revisar calendar_id para calendarios diferentes
                    'calendar_id' => $userInfo['email'],
                    'google_id' => $userInfo['id'],
                    'avatar' => $url,
                    'google_token' => $accessToken
                ]);
                return ['status' => 200];
            }
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
        }
        return ['status' => 500];
    }

    public function getCalendar(\Google\Client $client)
    {
        try {
            $serviceCalendar = new \Google\Service\Calendar($client);
            $calendarList = $serviceCalendar->calendarList->listCalendarList();
            $calendars = [];
            foreach ($calendarList->getItems() as $calendar) {
                $calendars[] = [
                    'id' => $calendar->getId(),
                    'summary' => $calendar->getSummary()
                ];
            }
            return $calendars;
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
            return ['status' => 500];
        }
    }


    public function getInitConfig(\Google\Client $client, $emailUser)
    {
        $this->validateAuth($client, $emailUser);
        return [
            'calendars' => $this->getCalendar($client),
            'available_days' => AvailabilitiesDay::select('id', 'name')->get()->toArray()
        ];
    }


    public function validateAuth(\Google\Client $client, $emailUser)
    {
        $flag = 0;
//            $user = auth()->user();
        $user = User::where('email', $emailUser)->first();
        info($user);
        $bol = UserAvailability::where('user_id', $user->id)->get();
        try {
            if (!is_null($user->google_token)) {
                $googleToken = json_decode($user->google_token ?? '{}', true);
                if ($client->isAccessTokenExpired()) {
                    $client->setAccessToken($googleToken['refresh_token']);
                    $auxToken = $client->getAccessToken();
                    $newAuth = $client->fetchAccessTokenWithRefreshToken($auxToken['access_token']);
                    $user->update([
                        'google_token' => $newAuth
                    ]);
                }
            }
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
            if ($e->getCode() == 401) {
                $flag = 1;
            }
        }
        return [
            'redirect_url' => ($client->isAccessTokenExpired() || $flag)
                ? $client->createAuthUrl() : '',
            'is_verified' => !$client->isAccessTokenExpired(),
            'is_configured' => $bol->isNotEmpty()
        ];
    }

    public function events(User $user, \Google\Client $client)
    {
        $service = new \Google\Service\Calendar($client);
        $fields = 'summary,timeZone,items(id,creator,organizer,status,summary,description,start,end,attendees,hangoutLink,eventType)';
        $params = [
        //  'timeMin' => Carbon::now()->toISOString(),
            'timeMin' => Carbon::parse(now()->format('Y-m-d 00:00:00'))->toISOString(),
            'timeMax' => Carbon::parse(now()->format('Y-m-d 23:59:59'))->addDays(30)->toISOString(),
            'orderBy' => 'startTime',
            'singleEvents' => true,
            'timeZone' => $user->timezone,
            'fields' => $fields,
            'showDeleted' => true
        ];
        $events = $service->events->listEvents('primary', $params);
        $items = $events->items;
        $eventos = [];
        foreach ($items as $value) {
            $flag = false;
            $appointment = Appointment::where('calendar_id', $user['email'])
                // ->where('start_time', Carbon::parse($value['start']['dateTime'])->format('Y-m-d H:i:s'))
                // ->where('end_time', Carbon::parse($value['end']['dateTime'])->format('Y-m-d H:i:s'))
                ->where('code_id', $value['id'])->first();
            $startTime = gmdate('Y-m-d H:i:s', strtotime($value['start']['dateTime']));
            $endTime = gmdate('Y-m-d H:i:s', strtotime($value['end']['dateTime']));
            $data = [
                'start_time' => $startTime,
                'end_time' => $endTime,
                'appointment_timezone' => 'UTC',
                'duration' => Carbon::parse($value['start']['dateTime'])
                    ->diffInMinutes(Carbon::parse($value['end']['dateTime'])),
                'calendar_id' => $user['email'],
                'code_id' => $value['id'],
                'user_id' => $user['id'],
                'user_timezone' => $value['start']['timeZone'],
                'summary' => $value['summary'] ?? null,
                'description' => $value['description'] ?? null,
                'link' => $value['hangoutLink'] ?? null,
            ];
            if (is_null($appointment) && $value['status'] != 'cancelled') {
                $appointment = new Appointment($data);
                $appointment->save();
                $flag = true;
            } elseif (!is_null($appointment)) {
                if ($value['status'] == 'cancelled') {
                    $appointment->delete();
                } else {
                    $appointment->update($data);
                    $flag = true;
                }
            }
            $attendees = [];
            if ($flag) {
                foreach ($value['attendees'] as $attende) {
                    $newAttende = AppointmentAttende::where('appointment_id', $appointment->id)
                        ->where('email', $attende['email'])->first();
                    $data_participantes = [
                        'appointment_id' => $appointment->id,
                        'client_name' => $attende['displayName'] ?? '',
                        'email' => $attende['email'] ?? '',
                        'status' => $attende['responseStatus'] ?? '',
                        'organizer' => !is_null($attende['organizer']) ? $attende['organizer'] : false,
                    ];
                    if (is_null($newAttende)) {
                        $newAttende = new AppointmentAttende($data_participantes);
                        $newAttende->save();
                    } else {
                        $newAttende->update($data_participantes);
                    }
                    $attendees[] = $newAttende;
                }
            }
            $eventos[] = [
                'appointment' => $appointment,
                'attendees' => $attendees
            ];
        }
        return true;
    }


    public function createEventWithLink(\Google\Client $client, User $user, $params)
    {
        try {
            $service = new \Google\Service\Calendar($client);

            $unique = uniqid();

            $sTime = Carbon::parse($params['start_time']);
            $eTime = Carbon::parse($params['end_time']);

            // Crear evento con enlace de Google Meet
            $event = new \Google\Service\Calendar\Event([
                'summary' => $params['summary'],
                'description' => $params['reason'],
                'start' => [
                    'dateTime' => $sTime->format('Y-m-d\TH:i:s'),
                    'timeZone' => $user->timezone,
                ],
                'end' => [
                    'dateTime' => $eTime->format('Y-m-d\TH:i:s'),
                    'timeZone' => $user->timezone,
                ],
                'conferenceData' => [
                    'createRequest' => [
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet',
                        ],
                        'requestId' => $unique,
                    ],
                ],
                'attendees' => [
                    ['email' => $user->email],
                    ['email' => $params['correo_cliente']]
                ],
            ]);

            $calendarId = 'primary';
            $event = $service->events->insert($calendarId, $event, ['conferenceDataVersion' => 1]);
            return ['status' => 200, 'event' => $event];
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
            return ['status' => 500];
        }
    }

    public function saveAvatar($id, $url)
    {
        $avatar = $id . '.jpg';
        $get_content = file_get_contents($url);
        Storage::disk('avatar_google')->put($avatar, $get_content);
        return Storage::disk('avatar_google')->url($avatar);
    }

    public function createPushNotification(\Google\Client $client, User $user)
    {
        $service = new \Google\Service\Calendar($client);
        $channel = new \Google\Service\Calendar\Channel();
        $channel->setId($user->id);
        $channel->setType('web_hook');
        $channel->setAddress(url(route('webhook.google')));
//        $channel->setAddress('https://eb1b-2803-c600-5108-9345-1b2-d4e0-7395-2c2f.ngrok-free.app/api/google-calendar-webhook');
        try {
            $channel = $service->events->watch('primary', $channel);
            $user->update([
                'resource_id' => $channel['resourceId']
            ]);
            info(json_encode($channel));
            return ['status' => 200];
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
            return ['status' => 500];
        }
    }

    public function deletePushNotification(\Google\Client $client, User $user)
    {
        $service = new \Google\Service\Calendar($client);
        $channel = new \Google\Service\Calendar\Channel();
        $channel->setId($user->id);
        $channel->setResourceId($user->resource_id);
        try {
            $channel = $service->channels->stop($channel);
            return ['status' => 200];
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
            return ['status' => 500];
        }
    }
}
