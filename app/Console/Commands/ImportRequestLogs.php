<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportRequestLogs extends Command
{
    protected $signature = 'logs:import-requests';
    protected $description = 'Import request logs from req_log.log into database';

    public function handle()
    {
        $path = storage_path('logs/req_log.log');

        if (!file_exists($path)) {
            $this->info('Log file not found!');
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (empty($lines)) {
            $this->info('No log entries to import.');
            return;
        }

        $insertData = [];
        foreach ($lines as $line) {
            try {
                // Remove Laravel log prefix (everything before first { )
                $jsonPos = strpos($line, '{');
                if ($jsonPos === false)
                    continue;

                $jsonLine = substr($line, $jsonPos);
                $data = json_decode($jsonLine, true);
                if (!$data)
                    continue;

                // Optional: Geo/IP Lookup
                $geo = @file_get_contents("http://ip-api.com/json/{$data['ip']}");
                $geo = $geo ? json_decode($geo, true) : [];

                $insertData[] = [
                    'user_id' => $data['user_id'] ?? null,
                    'ip' => $data['ip'] ?? null,
                    'user_agent' => $data['user_agent'] ?? null,
                    'url' => $data['url'] ?? null,
                    'method' => $data['method'] ?? null,
                    'country' => $geo['country'] ?? null,
                    'region' => $geo['regionName'] ?? null,
                    'city' => $geo['city'] ?? null,
                    'lat' => $geo['lat'] ?? null,
                    'lon' => $geo['lon'] ?? null,
                    'isp' => $geo['isp'] ?? null,
                    'created_at' => $data['time'] ?? now(),
                    'updated_at' => now(),
                ];

            } catch (\Exception $e) {
                Log::error('Failed to parse or insert log line', [
                    'line' => $line,
                    'error' => $e->getMessage()
                ]);
            }
        }

        if (!empty($insertData)) {
            try {
                $this->info('Log file not found!');
                // Bulk insert for performance
                DB::table('request_logs')->insert($insertData);
            } catch (\Exception $e) {
                Log::error('Failed to bulk insert request logs', [
                    'error' => $e->getMessage()
                ]);
            }
        }



        $this->info(count($insertData) . ' request logs imported successfully!');
        // Clear log file after import
        file_put_contents($path, '');
    }
}
