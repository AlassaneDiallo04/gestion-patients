protected function schedule(Schedule $schedule)
{
    $schedule->command('app:send-reminders')->dailyAt('08:00');
}
protected function schedule(Schedule $schedule)
{
    $schedule->command('app:send-reminders')->dailyAt('09:00');
}
