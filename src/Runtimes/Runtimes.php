<?php

namespace Appwrite\Runtimes;

use Exception;
use Utopia\System\System;

/**
 * Useful resources:
 *
 * Overall: https://endoflife.date/
 *
 * Node: https://nodejs.org/en/about/previous-releases
 * PHP: https://www.php.net/supported-versions.php
 * Ruby: https://www.ruby-lang.org/en/downloads/branches/
 * Python: https://devguide.python.org/versions/
 * Deno: https://docs.deno.com/runtime/fundamentals/stability_and_releases/
 * .NET: https://dotnet.microsoft.com/en-us/platform/support/policy/dotnet-core
 * Java: https://www.oracle.com/java/technologies/java-se-support-roadmap.html
 * Dart: https://dart.dev/resources/whats-new
 * Swift: https://github.com/swiftlang/swift-evolution
 * Kotlin: https://kotlinlang.org/docs/releases.html#update-to-a-new-kotlin-version
 * Rust: https://releases.rs/
 *
 * Dart: No official document, support last 6 versions (~1.5 years) (plus latest 2.x until 4.x releases)
 * Deno: Technically, all 1.x is deprecated. Mark them deprecated overtime, not all at once.
 * Swift: No official document, support last 4 versions (~2 years)
 */

class Runtimes
{
    /** @var array<string, Runtime> */
    protected $runtimes = [];

    protected string $version;

