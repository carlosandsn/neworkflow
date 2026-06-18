<?php

/**
 * -------------------------------------------------------------------------
 * New Workflow plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * MIT License
 *
 * Copyright (c) 2026 Carlos Nunes
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 * -------------------------------------------------------------------------
 */

define('PLUGIN_NEWORKFLOW_VERSION', '0.1.0');
define('PLUGIN_NEWORKFLOW_MIN_GLPI_VERSION', '11.0.0');
define('PLUGIN_NEWORKFLOW_MIN_PHP_VERSION', '8.2.0');

/**
 * Initialize plugin hooks.
 */
function plugin_init_neworkflow(): void
{
}

/**
 * Return plugin metadata and compatibility requirements.
 *
 * @return array{
 *     name: string,
 *     version: string,
 *     author: string,
 *     license: string,
 *     homepage: string,
 *     requirements: array{
 *         glpi: array{min: string},
 *         php: array{min: string}
 *     }
 * }
 */
function plugin_version_neworkflow(): array
{
    return [
        'name'         => 'New Workflow',
        'version'      => PLUGIN_NEWORKFLOW_VERSION,
        'author'       => 'Carlos Nunes',
        'license'      => 'MIT',
        'homepage'     => '',
        'requirements' => [
            'glpi' => [
                'min' => PLUGIN_NEWORKFLOW_MIN_GLPI_VERSION,
            ],
            'php' => [
                'min' => PLUGIN_NEWORKFLOW_MIN_PHP_VERSION,
            ],
        ],
    ];
}

/**
 * Check prerequisites not covered by automatic requirements.
 */
function plugin_neworkflow_check_prerequisites(): bool
{
    return true;
}

/**
 * Check whether the plugin is configured.
 */
function plugin_neworkflow_check_config(bool $verbose = false): bool
{
    return true;
}
