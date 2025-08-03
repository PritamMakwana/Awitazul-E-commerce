<?php

namespace Database\Seeders;
use App\Models\User;

use Illuminate\Database\Seeder;

class UsersTableDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {   
        User::create([
            'name' => 'admin',
            'role_id' => 1,
            'email' => 'admin@codehunger.in',
            'password' => bcrypt('admin@1234'),
            'profile_pic' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAA2RJREFUaEPtmr9r8kAYx5+CKNKhoINQoYMUOri5qnM7uzjYURBsK3RVCtriLEi1WHAqLXToH+BeNxEchdKpFgctOIh0ystzL/G9pEnucrm0pryZPC957vt5fp3E2xoMBkooFIJAIABevD4/P+Hj4wO2Xl9fFfywv78POzs7nmJZLBbw8vICGIityWSibG9vky+8BKNCoOblcvkXZHd3F+iJTY+MXuv7+/s/EMwpL8AYafwCsukwZo42BNlUGKtsMQXZNBhWyluCbAoMCwJ1MkF+GoYHghvkp2B4IWyBfDeMHQjbIN8FYxdCCMRtGBEIYRC3YEQhHIHIhnEC4RhEFoxTCCkgTmFkQEgDEYWRBSEVxC6MTAjpILwwsiFcAWHBuAHhGogZjFsQroLoYXDs5ssNrp/xKEL0UqOAz7v5huY/CE+E6JrwbGoZFbbnit1KsFsw0muERyjPPTypS98jFcSOQDv38kBJAxERJvKMGZQUECeCnDwrNbVkCJFhw1FEZAhQverUljCI04WNct2JTSEQJwuyOpCobdsgoguxAOh5kTVsgdAL+P1+OD8/h06ns9ZweXkJFxcXZDwejyGbzcJoNIJCoQCNRgOCwaAlz2q1+mKzXC5DvV5n2uQG0XtpPp/D6ekpVKtVODg40AhUBaXTachkMkQcfs7lcpYgeptGjjOzyQViFGr0OEJcX19DOBzWCMS5UqkEzWaTQPb7fbi7u2NGxcimuraiKFCpVExtMkHM8tVKHM5dXV3B/f09gaTH7XabjOm5k5MTeHx8hNlsZgiMGp6enuDh4YHcp7eJY+G/3lDI8fHxOhKHh4cacXQE9J5GSLyKxSJJN6yrZDJJnjez2ev14Pb2FtARkUiE1CCdEcJ/hqKYyWSyThd6PBwONZ7VL4q1gAAojm4QLJvdbhfy+TzE43GYTqdsEJH2R9cFpohZaqn1hN7HqKkpZtQFjGze3NyQcye4BnZC9XlpBwZor+MidNj19aQKRPGpVGrdsvUwZjZ9Ph+pmefnZ2i1WqSta0B4I0G3V0wRdRyNRokoq/ZLzx0dHa1rJJFIaNo0yyY2iFgsBmdnZ+Qg0BrE7qEa/eal3/SMNkT0OO4peKkbJEZL7Vp7e3uaDZFls1arwdvbG3nNRA7V/JpjTr/l4NkfxDvpqyH6vqsAAAAASUVORK5CYII=',
        ]);
    }
}
