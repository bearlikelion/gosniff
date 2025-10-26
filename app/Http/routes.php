<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

$app->get('/', function () use ($app) {	
	$app->make('Piwik')->doTrackPageView('GO:Sniff.me - Homepage');
    return view('index');
});

$app->get('example', function () use ($app) {
	$app->make('Piwik')->doTrackPageView('GO:Sniff.me - Example Status');	
    $contents = file_get_contents(realpath(__DIR__.'/../../storage/sample.status'));
    return response($contents);
});

$app->post('bans', 'App\Http\Controllers\Controller@bans');
$app->post('sniff', 'App\Http\Controllers\Controller@status');
$app->post('viewed', 'App\Http\Controllers\Controller@viewed');
$app->get('details/{id}', 'App\Http\Controllers\Controller@details');
