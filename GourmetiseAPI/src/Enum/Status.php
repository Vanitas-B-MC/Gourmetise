<?php
namespace App\Enum;


/**
 * représente les différents états possibles d'un concours
 */
enum Status: string
{
    // 4 cas de l'énumération, chacun associé à une valeur de type string
    case NOT_OPENED = 'not_opened';          // Concours non encore ouvert
    case REGISTRATION_OPEN = 'registration'; // Période d'inscription
    case EVALUATION_OPEN = 'evaluation';     // Période d’évaluation
    case FINISHED = 'finished';              // Concours terminé

    /**
     * Retourne le libellé du statut en français
     * @return string libellé du statut
     */
    public function label(): string
    {
        return match($this) {
            self::NOT_OPENED => 'Non ouvert',
            self::REGISTRATION_OPEN => 'Inscriptions en cours',
            self::EVALUATION_OPEN => 'Évaluations en cours',
            self::FINISHED => 'Terminé',
        };
    }
}