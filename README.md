# ![VulnerableApp-php](https://raw.githubusercontent.com/SasanLabs/VulnerableApp/master/docs/logos/Coloured/iconColoured.png) VulnerableApp-php
[![License](https://img.shields.io/badge/License-Apache%202.0-blue.svg)](https://opensource.org/licenses/Apache-2.0) [![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg?style=flat-square)](http://makeapullrequest.com) [![](https://img.shields.io/twitter/follow/sasan_karan?style=flat&logo=twitter)](https://twitter.com/intent/follow?screen_name=sasan_karan)

VulnerableApp-php is a Vulnerable Application containing vulnerabilities specific to PHP technology stack. It is part of the farm of Vulnerable Applications provided by [SasanLabs](https://github.com/SasanLabs). This Vulnerable Application utilises the facilities provided by [Owasp VulnerableApp-Facade](https://github.com/SasanLabs/VulnerableApp-facade) and it is just exposing bunch of Api's which are vulnerable to various attacks.
User Interface for VulnerableApp-php is provided by [Owasp VulnerableApp-Facade](https://github.com/SasanLabs/VulnerableApp-facade).

## How to run the project
As VulnerableApp-php doesn't provide user interface and relies on [Owasp VulnerableApp-facade](https://github.com/SasanLabs/VulnerableApp-facade) hence you need to start it using instructions: [VulnerableApp-Facade simple start](https://github.com/SasanLabs/VulnerableApp-facade#simple-start)

For building the docker image and then using [VulnerableApp-Facade](https://github.com/SasanLabs/VulnerableApp-facade#simple-start) to test the working of the application.
```
1. Build the docker image with command: docker buildx build --platform linux/amd64,linux/arm64,linux/ppc64le -t sasanlabs/owasp-vulnerableapp-php:latest . --push
2. Navigate to VulnerableApp-Facade and run it as described in VulnerableApp-Facade#simple-start
```

### Local MongoDB development

The NoSQL Injection vulnerability uses MongoDB. Start the PHP application and its MongoDB dependency locally with:

```
docker compose up --build
```

The PHP application is exposed at `http://localhost:8080/VulnerableApp-php/`. MongoDB is initialized automatically with level-specific users the first time the NoSQL Injection endpoints are used. Stop and remove local data with:

```
docker compose down --volumes
```

## Scanner endpoints
VulnerableApp-php publishes its DAST ground truth at `/VulnerableApp-php/scanner/dast` and its routes at `/VulnerableApp-php/sitemap.xml`. [VulnerableApp-Facade](https://github.com/SasanLabs/VulnerableApp-facade) merges both with the responses of the other applications at `/scanner/dast` and `/sitemap.xml`.

Each `/scanner/dast` row follows the same [DAST ground-truth schema](https://github.com/SasanLabs/VulnerableApp/blob/master/benchmarks/README.md#dast-ground-truth-schema) as VulnerableApp:

```json
{
  "url": "http://localhost:8080/VulnerableApp-php/NoSQLInjection/LEVEL_1",
  "variant": "UNSECURE",
  "method": "POST",
  "protocol": "HTTP",
  "vulnerabilityTypes": ["MongoDB NoSQL Injection"],
  "vulnerabilities": [
    { "label": "MongoDB NoSQL Injection", "cweIds": [943], "wascIds": [19] }
  ]
}
```

- A row is built from the `VulnerabilityType` entries of the level's hints, or of the vulnerability definition when no hint has a `CUSTOM` entry. The `CUSTOM` values become `vulnerabilityTypes`.
- `vulnerabilities` has one object per vulnerability. Each `CUSTOM` entry starts an object with its value as the `label`, and the `CWE` and `WASC` entries after it, up to the next `CUSTOM` entry, become that object's `cweIds` and `wascIds`: unique positive integers in ascending order.
- A value that is not a positive integer is left out, so a list is empty when the vulnerability has no ID of that kind. Unrestricted File Upload has no WASC mapping, the same as in VulnerableApp.
- Every row has `method` `POST`, and `protocol` `HTTP` because the application has no WebSocket levels.

## Contact
Please raise a github issue for enhancement/issues in VulnerableApp-php or send email to karan.sasan@owasp.org regarding queries
we will try to resolve issues asap.
