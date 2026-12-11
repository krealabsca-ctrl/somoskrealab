<?php

use Illuminate\Support\Facades\Schedule;

// Limpia mensajes de contacto con más de 2 años (privacidad).
Schedule::command('model:prune')->daily();
