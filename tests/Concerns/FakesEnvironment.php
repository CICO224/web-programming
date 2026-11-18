<?php

namespace Tests\Concerns;

/**
 * Evaluate a config file as if some env vars had other values.
 *
 * Laravel's env repository is immutable (it will not overwrite a variable that is
 * already defined, e.g. by phpunit.xml or a local .env), so we change $_SERVER, $_ENV
 * and putenv() directly, which the repository reads live, and restore them afterwards.
 */
trait FakesEnvironment
{
    /**
     * @param  array<string, ?string>  $vars  null means "not defined"
     * @return array<string, mixed> the array returned by config/{$configFile}.php
     */
    protected function configFileWithEnv(string $configFile, array $vars): array
    {
        $saved = [];
        foreach ($vars as $name => $value) {
            $saved[$name] = [
                array_key_exists($name, $_SERVER), $_SERVER[$name] ?? null,
                array_key_exists($name, $_ENV), $_ENV[$name] ?? null,
                getenv($name),
            ];

            $this->setEnvironmentVariable($name, $value);
        }

        try {
            return require config_path($configFile.'.php');
        } finally {
            foreach ($saved as $name => [$hadServer, $server, $hadEnv, $env, $process]) {
                $hadServer ? $_SERVER[$name] = $server : \Illuminate\Support\Arr::forget($_SERVER, $name);
                $hadEnv ? $_ENV[$name] = $env : \Illuminate\Support\Arr::forget($_ENV, $name);
                putenv($process === false ? $name : "{$name}={$process}");
            }
        }
    }

    private function setEnvironmentVariable(string $name, ?string $value): void
    {
        if ($value === null) {
            unset($_SERVER[$name], $_ENV[$name]);
            putenv($name);

            return;
        }

        $_SERVER[$name] = $_ENV[$name] = $value;
        putenv("{$name}={$value}");
    }
}
