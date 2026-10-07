<?php

namespace App\Console\Commands;

use App\Helpers\GoogleCalendar;
use App\Models\Appointment;
use App\Models\AppointmentAttende;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SyncCalendar extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync-calendar {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize the calendar of the agent(s) (if the email is sent, it only synchronizes said calendar)';

    /**
     * Execute the console command.
     */

    protected $client;

    public function handle()
    {
        $correo = null;
        $users = User::whereNotNull(['google_id', 'google_token', 'calendar_id'])->get();
        if ($this->argument('email') !== null) {
            $correo = mb_strtolower($this->argument('email'));
        }
        if (!is_null($correo)) {
            $user = $users->where('email', $correo)->first();
            $google = new GoogleCalendar();
            $this->client = $google->getClient();
            $returnValidate = $google->validateAuth($this->client, $correo);
            $events_del = Appointment::where('user_id', $user->id)->where('calendar_id', $user->email)->get();
            if ($returnValidate['is_verified']) {
                $events_del->map(function ($item) {
                    $item->delete();
                });
                $events = $google->events($user, $this->client);
//                foreach ($events as $value) {
//                    $startTime = gmdate('Y-m-d H:i:s', strtotime($value['start']['dateTime']));
//                    $endTime = gmdate('Y-m-d H:i:s', strtotime($value['end']['dateTime']));
//                    $data = [
//                        'start_time' => $startTime,
//                        'end_time' => $endTime,
//                        'appointment_timezone' => 'UTC',
//                        'duration' => Carbon::parse($value['start']['dateTime'])
//                            ->diffInMinutes(Carbon::parse($value['end']['dateTime'])),
//                        'calendar_id' => $user['email'],
//                        'code_id' => $value['id'],
//                        'user_id' => $user['id'],
//                        'user_timezone' => $value['start']['timeZone'],
//                        'summary' => $value['summary'] ?? null,
//                        'description' => $value['description'] ?? null,
//                        'link' => $value['hangoutLink'] ?? null,
//                    ];
//                    $appointment = new Appointment($data);
//                    $appointment->save();
//                    foreach ($value['attendees'] as $attende) {
//                        $newAttende = AppointmentAttende::where('appointment_id', $appointment->id)
//                            ->where('email', $attende['email'])->first();
//                        $data_participantes = [
//                            'appointment_id' => $appointment->id,
//                            'client_name' => $attende['displayName'] ?? '',
//                            'email' => $attende['email'] ?? '',
//                            'status' => $attende['responseStatus'] ?? '',
//                            'organizer' => !is_null($attende['organizer']) ? $attende['organizer'] : false,
//                        ];
//                        if (is_null($newAttende)) {
//                            $newAttende = new AppointmentAttende($data_participantes);
//                            $newAttende->save();
//                        } else {
//                            $newAttende->update($data_participantes);
//                        }
//                    }
//                }
            }
        } else {
            foreach ($users as $user) {
                $google = new GoogleCalendar();
                $this->client = $google->getClient();
                $this->validateAuth($user);
                $events_del = Appointment::where('user_id', $user->id)->where('calendar_id', $user->email)->get();
                $events_del->map(function ($item) {
                    $item->delete();
                });
                $events = $google->events($user, $this->client);
//                foreach ($events as $value) {
//                    $startTime = gmdate('Y-m-d H:i:s', strtotime($value['start']['dateTime']));
//                    $endTime = gmdate('Y-m-d H:i:s', strtotime($value['end']['dateTime']));
//                    $data = [
//                        'start_time' => $startTime,
//                        'end_time' => $endTime,
//                        'appointment_timezone' => 'UTC',
//                        'duration' => Carbon::parse($value['start']['dateTime'])
//                            ->diffInMinutes(Carbon::parse($value['end']['dateTime'])),
//                        'calendar_id' => $user['email'],
//                        'code_id' => $value['id'],
//                        'user_id' => $user['id'],
//                        'user_timezone' => $value['start']['timeZone'],
//                        'summary' => $value['summary'] ?? null,
//                        'description' => $value['description'] ?? null,
//                        'link' => $value['hangoutLink'] ?? null,
//                    ];
//                    $appointment = new Appointment($data);
//                    $appointment->save();
//                    foreach ($value['attendees'] as $attende) {
//                        $newAttende = AppointmentAttende::where('appointment_id', $appointment->id)
//                            ->where('email', $attende['email'])->first();
//                        $data_participantes = [
//                            'appointment_id' => $appointment->id,
//                            'client_name' => $attende['displayName'] ?? '',
//                            'email' => $attende['email'] ?? '',
//                            'status' => $attende['responseStatus'] ?? '',
//                            'organizer' => !is_null($attende['organizer']) ? $attende['organizer'] : false,
//                        ];
//                        if (is_null($newAttende)) {
//                            $newAttende = new AppointmentAttende($data_participantes);
//                            $newAttende->save();
//                        } else {
//                            $newAttende->update($data_participantes);
//                        }
//                    }
//                }
            }
        }
    }

    private function validateAuth($user)
    {
        if (!is_null($user->google_token)) {
            $googleToken = json_decode($user->google_token ?? '{}', true);
            if ($this->client->isAccessTokenExpired()) {
                $this->client->setAccessToken($googleToken['refresh_token']);
                $auxToken = $this->client->getAccessToken();
                $newAuth = $this->client->fetchAccessTokenWithRefreshToken($auxToken['access_token']);
                $user->update([
                    'google_token' => $newAuth
                ]);
            }
        }
    }
}
