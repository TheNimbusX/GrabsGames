<?php

namespace App\Console\Commands;

use App\Support\Geo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use MaxMind\Db\Reader;
use Throwable;

/** Downloads the current DB-IP City Lite and ASN Lite files. An old one keeps working until the new one has been checked. */
class GeoUpdate extends Command
{
    protected $signature = 'geo:update';

    protected $description = 'Refresh the local city and network databases used by the visit statistics (DB-IP Lite, monthly)';

    public function handle(): int
    {
        $city = $this->refresh('dbip-city-lite', Geo::path(), fn (array $row) => ($row['country']['iso_code'] ?? null) === 'US');
        $network = $this->refresh('dbip-asn-lite', Geo::networkPath(), fn (array $row) => ($row['autonomous_system_number'] ?? null) === 15169);

        return $city && $network ? self::SUCCESS : self::FAILURE;
    }

    /** @param  callable(array<string, mixed>): bool  $looksRight  checks the row of 8.8.8.8 (Google, US) */
    private function refresh(string $name, string $target, callable $looksRight): bool
    {
        @mkdir(dirname($target), 0755, true);
        $archive = $target.'.gz.part';
        $fresh = $target.'.part';

        try {
            // A new file appears on the 1st; on that day last month's may still be the latest.
            foreach ([now(), now()->subMonthNoOverflow()] as $month) {
                $url = 'https://download.db-ip.com/free/'.$name.'-'.$month->format('Y-m').'.mmdb.gz';
                $response = Http::timeout(600)->connectTimeout(20)->sink($archive)->get($url);
                if (! $response->successful()) {
                    $this->warn($response->status().' '.$url);

                    continue;
                }

                $this->unpack($archive, $fresh);
                if (! $looksRight((array) (new Reader($fresh))->get('8.8.8.8'))) {
                    throw new \RuntimeException("$name: the downloaded file does not look right.");
                }
                rename($fresh, $target);
                Geo::forget();
                $this->info('Updated: '.basename($url).', '.round(filesize($target) / 1048576).' MB');

                return true;
            }
        } catch (Throwable $e) {
            $this->error($e->getMessage());
        } finally {
            @unlink($archive);
            @unlink($fresh);
        }

        return false;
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
