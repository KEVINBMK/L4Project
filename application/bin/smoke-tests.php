#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Module\Document\Application\Service\BusinessDayCalculator;
use App\Module\Document\Application\Service\HolidayProviderInterface;
use App\Module\Document\Application\Service\ReferenceGenerator;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\Role;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Symfony\Component\Workflow\Definition;
use Symfony\Component\Workflow\MarkingStore\MethodMarkingStore;
use Symfony\Component\Workflow\Transition;
use Symfony\Component\Workflow\Workflow;

require dirname(__DIR__).'/vendor/autoload.php';

$tests = [];
$assert = static function (bool $condition, string $label) use (&$tests): void {
    if (!$condition) {
        throw new RuntimeException('ÉCHEC: '.$label);
    }
    $tests[] = $label;
};

$reference = (new ReferenceGenerator())->generate(new DateTimeImmutable('2026-07-19'));
$assert((bool) preg_match('/^DANTIC-20260719-\d{6}$/', $reference), 'génération de référence');

$holidayProvider = new class implements HolidayProviderInterface {
    public function isHoliday(DateTimeImmutable $date): bool
    {
        return $date->format('Y-m-d') === '2026-07-20';
    }
};
$result = (new BusinessDayCalculator($holidayProvider))->addBusinessDays(new DateTimeImmutable('2026-07-17'), 2);
$assert($result->format('Y-m-d') === '2026-07-22', 'calcul des jours ouvrés');

$admin = (new User())->addRoleEntity(new Role('ROLE_ADMIN', 'Administrateur'));
try {
    (new RolePolicy())->assertCanValidate($admin, 1);
    throw new RuntimeException('ÉCHEC: séparation administrateur/décision métier');
} catch (BusinessRuleViolation) {
    $tests[] = 'séparation administrateur/décision métier';
}

$auditor = (new User())->addRoleEntity(new Role('ROLE_AUDITEUR', 'Auditeur'));
try {
    (new RolePolicy())->assertCanBlock($auditor);
    throw new RuntimeException('ÉCHEC: auditeur strictement en lecture seule');
} catch (BusinessRuleViolation) {
    $tests[] = 'auditeur strictement en lecture seule';
}

try {
    (new RolePolicy())->assertCanAccessBusiness($admin);
    throw new RuntimeException('ÉCHEC: séparation administration technique/dossiers métier');
} catch (BusinessRuleViolation) {
    $tests[] = 'séparation administration technique/dossiers métier';
}

$definition = new Definition(
    [DocumentStatus::ENREGISTRE->value, DocumentStatus::MIS_EN_ACTION->value, DocumentStatus::AFFECTE->value, DocumentStatus::EN_TRAITEMENT->value],
    [
        new Transition('mettre_en_action', DocumentStatus::ENREGISTRE->value, DocumentStatus::MIS_EN_ACTION->value),
        new Transition('affecter', DocumentStatus::MIS_EN_ACTION->value, DocumentStatus::AFFECTE->value),
        new Transition('demarrer_traitement', DocumentStatus::AFFECTE->value, DocumentStatus::EN_TRAITEMENT->value),
    ],
    DocumentStatus::ENREGISTRE->value,
);
$workflow = new Workflow($definition, new MethodMarkingStore(true, 'workflowStatus'));
$document = new Document();
$workflow->apply($document, 'mettre_en_action');
$workflow->apply($document, 'affecter');
$workflow->apply($document, 'demarrer_traitement');
$assert($document->getStatutCourant() === DocumentStatus::EN_TRAITEMENT, 'workflow centralisé');

foreach ($tests as $index => $test) {
    printf("[%d] OK — %s\n", $index + 1, $test);
}
printf("\nRÉSULTAT: %d contrôles réussis.\n", count($tests));
