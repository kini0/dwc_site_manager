<?php

use Illuminate\Support\Facades\Schedule;

// Backup base + fichiers — hebdomadaire dimanche 03:00
Schedule::command('backup:run')
    ->weeklyOn(0, '03:00')
    ->withoutOverlapping();

// Backup BDD seule — quotidien 02:00
Schedule::command('backup:run --only-db')
    ->dailyAt('02:00')
    ->withoutOverlapping();

// Nettoyage des anciens backups
Schedule::command('backup:clean')->dailyAt('04:00');

// Surveillance santé backups (alerte si anomalie)
Schedule::command('backup:monitor')->dailyAt('05:00');

// Purge logs activité > 1 an
Schedule::command('activitylog:clean')->daily();

// Purge notifications lues > 90 jours
Schedule::call(function () {
    DB::table('notifications')->where('read_at', '<', now()->subDays(90))->delete();
})->daily();
