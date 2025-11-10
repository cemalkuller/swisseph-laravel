<?php

namespace CemalKuller\Swisseph\Services;

use Carbon\Carbon;

class SwissephService
{
    public function planets($datetime, $lat, $lng)
    {
        $dt = Carbon::parse($datetime);
        $cmd = sprintf(
            '"%s" -b%s -ut%d:%02d -p -geopos %f,%f -fPLBRS',
            config('swisseph.swetest'),
            $dt->format('d.m.Y'),
            $dt->hour,
            $dt->minute,
            $lat,
            $lng
        );
        $output = shell_exec($cmd);
        $lines = array_filter(array_map('trim', explode("\n", trim($output))));
        // Translate planet names TR
        $map = [
            'Sun'=>'Güneş','Moon'=>'Ay','Mercury'=>'Merkür','Venus'=>'Venüs','Mars'=>'Mars',
            'Jupiter'=>'Jüpiter','Saturn'=>'Satürn','Uranus'=>'Uranüs','Neptune'=>'Neptün','Pluto'=>'Plüton'
        ];
        $res=[];
        foreach($lines as $line){
            $parts=preg_split('/\s+/', $line);
            if(count($parts)>=2){
                $name = $parts[0];
                $angle = $parts[1];
                $nameTR = $map[$name] ?? $name;
                $res[]=['name'=>$nameTR,'lng'=>$angle];
            }
        }
        return $res;
    }
}
