<?php

use App\Jobs\BirthdayReminderJob;
use App\Jobs\SalesReportMailerJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command( 'inspire', function () {
    $this->comment( Inspiring::quote() );
} )->purpose( 'Display an inspiring quote' );

Artisan::command( 'hellox', function () {
    // $this->comment( "Welcome to Laravel from Artisan" );
    \Log::info( "Hello from Artisan" );
} )->purpose( 'Welcome Users' );

Schedule::call( function () {
    echo "Welcome to Laravel Scheduling";
} )->everyMinute();

Schedule::command( 'hellox' )->everyMinute()->timezone( "Asia/Dhaka" );

Schedule::call( function () {

} )->weeklyOn( 0, '20:00' );
// ->sundays()->everyTenMinutes()->between( '8:00', '10:00' );
// ->sundays()->at( '10:00' );

$date = date( "m-d-y", time() );
//mysqldump -u root -p -h 127.0.0.1 dbinfo > filename-{$date}.sql
//tar -zcf filename-{$date}.tar.gz filename-{$date}.sql
//rm filename-{$date}.sql

// Schedule::exec('rm -rf /tmp/rubbish/*')->everyMinute();

Schedule::job( new BirthdayReminderJob )->everyMinute()->name( "everyone" );
Schedule::job( new BirthdayReminderJob( "Rajesh" ) )->everyMinute()->name( "only for Rajesh" );

// Schedule::job( new SalesReportMailerJob )->everyMinute()->runInBackground();
Schedule::job( new SalesReportMailerJob )->everyMinute()->withoutOverlapping();