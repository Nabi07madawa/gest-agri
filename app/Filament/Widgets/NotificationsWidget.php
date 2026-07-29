<?php

namespace App\Filament\Widgets;

use App\Models\Intrant;
use App\Models\Production;
use Filament\Widgets\Widget;

class NotificationsWidget extends Widget
{
    protected string $view = 'filament.widgets.notifications-widget';

    protected static ?int $sort = 0;

    protected int | string | array $columnSpan = 'full';

    public function getNotifications(): array
    {
        $notifications = [];

        $stockBas = Intrant::where('quantite', '<', 10)->get();
        foreach ($stockBas as $intrant) {
            $notifications[] = [
                'type' => 'warning',
                'icon' => 'exclamation-triangle',
                'message' => "Stock bas : {$intrant->nom} — seulement {$intrant->quantite} {$intrant->unite} restant(s)",
            ];
        }

        $now = now();
        $moisCampagne = [9, 10, 11]; // Sept-Nov = début campagne cacao
        if (in_array($now->month, [8, 9])) {
            $notifications[] = [
                'type' => 'info',
                'icon' => 'calendar',
                'message' => "Campagne à venir : la saison principale de récolte cacao/café approche (Octobre-Mars)",
            ];
        }

        if ($now->month >= 3 && $now->month <= 5) {
            $notifications[] = [
                'type' => 'info',
                'icon' => 'calendar',
                'message' => "Campagne intermédiaire : période de récolte intermédiaire en cours (Mars-Mai)",
            ];
        }

        $stockVide = Intrant::where('quantite', '<=', 0)->get();
        foreach ($stockVide as $intrant) {
            $notifications[] = [
                'type' => 'danger',
                'icon' => 'x-circle',
                'message' => "Rupture de stock : {$intrant->nom} — aucun stock disponible !",
            ];
        }

        return $notifications;
    }
}