    /**
     * Runtimes.
     */
    public function __construct(string $version = '')
    {
        $this->version = $version;

        $node = new Runtime('node', 'Node.js', 'bash helpers/server.sh');
        $node->addVersion('14.5', 'node:14.5.0-alpine3.12', 'openruntimes/node:'.$this->version.'-14.5', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); # Deprecated since April 30, 2023
        $node->addVersion('16.0', 'node:16.20.2-alpine3.18', 'openruntimes/node:'.$this->version.'-16.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); # Deprecated since September 11, 2023
        $node->addVersion('18.0', 'node:18.20.4-alpine3.20', 'openruntimes/node:'.$this->version.'-18.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $node->addVersion('19.0', 'node:19.9.0-alpine3.18', 'openruntimes/node:'.$this->version.'-19.0', [System::X86, System::ARM64]);
        $node->addVersion('20.0', 'node:20.17.0-alpine3.20', 'openruntimes/node:'.$this->version.'-20.0', [System::X86, System::ARM64]);
        $node->addVersion('21.0', 'node:21.7.3-alpine3.20', 'openruntimes/node:'.$this->version.'-21.0', [System::X86, System::ARM64]);
        $node->addVersion('22', 'node:22.9.0-alpine3.20', 'openruntimes/node:'.$this->version.'-22', [System::X86, System::ARM64]);
        $node->addVersion('23', 'node:23.11.1-alpine3.22', 'openruntimes/node:'.$this->version.'-23', [System::X86, System::ARM64]);
        $node->addVersion('24', 'node:24.13.0-alpine3.23', 'openruntimes/node:'.$this->version.'-24', [System::X86, System::ARM64]);
        $node->addVersion('25', 'node:25.5.0-alpine3.23', 'openruntimes/node:'.$this->version.'-25', [System::X86, System::ARM64]);
        $node->addVersion('26', 'node:26.5.0-alpine3.24', 'openruntimes/node:'.$this->version.'-26', [System::X86, System::ARM64]);
        $this->runtimes['node'] = $node;

        $php = new Runtime('php', 'PHP', 'bash helpers/server.sh');
        $php->addVersion('8.0', 'php:8.0.30-cli-alpine3.16', 'openruntimes/php:'.$this->version.'-8.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); # Deprecated since November 26, 2023
        $php->addVersion('8.1', 'php:8.1.30-cli-alpine3.20', 'openruntimes/php:'.$this->version.'-8.1', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $php->addVersion('8.2', 'php:8.2.24-cli-alpine3.20', 'openruntimes/php:'.$this->version.'-8.2', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $php->addVersion('8.3', 'php:8.3.12-cli-alpine3.20', 'openruntimes/php:'.$this->version.'-8.3', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $php->addVersion('8.4', 'php:8.4.17-cli-alpine3.23', 'openruntimes/php:'.$this->version.'-8.4', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $this->runtimes['php'] = $php;

        $ruby = new Runtime('ruby', 'Ruby', 'bash helpers/server.sh');
        $ruby->addVersion('3.0', 'ruby:3.0.7-alpine3.16', 'openruntimes/ruby:'.$this->version.'-3.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); # Deprecated since April 23, 2024
        $ruby->addVersion('3.1', 'ruby:3.1.6-alpine3.20', 'openruntimes/ruby:'.$this->version.'-3.1', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $ruby->addVersion('3.2', 'ruby:3.2.5-alpine3.20', 'openruntimes/ruby:'.$this->version.'-3.2', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $ruby->addVersion('3.3', 'ruby:3.3.5-alpine3.20', 'openruntimes/ruby:'.$this->version.'-3.3', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $ruby->addVersion('3.4', 'ruby:3.4.8-alpine3.22', 'openruntimes/ruby:'.$this->version.'-3.4', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $ruby->addVersion('4.0', 'ruby:4.0.1-alpine3.22', 'openruntimes/ruby:'.$this->version.'-4.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $this->runtimes['ruby'] = $ruby;

        $python = new Runtime('python', 'Python', 'bash helpers/server.sh');
        $python->addVersion('3.8', 'python:3.8.20-alpine3.20', 'openruntimes/python:'.$this->version.'-3.8', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); // Deprecated since October 7, 2024
        $python->addVersion('3.9', 'python:3.9.20-alpine3.20', 'openruntimes/python:'.$this->version.'-3.9', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $python->addVersion('3.10', 'python:3.10.15-alpine3.20', 'openruntimes/python:'.$this->version.'-3.10', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $python->addVersion('3.11', 'python:3.11.10-alpine3.20', 'openruntimes/python:'.$this->version.'-3.11', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $python->addVersion('3.12', 'python:3.12.6-alpine3.20', 'openruntimes/python:'.$this->version.'-3.12', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $python->addVersion('3.13', 'python:3.13.11-alpine3.23', 'openruntimes/python:'.$this->version.'-3.13', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $python->addVersion('3.14', 'python:3.14.2-alpine3.23', 'openruntimes/python:'.$this->version.'-3.14', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $python->addVersion('3.15', 'python:3.15.1-alpine3.24', 'openruntimes/python:'.$this->version.'-3.15', [System::X86, System::ARM64]);
        $this->runtimes['python'] = $python;

        $pythonML = new Runtime('python-ml', 'Python (ML)', 'bash helpers/server.sh');
        $pythonML->addVersion('3.11', 'python:3.11.10-bookworm', 'openruntimes/python-ml:'.$this->version.'-3.11', [System::X86, System::ARM64]);
        $pythonML->addVersion('3.12', 'python:3.12.6-bookworm', 'openruntimes/python-ml:'.$this->version.'-3.12', [System::X86, System::ARM64]);
        $pythonML->addVersion('3.13', 'python:3.13.11-bookworm', 'openruntimes/python-ml:'.$this->version.'-3.13', [System::X86, System::ARM64]);
        $this->runtimes['python-ml'] = $pythonML;

        $deno = new Runtime('deno', 'Deno', 'bash helpers/server.sh');
        $deno->addVersion('1.21', 'denoland/deno:alpine-1.21.3', 'openruntimes/deno:'.$this->version.'-1.21', [System::X86], true);
        $deno->addVersion('1.24', 'denoland/deno:alpine-1.24.3', 'openruntimes/deno:'.$this->version.'-1.24', [System::X86], true);
        $deno->addVersion('1.35', 'denoland/deno:alpine-1.35.3', 'openruntimes/deno:'.$this->version.'-1.35', [System::X86], true);
        $deno->addVersion('1.40', 'denoland/deno:alpine-1.40.5', 'openruntimes/deno:'.$this->version.'-1.40', [System::X86, System::ARM64]);
        $deno->addVersion('1.46', 'denoland/deno:alpine-1.46.3', 'openruntimes/deno:'.$this->version.'-1.46', [System::X86, System::ARM64]);
        $deno->addVersion('2.0', 'denoland/deno:alpine-2.0.6', 'openruntimes/deno:'.$this->version.'-2.0', [System::X86, System::ARM64]);
        $deno->addVersion('2.5', 'denoland/deno:alpine-2.5.7', 'openruntimes/deno:'.$this->version.'-2.5', [System::X86, System::ARM64]);
        $deno->addVersion('2.6', 'denoland/deno:alpine-2.6.7', 'openruntimes/deno:'.$this->version.'-2.6', [System::X86, System::ARM64]);
        $deno->addVersion('2.9', 'denoland/deno:alpine-2.9.8', 'openruntimes/deno:'.$this->version.'-2.9', [System::X86, System::ARM64]);
        $this->runtimes['deno'] = $deno;

        $dart = new Runtime('dart', 'Dart', 'bash helpers/server.sh');
        $dart->addVersion('2.15', 'dart:2.15.1', 'openruntimes/dart:'.$this->version.'-2.15', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true);
        $dart->addVersion('2.16', 'dart:2.16.2', 'openruntimes/dart:'.$this->version.'-2.16', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true);
        $dart->addVersion('2.17', 'dart:2.17.7', 'openruntimes/dart:'.$this->version.'-2.17', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true);
        $dart->addVersion('2.18', 'dart:2.18.7', 'openruntimes/dart:'.$this->version.'-2.18', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('2.19', 'dart:2.19.6', 'openruntimes/dart:'.$this->version.'-2.19', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.0', 'dart:3.0.7', 'openruntimes/dart:'.$this->version.'-3.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.1', 'dart:3.1.5', 'openruntimes/dart:'.$this->version.'-3.1', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.3', 'dart:3.3.4', 'openruntimes/dart:'.$this->version.'-3.3', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.5', 'dart:3.5.2', 'openruntimes/dart:'.$this->version.'-3.5', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.8', 'dart:3.8', 'openruntimes/dart:'.$this->version.'-3.8', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.9', 'dart:3.9.3', 'openruntimes/dart:'.$this->version.'-3.9', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.10', 'dart:3.10.0', 'openruntimes/dart:'.$this->version.'-3.10', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.11', 'dart:3.11.0', 'openruntimes/dart:'.$this->version.'-3.11', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.12', 'dart:3.12.0', 'openruntimes/dart:'.$this->version.'-3.12', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.13', 'dart:3.13.1', 'openruntimes/dart:'.$this->version.'-3.13', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dart->addVersion('3.14', 'dart:3.14.1', 'openruntimes/dart:'.$this->version.'-3.14', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $this->runtimes['dart'] = $dart;

        $dotnet = new Runtime('dotnet', '.NET', 'bash helpers/server.sh');
        $dotnet->addVersion('6.0', 'mcr.microsoft.com/dotnet/sdk:6.0.425-alpine3.19', 'openruntimes/dotnet:'.$this->version.'-6.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); // Deprecated since November 12, 2024
        $dotnet->addVersion('7.0', 'mcr.microsoft.com/dotnet/sdk:7.0.410-alpine3.19', 'openruntimes/dotnet:'.$this->version.'-7.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); // Deprecated since May 14, 2024
        $dotnet->addVersion('8.0', 'mcr.microsoft.com/dotnet/sdk:8.0.402-alpine3.19', 'openruntimes/dotnet:'.$this->version.'-8.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dotnet->addVersion('10', 'mcr.microsoft.com/dotnet/sdk:10.0.102-alpine3.23', 'openruntimes/dotnet:'.$this->version.'-10', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $dotnet->addVersion('11', 'mcr.microsoft.com/dotnet/sdk:11.0.101-alpine3.24', 'openruntimes/dotnet:'.$this->version.'-11', [System::X86, System::ARM64]);
        $this->runtimes['dotnet'] = $dotnet;

        $java = new Runtime('java', 'Java', 'bash helpers/server.sh');
        $java->addVersion('8.0', 'eclipse-temurin:8-jdk-jammy', 'openruntimes/java:'.$this->version.'-8.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $java->addVersion('11.0', 'eclipse-temurin:11-jdk-jammy', 'openruntimes/java:'.$this->version.'-11.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $java->addVersion('17.0', 'eclipse-temurin:17-jdk-jammy', 'openruntimes/java:'.$this->version.'-17.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $java->addVersion('18.0', 'eclipse-temurin:18-jdk-jammy', 'openruntimes/java:'.$this->version.'-18.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true); // Deprecated since September 20, 2022
        $java->addVersion('21.0', 'eclipse-temurin:21-jdk-jammy', 'openruntimes/java:'.$this->version.'-21.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $java->addVersion('22', 'eclipse-temurin:22-jdk-jammy', 'openruntimes/java:'.$this->version.'-22', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $java->addVersion('25', 'eclipse-temurin:25-jdk-jammy', 'openruntimes/java:'.$this->version.'-25', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $java->addVersion('27', 'eclipse-temurin:27-jdk-alpine', 'openruntimes/java:'.$this->version.'-27', [System::X86, System::ARM64]);
        $this->runtimes['java'] = $java;

        $swift = new Runtime('swift', 'Swift', 'bash helpers/server.sh');
        $swift->addVersion('5.5', 'swiftarm/swift:5.5.3-ubuntu-jammy', 'openruntimes/swift:'.$this->version.'-5.5', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true);
        $swift->addVersion('5.8', 'swiftarm/swift:5.8.1-ubuntu-22.04', 'openruntimes/swift:'.$this->version.'-5.8', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $swift->addVersion('5.9', 'swiftarm/swift:5.9.2-ubuntu-22.04', 'openruntimes/swift:'.$this->version.'-5.9', [System::X86, System::ARM64,  System::ARMV7, System::ARMV8]);
        $swift->addVersion('5.10', 'swiftarm/swift:5.10-ubuntu-22.04', 'openruntimes/swift:'.$this->version.'-5.10', [System::X86, System::ARM64,  System::ARMV7, System::ARMV8]);
        $swift->addVersion('6.2', 'swift:6.2.3-jammy', 'openruntimes/swift:'.$this->version.'-6.2', [System::X86, System::ARM64,  System::ARMV7, System::ARMV8]);
        $this->runtimes['swift'] = $swift;

        $kotlin = new Runtime('kotlin', 'Kotlin', 'bash helpers/server.sh');
        $kotlin->addVersion('1.6', 'eclipse-temurin:18-jdk-alpine', 'openruntimes/kotlin:'.$this->version.'-1.6', [System::X86, System::ARM64, System::ARMV7, System::ARMV8], true);
        $kotlin->addVersion('1.8', 'eclipse-temurin:19-jdk-alpine', 'openruntimes/kotlin:'.$this->version.'-1.8', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $kotlin->addVersion('1.9', 'eclipse-temurin:19-jdk-alpine', 'openruntimes/kotlin:'.$this->version.'-1.9', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $kotlin->addVersion('2.0', 'eclipse-temurin:22-jdk-alpine', 'openruntimes/kotlin:'.$this->version.'-2.0', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $kotlin->addVersion('2.3', 'eclipse-temurin:25-jdk-alpine', 'openruntimes/kotlin:'.$this->version.'-2.3', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $kotlin->addVersion('2.5', 'eclipse-temurin:25-jdk-alpine', 'openruntimes/kotlin:'.$this->version.'-2.5', [System::X86, System::ARM64]);
        $this->runtimes['kotlin'] = $kotlin;

        $cpp = new Runtime('cpp', 'C++', 'bash helpers/server.sh');
        $cpp->addVersion('17', 'alpine:3.20.2', 'openruntimes/cpp:'.$this->version.'-17', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $cpp->addVersion('20', 'alpine:3.20.2', 'openruntimes/cpp:'.$this->version.'-20', [System::X86, System::ARM64, System::ARMV7, System::ARMV8]);
        $this->runtimes['cpp'] = $cpp;

        $bun = new Runtime('bun', 'Bun', 'bash helpers/server.sh');
        $bun->addVersion('1.0', 'oven/bun:1.0.36-alpine', 'openruntimes/bun:'.$this->version.'-1.0', [System::X86, System::ARM64]);
        $bun->addVersion('1.1', 'oven/bun:1.1.29-alpine', 'openruntimes/bun:'.$this->version.'-1.1', [System::X86, System::ARM64]);
        $bun->addVersion('1.2', 'oven/bun:1.2.23-alpine', 'openruntimes/bun:'.$this->version.'-1.2', [System::X86, System::ARM64]);
        $bun->addVersion('1.3', 'oven/bun:1.3.8-alpine', 'openruntimes/bun:'.$this->version.'-1.3', [System::X86, System::ARM64]);
        $bun->addVersion('1.4', 'oven/bun:1.4.0-alpine', 'openruntimes/bun:'.$this->version.'-1.4', [System::X86, System::ARM64]);
        $this->runtimes['bun'] = $bun;

        $go = new Runtime('go', 'Go', 'bash helpers/server.sh');
        $go->addVersion('1.23', 'golang:1.23.1-alpine3.20', 'openruntimes/go:'.$this->version.'-1.23', [System::X86, System::ARM64]);
        $go->addVersion('1.24', 'golang:1.24.12-alpine3.23', 'openruntimes/go:'.$this->version.'-1.24', [System::X86, System::ARM64]);
        $go->addVersion('1.25', 'golang:1.25.6-alpine3.23', 'openruntimes/go:'.$this->version.'-1.25', [System::X86, System::ARM64]);
        $go->addVersion('1.26', 'golang:1.26.0-alpine3.23', 'openruntimes/go:'.$this->version.'-1.26', [System::X86, System::ARM64]);
        $go->addVersion('1.27', 'golang:1.27.3-alpine3.24', 'openruntimes/go:'.$this->version.'-1.27', [System::X86, System::ARM64]);
        $this->runtimes['go'] = $go;

        $rust = new Runtime('rust', 'Rust', 'bash helpers/server.sh');
        $rust->addVersion('1.83', 'rust:1.83.0-alpine3.21', 'openruntimes/rust:'.$this->version.'-1.83', [System::X86, System::ARM64]);
        $rust->addVersion('1.99', 'rust:1.99.1-alpine3.24', 'openruntimes/rust:'.$this->version.'-1.99', [System::X86, System::ARM64]);
        $this->runtimes['rust'] = $rust;

        $static = new Runtime('static', 'Static', 'bash helpers/server.sh', [Runtime::SERVICE_SITES]);
        $static->addVersion('1', 'joseluisq/static-web-server:2.33-alpine', 'openruntimes/static:'.$this->version.'-1', [System::X86, System::ARM64]);
        $this->runtimes['static'] = $static;

        $flutter = new Runtime('flutter', 'Flutter', 'bash helpers/server.sh', [Runtime::SERVICE_SITES]);
        $flutter->addVersion('3.24', 'ghcr.io/cirruslabs/flutter:3.24.5', 'openruntimes/flutter:'.$this->version.'-3.24', [System::X86, System::ARM64]);
        $flutter->addVersion('3.27', 'ghcr.io/cirruslabs/flutter:3.27.3', 'openruntimes/flutter:'.$this->version.'-3.27', [System::X86, System::ARM64]);
        $flutter->addVersion('3.29', 'ghcr.io/cirruslabs/flutter:3.29.1', 'openruntimes/flutter:'.$this->version.'-3.29', [System::X86, System::ARM64]);
        $flutter->addVersion('3.32', 'ghcr.io/cirruslabs/flutter:3.32.0', 'openruntimes/flutter:'.$this->version.'-3.32', [System::X86, System::ARM64]);
        $flutter->addVersion('3.35', 'ghcr.io/cirruslabs/flutter:3.35.7', 'openruntimes/flutter:'.$this->version.'-3.35', [System::X86, System::ARM64]);
        $flutter->addVersion('3.38', 'ghcr.io/cirruslabs/flutter:3.38.0', 'openruntimes/flutter:'.$this->version.'-3.38', [System::X86, System::ARM64]);
        $flutter->addVersion('3.41', 'ghcr.io/cirruslabs/flutter:3.41.0', 'openruntimes/flutter:'.$this->version.'-3.41', [System::X86, System::ARM64]);
        $flutter->addVersion('3.44', 'ghcr.io/adrianjagielak/flutter:3.44.0', 'openruntimes/flutter:'.$this->version.'-3.44', [System::X86, System::ARM64]);
        $flutter->addVersion('3.47', 'debian:12.15-slim', 'openruntimes/flutter:'.$this->version.'-3.47', [System::X86, System::ARM64]);
        $flutter->addVersion('3.50', 'debian:12.15-slim', 'openruntimes/flutter:'.$this->version.'-3.50', [System::X86, System::ARM64]);
        $this->runtimes['flutter'] = $flutter;
    }

    /**
     * Adds runtime.
     */
    public function add(Runtime $runtime): void
    {
        $this->runtimes[$runtime->getKey()] = $runtime;
    }

    /**
     * Get Runtime by key.
     */
    public function get(string $key): Runtime
    {
        if (! array_key_exists($key, $this->runtimes)) {
            throw new Exception('Runtime not found!');
        }

        return $this->runtimes[$key];
    }

    /**
     * Returns all supported runtimes.
     *
     * @param  bool  $supported  Pass `false` to also return unsupported CPU architecture.
     * @param  bool  $deprecated  Pass `false` to filter out deprecated versions from runtimes
     * @param  array<mixed>  $filter
     * @return array<mixed>
     */
    public function getAll(bool $supported = true, array $filter = [], $deprecated = true): array
    {
        $supportedRuntimes = [];

        foreach ($this->runtimes as $runtime) {
            $supportedRuntimes = array_merge(array_reverse(array_filter($runtime->list(), function (array $version, string $key) use ($supported, $filter, $deprecated) {
                $isSupported = in_array(System::getArchEnum(), $version['supports']);
                $isFiltered = in_array($key, $filter);
                $isDeprecated = $version['deprecated'];

                // Apply supported filter
                if ($supported && !$isSupported) {
                    return false;
                }

                // Apply version filter
                if (\count($filter) > 0 && !$isFiltered) {
                    return false;
                }

                // Apply deprecation filter
                if (!$deprecated && $isDeprecated) {
                    return false;
                }

                return true;
            }, ARRAY_FILTER_USE_BOTH)), $supportedRuntimes);
        }

        return array_reverse($supportedRuntimes);
    }
}
