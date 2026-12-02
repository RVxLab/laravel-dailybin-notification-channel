<?php

declare(strict_types=1);

namespace RVxLab\DailyBinNotificationChannel;

use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;
use RVxLab\DailyBinNotificationChannel\Channels\DailyBinChannel;

final class DailyBinNotificationChannelServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Notification::resolved(function (ChannelManager $service): void {
            $service->extend('dailyBin', fn (): DailyBinChannel => new DailyBinChannel());
        });
    }
}
