<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [

            [
                'name'=>'Mobile Legends',
                'publisher'=>'Moonton',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/9/90/Mobile_Legends_Bang_Bang.png',
                'status'=>1
            ],

            [
                'name'=>'PUBG Mobile',
                'publisher'=>'Tencent',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/4/44/PUBG_Mobile.jpg',
                'status'=>1
            ],

            [
                'name'=>'Free Fire',
                'publisher'=>'Garena',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/9/9c/Garena_Free_Fire.png',
                'status'=>1
            ],

            [
                'name'=>'Honor of Kings',
                'publisher'=>'Tencent',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/b/b8/Honor_of_Kings.jpg',
                'status'=>1
            ],

            [
                'name'=>'Arena Breakout',
                'publisher'=>'Tencent',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/f/f2/Arena_Breakout.jpg',
                'status'=>1
            ],

            [
                'name'=>'Genshin Impact',
                'publisher'=>'HoYoverse',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/5/5d/Genshin_Impact.png',
                'status'=>1
            ],

            [
                'name'=>'Honkai Star Rail',
                'publisher'=>'HoYoverse',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/2/28/Honkai_Star_Rail.png',
                'status'=>1
            ],

            [
                'name'=>'Blood Strike',
                'publisher'=>'NetEase',
                'image'=>'https://www.blood-strike.com/images/share.jpg',
                'status'=>1
            ],

            [
                'name'=>'FC Mobile',
                'publisher'=>'EA Sports',
                'image'=>'https://upload.wikimedia.org/wikipedia/en/e/e5/EA_Sports_FC_Mobile.png',
                'status'=>1
            ],

            [
                'name'=>'Delta Force',
                'publisher'=>'Tencent',
                'image'=>'https://deltaforce.garena.com/images/share.jpg',
                'status'=>1
            ],

        ];

        foreach($games as $game){

            Game::create($game);

        }
    }
}
