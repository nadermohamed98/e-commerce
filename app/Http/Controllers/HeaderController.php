<?php

namespace App\Http\Controllers;

use App\Models\Header;
use Illuminate\Http\Request;

class HeaderController extends Controller
{
    public function getHeader(){
        $header = Header::with('links')->first();
        $headerLinks = $header->links->toArray();
        $headerLinks = array_map(function($headerLink){
            return [
                'id' => $headerLink['id'],
                'title' => $headerLink['title'],
                'link' => $headerLink['link'],
            ];
        },$headerLinks);
        $coupon = $header->coupon;
        $headerData = array(
            'brand_name' => $header->brand_name,
            'supporting_menu_title' => $header->supporting_menu_title,
            'links' => $headerLinks,
            'coupon' => $coupon,
        );

        return response()->json([
            'status' => 200,
            'data' => $headerData,
        ]);
    }
}
