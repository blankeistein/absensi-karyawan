<?php

namespace App\Console\Commands;

use App\Models\EventKalender;
use App\Models\MappingShift;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class TelegramMessage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'telegram:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ngirim pesan ke ai';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $token = env("TOKEN_BOT_TELE", "7362777104:AAFev_DikcVDuQpO0snA9rK40vyzTp4ZXQg");
        Http::post("https://api.telegram.org/bot$token/sendMessage", [
            'chat_id' => env("TELE_CHAT_ID", "6021232599"),
            'text' => "Hello from Command"
        ]);
        echo "Haha";
        echo $token;
    }
}
