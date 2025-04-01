<?php

namespace Database\Seeders;

use App\Models\Header;
use App\Models\HeaderLink;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HeaderLinksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $header_id = Header::first()->id;
        $links = array(
            [
                'header_id' => $header_id,
                'title' => 'Home',
                'link' => '/',
            ],
            [
                'header_id' => $header_id,
                'title' => 'Contact',
                'link' => '/contact-us',
            ],
            [
                'header_id' => $header_id,
                'title' => 'About',
                'link' => '/about-us',
            ],
            [
                'header_id' => $header_id,
                'title' => 'Sign Up',
                'link' => '/login',
            ],
        );

        HeaderLink::insert($links);
    }
}
