<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\FlashInfo; 
use App\Models\Agenda;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.base', function ($view) {
            $view->with([
                'flashInfos' => FlashInfo::where('statut', true)->get(),
                'agendas'    => Agenda::where('publier', true)->orderBy('event_date', 'asc')->get(),
            ]);
        });
    }
}