<?php

namespace App\Support;

use App\Models\Pregnancy;
use Carbon\Carbon;

class PregnancyEducation
{
    /**
     * Retourne les infos éducatives pour une semaine de grossesse donnée.
     *
     * @return array{week:int,fruit:string,description:string}
     */
    public static function forWeek(?int $week): array
    {
        if ($week === null || $week <= 0) {
            return [
                'week' => 0,
                'fruit' => 'graine de pavot',
                'description' => "Ta grossesse débute à peine. Le futur bébé est encore microscopique mais l'aventure commence.",
            ];
        }

        $map = [
            4 => ['myrtille', "L'embryon est minuscule, le sac gestationnel se met en place."],
            5 => ['grain de riz', "Le cœur commence à battre et les premières ébauches d'organes apparaissent."],
            6 => ['lentille', "Le tube neural se développe, base du futur cerveau et de la moelle épinière."],
            7 => ['myrtille', "Les bourgeons des bras et des jambes se dessinent."],
            8 => ['framboise', "Les traits du visage (yeux, nez) deviennent plus visibles."],
            9 => ['cerise', "Les organes internes continuent de se complexifier, les muscles se forment."],
            10 => ['fraise', "Tous les organes principaux sont en place, ils vont maintenant grandir et mûrir."],
            11 => ['figue', "Les doigts des mains et des pieds se séparent, le bébé peut déjà bouger."],
            12 => ['citron', "Le cœur est bien formé, les échos de fin de 1er trimestre peuvent affiner la DPA."],
            13 => ['abricot', "Le placenta prend le relais pour nourrir le bébé."],
            14 => ['citron vert', "Les traits du visage s'affinent, le bébé grimace, baille parfois."],
            15 => ['poire', "Les os se consolident, les mouvements deviennent plus coordonnés."],
            16 => ['avocat', "Les premières perceptions sensorielles se mettent en place."],
            17 => ['navet', "Le système circulatoire se renforce, le bébé avale du liquide amniotique."],
            18 => ['patate douce', "Les oreilles se mettent en place, il commence à entendre les sons extérieurs."],
            19 => ['mangue', "La peau se recouvre de vernix, une couche protectrice."],
            20 => ['banane', "Tu peux sentir plus clairement ses coups, c'est le milieu de la grossesse."],
            21 => ['carotte', "Le bébé prend du poids, son système digestif s'entraîne."],
            22 => ['courgette', "Les échographies détaillent son cœur, son cerveau et ses organes."],
            23 => ['aubergine', "Ses poumons continuent de se préparer à la vie en dehors de l'utérus."],
            24 => ['maïs', "Le seuil de viabilité approche, il réagit à la lumière et aux sons."],
            25 => ['rutabaga', "Le bébé prend du gras, ses traits deviennent plus ronds."],
            26 => ['chou-fleur', "Les poumons produisent de plus en plus de surfactant."],
            27 => ['chou', "Le système nerveux se perfectionne, les cycles veille-sommeil se marquent."],
            28 => ['courge butternut', "Dernier trimestre : le bébé gagne surtout en poids et en force."],
            30 => ['noix de coco', "Les mouvements peuvent parfois être impressionnants, mais ils sont rassurants."],
            32 => ['melon', "Il se place progressivement tête en bas pour se préparer à la naissance."],
            34 => ['ananas', "Les poumons sont presque matures, il prend rapidement du poids."],
            36 => ['pastèque moyenne', "Bébé est presque prêt, il affine ses réserves d'énergie."],
            38 => ['pastèque', "La naissance peut survenir à tout moment, le placenta arrive en fin de vie."],
            40 => ['pastèque', "Terme théorique de la grossesse. Bébé continue de se faire une beauté."],
        ];

        $closestWeek = $week;
        while ($closestWeek > 0 && ! isset($map[$closestWeek])) {
            $closestWeek--;
        }

        if (! isset($map[$closestWeek])) {
            $closestWeek = 4;
        }

        [$fruit, $description] = $map[$closestWeek];

        return [
            'week' => $week,
            'fruit' => $fruit,
            'description' => $description,
        ];
    }

    /**
     * Génère le calendrier médical dynamique (3 échos + rendez-vous mensuels).
     *
     * @return array<int,array{label:string,date:Carbon,is_past:bool}>
     */
    public static function medicalCalendar(Pregnancy $pregnancy): array
    {
        $events = [];

        if (! $pregnancy->last_menstruation_date) {
            return $events;
        }

        $start = $pregnancy->last_menstruation_date->copy();

        // 3 échographies principales (approximation standard)
        $echos = [
            [12, "1ère échographie (12 SA)"],
            [22, "2ème échographie morphologique (22 SA)"],
            [32, "3ème échographie de croissance (32 SA)"],
        ];

        foreach ($echos as [$week, $label]) {
            $date = $start->copy()->addWeeks($week);
            $events[] = [
                'label' => $label,
                'date' => $date,
                'is_past' => $date->isBefore(Carbon::today()),
            ];
        }

        // Rendez-vous mensuels : à partir du 4e mois jusqu'au terme
        for ($month = 4; $month <= 9; $month++) {
            $date = $start->copy()->addMonths($month - 1);
            $events[] = [
                'label' => "Consultation prénatale du mois {$month}",
                'date' => $date,
                'is_past' => $date->isBefore(Carbon::today()),
            ];
        }

        usort($events, fn ($a, $b) => $a['date']->timestamp <=> $b['date']->timestamp);

        return $events;
    }
}

