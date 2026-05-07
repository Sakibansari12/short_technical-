# Laravel Movie Room Application

## Project Overview

Laravel Movie Room Application ek real-time synchronized movie watching system hai jahan host movie control karta hai aur participants same time par synchronized video dekhte hain using Laravel Reverb + Laravel Echo.

---

## Application Flow

### Host Flow
- Login into system  
- Create movie room  
- Add video URL  
- Share room code or room link  
- Control video playback  

### Participant Flow
- Login into system  
- Open room link  
- Join movie room  
- Watch synchronized video  

---

## Host Controls

- Play  
- Pause  
- Stop  

---

## Real-Time Synchronization Logic

Jab host koi action perform karta hai:

- Play  
- Pause  
- Stop  

Toh Laravel Reverb ke through event broadcast hota hai aur Laravel Echo ke through saare participants ko instantly update milta hai, jisse video sync rehta hai.

---

## Installation Steps

### 1. Clone Project

https://github.com/Sakibansari12/short_technical-

git clone <https://github.com/Sakibansari12/short_technical-.git>


Installation Steps

- Clone Project
  
- composer install
  

- Environment Setup

- Create .env file:  


### Database Configuration
### Update database credentials inside .env file.

Run Migration
 - php artisan migrate
 - php artisan db:seed --class=DatabaseSeeder
-  composer require laravel/reverb
-  php artisan reverb:install

### Add below configuration inside .env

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


### Clear Cache this cammand
- php artisan optimize:clear

- Terminal 1
- php artisan serve

 Terminal 2
-  php artisan reverb:start

hit url
http://127.0.0.1:8000/pms/login
username: sakib@gmail.com
password: 123456