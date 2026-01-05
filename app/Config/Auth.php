<?php

namespace Config;

use Myth\Auth\Config\Auth as MythAuth;

class Auth extends MythAuth
{
    // User langsung aktif setelah register
    public $requireActivation = null;

    // Tetap cek password vs data pribadi (AMAN)
    public $checkPasswordPersonalData = true;

    // Panjang password minimal
    public $minimumPasswordLength = 8;
}
