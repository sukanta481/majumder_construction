<?php
/**
 * Draws a residential building at one of the five construction stages.
 * $stage 0-5, $levels 4-7 (ground included), $bays 3-5, $dusk = wide hero scene.
 */
function building_svg(int $stage, int $levels, int $bays, bool $dusk): string
{
    $w = $dusk ? 1800 : 1200;
    $h = $dusk ? 960 : 800;
    $c = $dusk
        ? ['wall' => '#A3968A', 'side' => '#544B45', 'slab' => '#C4B7A9', 'trim' => '#37312D', 'accent' => '#B14307', 'lit' => '#FFCB82', 'glass' => '#39414A', 'far' => '#4A3F3F', 'ground' => '#1C1A18', 'tree' => '#22271F', 'tree2' => '#323A2B', 'recess' => '#3A302A']
        : ['wall' => '#F0EBE3', 'side' => '#C2B8AC', 'slab' => '#FBF8F4', 'trim' => '#5A5550', 'accent' => '#CD4B03', 'lit' => '#AEBFC7', 'glass' => '#7F949F', 'far' => '#D3D8D8', 'ground' => '#A8A097', 'tree' => '#5F7355', 'tree2' => '#7C9070', 'recess' => '#8B8178'];
    $s = '';
    $r = function ($x, $y, $w, $h, $fill, $extra = '') use (&$s) {
        $s .= sprintf('<rect x="%.1f" y="%.1f" width="%.1f" height="%.1f" fill="%s" %s/>', $x, $y, $w, $h, $fill, $extra);
    };
    $line = function ($x1, $y1, $x2, $y2, $col, $sw, $extra = '') use (&$s) {
        $s .= sprintf('<path d="M%.1f %.1fL%.1f %.1f" stroke="%s" stroke-width="%s" %s/>', $x1, $y1, $x2, $y2, $col, $sw, $extra);
    };
    $tree = function ($x, $g, $k) use (&$s, $c) {
        $s .= sprintf('<g transform="translate(%.1f %.1f) scale(%.2f)"><path d="M-5 0L-2 -70H4L7 0Z" fill="#4A3B30"/>', $x, $g, $k);
        foreach ([[-34, -86, 36], [32, -82, 38], [0, -70, 34], [-16, -122, 38], [22, -126, 34]] as [$a, $b, $rad]) {
            $s .= "<circle cx='$a' cy='$b' r='$rad' fill='{$c['tree']}'/>";
        }
        foreach ([[-28, -98, 22], [14, -136, 24], [26, -92, 20]] as [$a, $b, $rad]) {
            $s .= "<circle cx='$a' cy='$b' r='$rad' fill='{$c['tree2']}'/>";
        }
        $s .= '</g>';
    };

    $sky = $dusk
        ? '<stop offset="0" stop-color="#1B2029"/><stop offset=".5" stop-color="#3B3438"/><stop offset=".84" stop-color="#8F5236"/><stop offset="1" stop-color="#C87A45"/>'
        : '<stop offset="0" stop-color="#DCE5E8"/><stop offset="1" stop-color="#F7F4F0"/>';
    $out = "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 $w $h\"><defs><linearGradient id=\"s\" x2=\"0\" y2=\"1\">$sky</linearGradient>"
        . '<pattern id="b" width="24" height="16" patternUnits="userSpaceOnUse"><rect width="24" height="16" fill="#B4603A"/><path d="M0 .75H24M0 8.75H24M6 0V8M18 8V16" stroke="#D3A084" stroke-width="1.5"/></pattern></defs>'
        . "<rect width=\"$w\" height=\"$h\" fill=\"url(#s)\"/>";

    $g = $dusk ? 842 : 690;
    $x0 = $dusk ? 880 : 235;
    $bw = ($dusk ? 660 : 600) / $bays;
    $fh = ($dusk ? 640 : 520) / $levels;
    $bwid = $bw * $bays;
    $top = $g - $fh * $levels;
    $depth = $dusk ? 250 : 220;
    $dx = $depth * .7;
    $dy = -$depth * .2;

    // Neighbouring buildings and ground
    foreach ([[0, 210, 150], [140, 130, 220], [250, 190, 120], [420, 150, 260], [560, 230, 170], [770, 160, 240], [900, 200, 190], [1080, 170, 280], [1230, 240, 180], [1440, 180, 260], [1590, 230, 200]] as [$x, $ww, $hh]) {
        if ($x < $w) {
            $r($x, $g - $hh, $ww, $hh, $c['far'], 'opacity=".75"');
            if ($dusk) {
                for ($k = 0; $k < 5; $k++) {
                    $r($x + 18 + ($k * 47) % max(20, $ww - 40), $g - $hh + 24 + ($k * 31) % max(20, $hh - 60), 9, 12, '#E7A765', 'opacity=".55"');
                }
            }
        }
    }
    $r(0, $g + $dy, $w, $h, $c['ground']);
    $r(0, $g + 34, $w, $h - $g, $dusk ? '#141210' : '#8F877E');
    $r(0, $g + 34, $w, 5, $dusk ? '#4A413A' : '#C9C2BA');
    $pole = fn($x, $y, $hh, $fill) => $r($x - 7, $y, 14, $hh, $fill);

    if ($stage <= 1) {
        $s .= sprintf('<path d="M%1$.1f %2$.1fV%3$.1fH%4$.1fV%2$.1fM%4$.1f %3$.1fl%5$.1f %6$.1fV%7$.1f" fill="none" stroke="#5A5550" stroke-width="2.5" stroke-dasharray="10 8"/>', $x0, $g, $top, $x0 + $bwid, $dx, $dy, $g);
        for ($i = 1; $i < $levels; $i++) {
            $line($x0, $g - $i * $fh, $x0 + $bwid, $g - $i * $fh, '#5A5550', 1.5, 'stroke-dasharray="4 8" opacity=".6"');
        }
        if ($stage === 1) {
            $r($x0 - 16, $g - 18, $bwid + $dx + 20, 30, '#9A948D');
            for ($b = 0; $b <= $bays; $b++) {
                $x = $x0 + $b * $bw;
                $pole($x, $g - 66, 50, '#8A847D');
                foreach ([-4, 0, 4] as $k) {
                    $line($x + $k, $g - 96, $x + $k, $g - 62, $c['accent'], 2);
                }
            }
        }
    } else {
        $finished = $stage >= 4;
        $frame = '#7B756E';
        // Side face
        $s .= sprintf('<g transform="matrix(.7 -.2 0 1 %.1f 0)">', $x0 + $bwid);
        if ($finished) {
            $r(0, $top - 22, $depth, $g - $top + 22, $c['side']);
        } elseif ($stage === 3) {
            $r(0, $top, $depth, $g - $top, 'url(#b)');
            $r(0, $top, $depth, $g - $top, '#1C1A18', 'opacity=".28"');
        } else {
            $r(0, $top, $depth, $g - $top, '#5A5550', 'opacity=".25"');
        }
        for ($i = 0; $i < $levels; $i++) {
            $y = $g - ($i + 1) * $fh;
            if ($stage >= 3 && $i > 0) {
                foreach ([.16, .58] as $n => $k) {
                    $lit = $stage === 5 && $dusk && ($i * 3 + $n) % 4 === 1;
                    $r($depth * $k, $y + $fh * .28, $depth * .25, $fh * .42, $finished ? ($lit ? $c['lit'] : $c['glass']) : '#39322D');
                }
            }
            $r(0, $y - 5, $depth, 11, $finished ? ($dusk ? '#6D625A' : '#D5CCC1') : $frame);
        }
        if (!$finished) {
            foreach ([0, $depth / 2, $depth - 7] as $x) {
                $r($x, $top, 12, $g - $top, '#8A847D');
            }
        }
        $s .= '</g>';

        if ($finished) {
            $r($x0, $top - 22, $bwid, $g - $top + 22, $c['wall']);
        } else {
            $r($x0, $top, $bwid, $g - $top, $stage === 2 ? '#F5F3F0' : '#4A433D', 'opacity=".5"');
        }
        for ($i = 0; $i < $levels; $i++) {
            $y = $g - ($i + 1) * $fh;
            for ($b = 0; $b < $bays; $b++) {
                $x = $x0 + $b * $bw;
                $balcony = $b % 2 === 1;
                if ($i === 0) {
                    if ($finished) {
                        $r($x, $y, $bw, $fh, $c['recess']);
                        if ($b === 1) {
                            $r($x + $bw * .2, $y + $fh * .2, $bw * .6, $fh * .8, $dusk ? $c['lit'] : $c['glass']);
                            $line($x + $bw * .5, $y + $fh * .2, $x + $bw * .5, $g, $c['trim'], 4);
                        }
                    }
                    continue;
                }
                if ($stage === 3) {
                    $r($x, $y, $bw, $fh, 'url(#b)');
                    $balcony
                        ? $r($x + $bw * .2, $y + $fh * .2, $bw * .6, $fh * .8, '#39322D')
                        : $r($x + $bw * .26, $y + $fh * .28, $bw * .48, $fh * .44, '#39322D');
                }
                if (!$finished) {
                    continue;
                }
                $lit = $stage === 5 && $dusk && ($i * 5 + $b * 3) % 7 < 4;
                $gl = $lit ? $c['lit'] : ($dusk ? $c['glass'] : $c['lit']);
                if ($balcony) {
                    $r($x + $bw * .07, $y + 6, $bw * .86, $fh - 6, $lit ? '#7A5436' : $c['recess']);
                    $r($x + $bw * .2, $y + $fh * .18, $bw * .6, $fh * .82, $gl);
                    foreach ([.2, .4, .6, .8] as $k) {
                        $line($x + $bw * $k, $y + $fh * .18, $x + $bw * $k, $y + $fh, $c['trim'], 3);
                    }
                    $r($x + $bw * .04, $y + $fh * .62, $bw * .92, 5, $c['trim']);
                    for ($k = $x + $bw * .06; $k < $x + $bw * .95; $k += 9) {
                        $line($k, $y + $fh * .62, $k, $y + $fh, $c['trim'], 2);
                    }
                    $r($x + $bw * .02, $y + $fh - 8, $bw * .96, 15, $c['slab']);
                    $r($x + $bw * .02, $y + $fh + 7, $bw * .96, 7, '#000000', 'opacity=".18"');
                } else {
                    $r($x + $bw * .2, $y + $fh * .2, $bw * .6, 7, $c['slab']);
                    $r($x + $bw * .22, $y + $fh * .2 + 7, $bw * .56, 7, '#000000', 'opacity=".2"');
                    $r($x + $bw * .25, $y + $fh * .28, $bw * .5, $fh * .46, $c['trim']);
                    $r($x + $bw * .25 + 4, $y + $fh * .28 + 4, $bw * .25 - 6, $fh * .46 - 8, $gl);
                    $r($x + $bw * .5 + 2, $y + $fh * .28 + 4, $bw * .25 - 6, $fh * .46 - 8, $gl);
                    $r($x + $bw * .23, $y + $fh * .74, $bw * .54, 5, $c['slab']);
                }
            }
            if ($finished) {
                $r($x0, $y - 2, $bwid, 4, $c['slab'], 'opacity=".8"');
            } else {
                $r($x0 - 8, $y - 6, $bwid + 16, 13, $frame);
            }
        }
        for ($b = 0; $b <= $bays; $b++) {
            $finished ? $r($x0 + $b * $bw - 8, $g - $fh, 16, $fh, $c['wall']) : $r($x0 + $b * $bw - 7, $top, 14, $g - $top, '#6C665F');
        }
        if ($finished) {
            $r($x0 + ($bays - 1) * $bw - 13, $top - 62, 26, $g - $top + 62, $c['accent']);
            $r($x0 - 8, $top - 28, $bwid + 16, 11, $c['slab']);
            $r($x0 + $bw * .4, $top - 92, $bw * .95, 64, $c['wall']);
            $r($x0 + $bw * .4 - 6, $top - 98, $bw * .95 + 12, 9, $c['slab']);
            $r($x0 + $bw * .7, $top - 80, $bw * .28, 52, $c['trim'], 'opacity=".5"');
        } else {
            for ($b = 0; $b <= $bays; $b++) {
                foreach ([-4, 0, 4] as $k) {
                    $line($x0 + $b * $bw + $k, $top - 34, $x0 + $b * $bw + $k, $top, '#A83C02', 2);
                }
            }
        }
        if ($stage < 5) {
            $sx = $stage === 4 ? $x0 + $bwid * .5 : $x0 - 24;
            $ex = $stage === 4 ? $x0 + $bwid + 14 : $x0 + $bwid * .5;
            for ($x = $sx; $x <= $ex; $x += 46) {
                $line($x, $top - 30, $x, $g + 4, '#7A5B35', 4);
            }
            for ($y = $g - 40; $y > $top - 30; $y -= $fh / 2) {
                $line($sx - 10, $y, $ex + 6, $y, '#93713F', 3.5);
            }
        }
        if ($stage === 5) {
            $r($x0 - 190, $g - 40, 180, 40, $c['side']);
            $r($x0 - 194, $g - 45, 188, 7, $c['slab']);
            $tree($x0 - 120, $g, $dusk ? 1.25 : 1.05);
            $tree($x0 + $bwid + $dx + 60, $g + 6, $dusk ? 1.5 : 1.15);
        }
    }
    if (!$dusk) {
        for ($i = 0; $i <= $levels; $i++) {
            $y = $g - $i * $fh;
            $line($x0 - 92, $y, $x0 - 44, $y, '#5A5550', 1.5, 'opacity=".7"');
            $s .= sprintf('<circle cx="%.1f" cy="%.1f" r="4" fill="#CD4B03"/><text x="%.1f" y="%.1f" font-family="sans-serif" font-size="17" text-anchor="end" fill="#5A5550">%s</text>', $x0 - 92, $y, $x0 - 106, $y + 6, $i === 0 ? 'G' : ($i === $levels ? 'Roof' : $i));
        }
        $line($x0 - 92, $g, $x0 - 92, $top, '#5A5550', 1, 'opacity=".5"');
    }
    return $out . $s . '</svg>';
}
