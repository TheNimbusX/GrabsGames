<?php

namespace App\Support;

/**
 * Tells server networks from the ones people have at home, at work and on the phone. Most visits from a data centre
 * are bots that pretend to be a browser; the rest are people behind a VPN (see Visit::scopePeople).
 */
class DataCentre
{
    /**
     * Big ones whose name does not give them away. Cloudflare (13335), Akamai (36183) and Fastly (54113) are left
     * out on purpose: iPhones with iCloud Private Relay come from there.
     */
    private const NETWORKS = [
        16509, 14618, 8987, // Amazon
        15169, 396982, // Google
        8075, // Microsoft
        31898, // Oracle
        45102, 37963, // Alibaba
        45090, 132203, // Tencent
        136907, // Huawei Cloud
        396986, 138699, // ByteDance
        32934, // Meta
        16276, // OVH
        12876, // Scaleway
        24940, 213230, // Hetzner
        14061, // DigitalOcean
        63949, // Linode
        20473, // Vultr
        51167, 40021, // Contabo
        9009, // M247
        8560, // IONOS
        197540, // netcup
        12586, // GHOSTnet
        202425, // IP Volume
        60781, 28753, 30633, 7203, 59253, 395954, // Leaseweb
        49505, 50340, // Selectel
        9123, // Timeweb
        197695, // REG.RU
        198610, // Beget
        13238, // Yandex
        53667, // FranTech
        8100, // QuadraNet
        140577, // Ahrefs
        209366, // Semrush
        398324, 398705, 398722, // Censys
    ];

    private const NAMES = '~\bhost|hosting|hoster|servers?\b|\bv[pd]s\b|cloud(?!flare|mosa)|data ?cent(er|re)|datacamp|\bidc\b|coloc|leaseweb|rackspace~i';

    /** The name of the hosting company the address belongs to, null for an ordinary network. */
    public static function of(?string $ip): ?string
    {
        ['number' => $number, 'name' => $name] = Geo::network($ip);

        return $number && self::is($number, (string) $name) ? ($name ?: 'AS'.$number) : null;
    }

    public static function is(int $number, string $name): bool
    {
        return in_array($number, self::NETWORKS, true) || preg_match(self::NAMES, $name) === 1;
    }
}
