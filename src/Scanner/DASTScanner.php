<?php
declare(strict_types=1);

namespace scanner;

use facadeSchema\IdentifierType;
use facadeSchema\VulnerabilityDefinition;
use facadeSchema\VulnerabilityLevelDefinition;
use framework\Bootstrap;

require_once __DIR__ . "/../framework/Bootstrap.php";
require_once __DIR__ . "/../FacadeSchema/IdentifierType.php";

class DASTScanner
{
    private function getApplicationUrl(): string
    {
        $scheme = "http";
        if (!empty($_SERVER["HTTP_X_FORWARDED_PROTO"])) {
            $scheme = trim(explode(",", $_SERVER["HTTP_X_FORWARDED_PROTO"])[0]);
        } elseif (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") {
            $scheme = "https";
        }

        $host = $_SERVER["HTTP_HOST"] ?? "localhost";
        return $scheme . "://" . $host . "/VulnerableApp-php/";
    }

    /**
     * Returns the vulnerability types a level's row is built from: the types listed by the
     * level's hints, or the vulnerability definition's types when no hint names a CUSTOM type.
     * The row's names and its CWE and WASC IDs are all read from this one list, so the IDs
     * always belong to the vulnerability types the row names.
     */
    private function getRowVulnerabilityTypes(
        VulnerabilityDefinition $definition,
        VulnerabilityLevelDefinition $level
    ): array {
        $hintTypes = [];
        foreach ($level->get_hints() as $hint) {
            foreach ($hint->get_vulnerability_types() as $vulnerabilityType) {
                $hintTypes[] = $vulnerabilityType;
            }
        }

        if (empty($this->getVulnerabilityTypeNames($hintTypes))) {
            return $definition->get_vulnerability_types();
        }

        return $hintTypes;
    }

    private function getVulnerabilityTypeNames(array $vulnerabilityTypes): array
    {
        $names = [];
        foreach ($vulnerabilityTypes as $vulnerabilityType) {
            if ($vulnerabilityType->get_identifier_type() !== IdentifierType::CUSTOM) {
                continue;
            }
            $value = $vulnerabilityType->get_value();
            if (!in_array($value, $names, true)) {
                $names[] = $value;
            }
        }

        return $names;
    }

    /**
     * Converts the stored string IDs of one identifier type, CWE or WASC, into the positive
     * integers the DAST ground-truth schema expects, without duplicates and in ascending order.
     * A value that is not a positive integer is left out instead of being guessed, so a row
     * without a mapping gets an empty list.
     */
    private function getIdentifiers(
        array $vulnerabilityTypes,
        IdentifierType $identifierType
    ): array {
        $ids = [];
        foreach ($vulnerabilityTypes as $vulnerabilityType) {
            if ($vulnerabilityType->get_identifier_type() !== $identifierType) {
                continue;
            }
            $id = filter_var($vulnerabilityType->get_value(), FILTER_VALIDATE_INT, [
                "options" => ["min_range" => 1],
            ]);
            if ($id !== false && !in_array($id, $ids, true)) {
                $ids[] = $id;
            }
        }
        sort($ids, SORT_NUMERIC);

        return $ids;
    }

    private function buildScannerRows(): array
    {
        $definitions = Bootstrap::Instance()->get_vulnerability_definitions();
        $rows = [];
        $applicationUrl = $this->getApplicationUrl();

        foreach ($definitions as $definition) {
            $vulnerabilityId = $definition->get_id();
            foreach ($definition->get_level_definitions() as $levelDefinition) {
                $vulnerabilityTypes = $this->getRowVulnerabilityTypes(
                    $definition,
                    $levelDefinition
                );
                $rows[] = [
                    "url" =>
                        $applicationUrl .
                        $vulnerabilityId .
                        "/" .
                        $levelDefinition->get_level(),
                    "variant" => $levelDefinition->get_variant(),
                    "method" => "POST",
                    // Every level of this application is a plain HTTP endpoint.
                    "protocol" => "HTTP",
                    "vulnerabilityTypes" => $this->getVulnerabilityTypeNames(
                        $vulnerabilityTypes
                    ),
                    "cweIds" => $this->getIdentifiers(
                        $vulnerabilityTypes,
                        IdentifierType::CWE
                    ),
                    "wascIds" => $this->getIdentifiers(
                        $vulnerabilityTypes,
                        IdentifierType::WASC
                    ),
                ];
            }
        }

        return $rows;
    }

    function dast()
    {
        header("Content-type: application/json");
        echo json_encode($this->buildScannerRows(), JSON_UNESCAPED_SLASHES);
    }
}
