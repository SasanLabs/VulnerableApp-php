<?php
namespace framework;
use fileupload\FileUpload;
use magichash\MagicHash;
use nosqlinjection\NoSQLInjection;
use nosqlinjection\NoSQLInjectionSeeder;
use remotefileinclusion\RemoteFileInclusion;
use ReflectionClass;
use scanner\DASTScanner;
use scanner\Sitemap;
use framework\Mapper;
require __DIR__ . "/../FileUploadVulnerability/FileUpload.php";
require __DIR__ . "/../MagicHashVulnerability/MagicHash.php";
require __DIR__ . "/../NoSQLInjectionVulnerability/NoSQLInjection.php";
require __DIR__ . "/../NoSQLInjectionVulnerability/NoSQLInjectionSeeder.php";
require __DIR__ . "/../RemoteFileInclusionVulnerability/RemoteFileInclusion.php";
require __DIR__ . "/../Scanner/DASTScanner.php";
require __DIR__ . "/../Scanner/Sitemap.php";
require __DIR__ . "/Mapper.php";
class Bootstrap
{
    private $routing_url_to_mapper = [];
    private $vulnerability_definition_providers = [];
    public static function Instance()
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new Bootstrap();
        }
        return $instance;
    }

    function get_routing_info(): array
    {
        return $this->routing_url_to_mapper;
    }

    function get_vulnerability_definitions(): array
    {
        $vulnerability_definitions = [];
        foreach ($this->vulnerability_definition_providers as $provider) {
            array_push(
                $vulnerability_definitions,
                $provider
                    ->getMethod("getVulnerabilityDefinition")
                    ->invoke($provider->newInstance())
            );
        }
        return $vulnerability_definitions;
    }

    function __construct()
    {
        NoSQLInjectionSeeder::seedIfRequired();

        array_push(
            $this->vulnerability_definition_providers,
            new ReflectionClass(FileUpload::class)
        );
        array_push(
            $this->vulnerability_definition_providers,
            new ReflectionClass(MagicHash::class)
        );
        array_push(
            $this->vulnerability_definition_providers,
            new ReflectionClass(NoSQLInjection::class)
        );
        array_push(
            $this->vulnerability_definition_providers,
            new ReflectionClass(RemoteFileInclusion::class)
        );
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_1"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level1");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_2"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level2");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_3"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level3");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_4"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level4");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_5"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level5");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_6"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level6");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_7"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level7");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_8"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level8");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_9"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level9");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_10"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level10");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_11"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level11");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/FileUpload/LEVEL_12"
        ] = new Mapper(new ReflectionClass(FileUpload::class), "level12");

        $this->routing_url_to_mapper[
            "/VulnerableApp-php/MagicHash/LEVEL_1"
        ] = new Mapper(new ReflectionClass(MagicHash::class), "level1");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/MagicHash/LEVEL_2"
        ] = new Mapper(new ReflectionClass(MagicHash::class), "level2");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/MagicHash/LEVEL_3"
        ] = new Mapper(new ReflectionClass(MagicHash::class), "level3");

        $this->routing_url_to_mapper[
            "/VulnerableApp-php/NoSQLInjection/LEVEL_1"
        ] = new Mapper(new ReflectionClass(NoSQLInjection::class), "level1");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/NoSQLInjection/LEVEL_2"
        ] = new Mapper(new ReflectionClass(NoSQLInjection::class), "level2");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/NoSQLInjection/LEVEL_3"
        ] = new Mapper(new ReflectionClass(NoSQLInjection::class), "level3");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/NoSQLInjection/LEVEL_4"
        ] = new Mapper(new ReflectionClass(NoSQLInjection::class), "level4");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/NoSQLInjection/LEVEL_5"
        ] = new Mapper(new ReflectionClass(NoSQLInjection::class), "level5");

        $this->routing_url_to_mapper[
            "/VulnerableApp-php/RemoteFileInclusion/LEVEL_1"
        ] = new Mapper(new ReflectionClass(RemoteFileInclusion::class), "level1");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/RemoteFileInclusion/LEVEL_2"
        ] = new Mapper(new ReflectionClass(RemoteFileInclusion::class), "level2");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/RemoteFileInclusion/LEVEL_3"
        ] = new Mapper(new ReflectionClass(RemoteFileInclusion::class), "level3");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/RemoteFileInclusion/LEVEL_4"
        ] = new Mapper(new ReflectionClass(RemoteFileInclusion::class), "level4");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/RemoteFileInclusion/redirect"
        ] = new Mapper(new ReflectionClass(RemoteFileInclusion::class), "redirect");
        $this->routing_url_to_mapper[
            "/VulnerableApp-php/RemoteFileInclusion/templates"
        ] = new Mapper(new ReflectionClass(RemoteFileInclusion::class), "templates");

        $this->routing_url_to_mapper[
            "/VulnerableApp-php/scanner/dast"
        ] = new Mapper(new ReflectionClass(DASTScanner::class), "dast");

        $this->routing_url_to_mapper[
            "/VulnerableApp-php/sitemap.xml"
        ] = new Mapper(new ReflectionClass(Sitemap::class), "sitemap");
    }
}
?>
