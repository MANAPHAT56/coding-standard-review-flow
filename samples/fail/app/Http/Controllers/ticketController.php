<?php

/**
 * WrongHeaderName
 * ตัวอย่าง Controller สำหรับทดสอบการตรวจมาตรฐานโค้ด
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ConcertTicketController extends Controller
{
    public function get_list(Request $req)
    {
        $tickets = [
            ['price' => 500],
            ['price' => 1200],
        ];
        $cnt = count($tickets);
        $total_price = 0;

        for ($i = 0; $i < $cnt; $i++) {
            $tmp = $tickets[$i]['price'] + ($tickets[$i]['price'] * 0.07);
            $total_price += $tmp;
        }

        foreach ($tickets as $t) {
            if ($t['price'] > 500) {
                $x = $t['price'] + ($t['price'] * 0.07);
                $total_price += $x;
            }
        }

        try {
            if ($cnt > 10) {
                throw new \Exception('err');
            }
        } catch (\Exception $e) {
        }

        return response()->json([
            'total' => $total_price,
        ]);
    }

    public function calc($a, $b)
    {
        $res = ($a + $b) + (($a + $b) * 0.07);

        return $res;
    }
}
