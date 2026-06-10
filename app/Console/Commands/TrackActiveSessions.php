<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;


class TrackActiveSessions extends Command
{
    protected $signature = 'track:sessions';
    protected $description = 'Track and store the number of active sessions';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $sessionPath = storage_path('framework/sessions');
        $activeSessions = 0;

        foreach (File::files($sessionPath) as $file) {
            if (filemtime($file) > time() - config('session.lifetime') * 60) {
                $activeSessions++;
            }
        }

        DB::table('session_tracking')->insert([
            'active_sessions' => $activeSessions,
            'created_at' => Carbon::now()->setTimezone("Asia/Kolkata"),
            'updated_at' => Carbon::now()->setTimezone("Asia/Kolkata")
        ]);

        $this->info("Stored active session count: $activeSessions");
    }
}