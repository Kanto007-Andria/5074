<?php
use App\Controllers\Cooperative;

Flight::route('GET /', [Cooperative::class, 'index']);
Flight::route('GET /Aceuil', [Cooperative::class, 'index']);
