<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return response()->json([
    //     'app' => config('app.name'),
    //     'laravel' => app()->version(),
    // ]);
    return '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Laravel</title>
                <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
                <style>
                    html, body {
                        background-color: #fff;
                        color: #636b6f;
                        font-family: \'Nunito\', sans-serif;
            }
            </style>
            </head>
            <body>
                <div class="flex-center position-ref full-height">
                    <div class="content">
                        <div class="title">
                            api Parafia Szczakowa
                        </div>
                    </div>
                </div>
            </body>
            </html>';
}); 