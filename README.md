Laravel Movie Room Application
Project Overview

Application Flow
  Host Flow
  Login into system
  Create movie room
  Add video URL
  Share room code or room link
  Control video playback
  Participant Flow
  Login into system
  Open room link
  Join movie room
  Watch synchronized video
  Real-Time Synchronization Logic

When host performs any action:

Play
Pause
Stop

An event is broadcast using Laravel Reverb. All connected participants receive the event instantly using Laravel Echo.



Installation Steps

- Clone Project
  
- composer install
  

- Environment Setup

- Create .env file:  


Database Configuration
Update database credentials inside .env file.

Run Migration
 - php artisan migrate
 - php artisan db:seed --class=DatabaseSeeder
-  composer require laravel/reverb
-  php artisan reverb:install

Add below configuration inside .env

BROADCAST_CONNECTION=reverb

REVERB_APP_ID=123456
REVERB_APP_KEY=sakibkey
REVERB_APP_SECRET=sakibsecret

REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"


Clear Cache this cammand
 php artisan optimize:clear

 Terminal 1
 php artisan serve

 Terminal 2
  php artisan reverb:start
 