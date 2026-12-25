<?php

namespace App\Console\Commands;

use App\Support\Geo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use MaxMind\Db\Reader;
use Throwable;

/** Downloads the current DB-IP City Lite file. The old one keeps working until the new one has been checked. */
class GeoUpdate extends Command
{
    protected $signature = 'geo:update';

    protected $description = 'Refresh the local city database used by the visit statistics (DB-IP City Lite, monthly)';

    public function handle(): int
    {
        $target = Geo::path();
        @mkdir(dirname($target), 0755, true);
        $archive = $target.'.gz.part';
        $fresh = $target.'.part';

        try {
            // A new file appears on the 1st; on that day last month's may still be the latest.
            foreach ([now(), now()->subMonthNoOverflow()] as $month) {
                $url = 'https://download.db-ip.com/free/dbip-city-lite-'.$month->format('Y-m').'.mmdb.gz';
                $response = Http::timeout(600)->connectTimeout(20)->sink($archive)->get($url);
                if (! $response->successful()) {
                    $this->warn($response->status().' '.$url);

                    continue;
                }

                $this->unpack($archive, $fresh);
                $country = (new Reader($fresh))->get('8.8.8.8')['country']['iso_code'] ?? null;
                if ($country !== 'US') {
                    throw new \RuntimeException('The downloaded file does not look like a city database.');
                }
                rename($fresh, $target);
                Geo::forget();
                $this->info('Updated: '.basename($url).', '.round(filesize($target) / 1048576).' MB');

                return self::SUCCESS;
            }
        } catch (Throwable $e) {
            $this->error($e->getMessage());
        } finally {
            @unlink($archive);
            @unlink($fresh);
        }

        return self::FAILURE;
    }

    private function unpack(string $from, string $to): void
    {
        $in = gzopen($from, 'rb');
        $out = fopen($to, 'wb');
        while (! gzeof($in)) {
            fwrite($out, gzread($in, 1048576));
        }
        gzclose($in);
        fclose($out);
    }
}
