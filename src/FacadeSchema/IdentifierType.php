<?php
namespace facadeSchema;

/**
 * The kind of identifier a VulnerabilityType carries. The enum is backed by strings so that
 * json_encode writes identifierType as "CUSTOM", "CWE" or "WASC".
 */
enum IdentifierType: string
{
    case CUSTOM = "CUSTOM";
    case CWE = "CWE";
    case WASC = "WASC";
}
