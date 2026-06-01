<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            [
                'title' => 'Bank FD',
                'slug' => 'bank-fd',
                'meta_title' => 'Bank FD',
                'icon' => 'flaticon-report',
                'meta_description' => 'Our Bank FD services help you earn secure and predictable returns while protecting your investments with complete reliability and convenience.',
                'short_description' => 'Our Bank FD services help you earn secure and predictable returns while protecting your investments with complete reliability and convenience.',
                'content' => ' <h2>Mutual Funds</h2>
                        <p>
                            A mutual fund is a pool of money managed by a professional Fund Manager. It is a trust that collects money from a number of investors who share a common investment objective and invests the same in equities, bonds, money market instruments and/or other securities.
                            </p>
                        <h4>Challenge:</h4>
                        <p>
                            On on produce colonel pointed. Just four sold need over how any. In to september suspicion determine he prevailed admitting. On adapted an as affixed limited on. Giving cousin warmly things no spring mr be abroad. Relation breeding be as repeated strictly followed margaret. One gravity son brought shyness waiting regular led ham. 
                        </p>',
                'show_home' => 1,
                'status' => 1,
            ],

        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}