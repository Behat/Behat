<?php

/*
 * This file is part of the Behat Testwork.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\ServiceContainer\Configuration;

use Behat\Config\ConfigInterface;
use Behat\Testwork\Deprecation\DeprecationCollector;
use Behat\Testwork\ServiceContainer\Exception\ConfigurationLoadingException;
use Closure;
use Symfony\Component\Yaml\Yaml;

use function str_ends_with;

/**
 * Loads configuration from different sources.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class ConfigurationLoader
{
    private ?bool $profileFound = null;
    /**
     * @var array
     */
    private $debugInformation = [
        'environment_variable_name' => 'none',
        'environment_variable_content' => 'none',
        'configuration_file_path' => 'none',
    ];

    /**
     * Constructs reader.
     *
     * @param string|null $environmentVariable Environment variable name
     * @param string|null $configurationPath       Configuration file path
     */
    public function __construct(
        private $environmentVariable = null,
        private $configurationPath = null,
    ) {
    }

    /**
     * Sets environment variable name.
     *
     * @param string|null $variable
     */
    public function setEnvironmentVariableName($variable): void
    {
        $this->environmentVariable = $variable;
    }

    /**
     * Returns environment variable name.
     *
     * @return string|null
     */
    public function getEnvironmentVariableName()
    {
        return $this->environmentVariable;
    }

    /**
     * Sets configuration file path.
     *
     * @param string|null $path
     */
    public function setConfigurationFilePath($path): void
    {
        $this->configurationPath = $path;
    }

    /**
     * Returns configuration file path.
     *
     * @return string|null
     */
    public function getConfigurationFilePath()
    {
        return $this->configurationPath;
    }

    /**
     * Reads configuration sequence for specific profile.
     *
     * @param string $profile Profile name
     *
     * @return list<mixed>
     *
     * @throws ConfigurationLoadingException
     */
    public function loadConfiguration($profile = 'default'): array
    {
        $this->profileFound = false;

        $configs = $this->loadEnvironmentConfiguration();

        // second is file configuration (if there is some)
        if ($this->configurationPath) {
            $this->debugInformation['configuration_file_path'] = $this->configurationPath;

            [$defaultConfigs, $profileConfigs] = $this->loadFileConfiguration($this->configurationPath, $profile);

            // all `default` profile configs are merged before the configs of the requested profile
            foreach (array_merge($defaultConfigs, $profileConfigs) as $config) {
                $configs[] = $config;
            }
        }

        // if specific profile has not been found
        if ('default' !== $profile && !$this->profileFound) {
            throw new ConfigurationLoadingException(sprintf(
                'Can not find configuration for `%s` profile.',
                $profile
            ));
        }

        return $configs;
    }

    /**
     * Returns array with configuration debug information.
     *
     * @return array
     */
    public function debugInformation()
    {
        return $this->debugInformation;
    }

    /**
     * Loads information from environment variable.
     *
     * @return list<mixed>
     *
     * @throws ConfigurationLoadingException If environment variable environment var is set to invalid JSON
     */
    private function loadEnvironmentConfiguration(): array
    {
        $configs = [];

        if (!$this->environmentVariable) {
            return $configs;
        }

        $this->debugInformation['environment_variable_name'] = $this->environmentVariable;

        if ($envConfig = getenv($this->environmentVariable)) {
            $config = @json_decode($envConfig, true);

            $this->debugInformation['environment_variable_content'] = $envConfig;

            if (!$config) {
                throw new ConfigurationLoadingException(sprintf(
                    'Environment variable `%s` should contain a valid JSON, but it is set to `%s`.',
                    $this->environmentVariable,
                    $envConfig
                ));
            }

            $configs[] = $config;
        }

        return $configs;
    }

    /**
     * Loads information from YAML configuration file.
     *
     * @param string $configPath Config file path
     * @param string $profile    Profile name
     *
     * @return array{list<mixed>, list<mixed>} The `default` profile configs and the requested profile configs
     *
     * @throws ConfigurationLoadingException If config file is not found
     *
     * @phpstan-impure
     */
    private function loadFileConfiguration($configPath, $profile): array
    {
        if (!is_file($configPath) || !is_readable($configPath)) {
            throw new ConfigurationLoadingException(sprintf('Configuration file `%s` not found.', $configPath));
        }

        $basePath = rtrim(dirname($configPath), DIRECTORY_SEPARATOR);

        if (str_ends_with($configPath, '.php')) {
            $phpConfig = $this->getPHPConfigObjectClosure($configPath)();

            if (!$phpConfig instanceof ConfigInterface) {
                throw new ConfigurationLoadingException(sprintf('Configuration file `%s` must return an instance of `%s`.', $configPath, ConfigInterface::class));
            }

            $config = $phpConfig->toArray();
        } else {
            DeprecationCollector::trigger(sprintf('Loading YAML configuration files is deprecated and will be removed in Behat 4.0. Please convert "%s" to a PHP configuration file. You can use the --convert-config option to do this automatically.', realpath($configPath) ?: $configPath));

            $config = (array) Yaml::parse(file_get_contents($configPath));
        }

        return $this->loadConfigs($basePath, $config, $profile);
    }

    /**
     * Scope isolated include.
     *
     * Prevents access to $this/self from included files.
     */
    private function getPHPConfigObjectClosure(string $configPath): Closure
    {
        return Closure::bind(function () use ($configPath): mixed {
            $config = require $configPath;

            return $config;
        }, null, null);
    }

    /**
     * Loads configs for provided config and profile.
     *
     * The `default` profile configs are returned separately from the requested profile configs, so that
     * they can all be merged first. In both lists, imported configs come before the configs of the
     * importing file, so that the importing file overrides them.
     *
     * @param string $profile
     *
     * @return array{list<mixed>, list<mixed>} The `default` profile configs and the requested profile configs
     */
    private function loadConfigs(string $basePath, array $config, $profile): array
    {
        $defaultConfigs = [];
        $profileConfigs = [];

        $profile = $this->getProfileName($config, $profile);

        // first recursively load profiles from imports
        if (isset($config['imports']) && is_array($config['imports'])) {
            [$defaultConfigs, $profileConfigs] = $this->loadImports($basePath, $config['imports'], $profile);
        }

        // then load default profile from current config, but only if custom profile requested
        if ('default' !== $profile && isset($config['default'])) {
            $defaultConfigs[] = $config['default'];
        }

        // then load specific profile from current config
        if (isset($config[$profile])) {
            $profileConfigs[] = $config[$profile];
            $this->profileFound = true;
        }

        if (!$this->profileFound && isset($config['preferredProfileName'])) {
            throw new ConfigurationLoadingException(sprintf(
                'Can not find configuration for `%s` profile.',
                $config['preferredProfileName']
            ));
        }

        return [$defaultConfigs, $profileConfigs];
    }

    /**
     * Get the name of the requested profile, after considering any preferred profile name.
     */
    private function getProfileName(array $config, string $profile): string
    {
        if (isset($config['preferredProfileName']) && 'default' === $profile) {
            return $config['preferredProfileName'];
        }

        return $profile;
    }

    /**
     * Loads all provided imports.
     *
     * @return array{list<mixed>, list<mixed>} The `default` profile configs and the requested profile configs
     */
    private function loadImports(string $basePath, array $paths, string $profile): array
    {
        $defaultConfigs = [];
        $profileConfigs = [];
        foreach ($paths as $path) {
            [$importDefaultConfigs, $importProfileConfigs] = $this->parseImport($basePath, $path, $profile);
            $defaultConfigs = array_merge($defaultConfigs, $importDefaultConfigs);
            $profileConfigs = array_merge($profileConfigs, $importProfileConfigs);
        }

        return [$defaultConfigs, $profileConfigs];
    }

    /**
     * Parses import.
     *
     * @param string $path
     *
     * @return array{list<mixed>, list<mixed>} The `default` profile configs and the requested profile configs
     *
     * @throws ConfigurationLoadingException If import file not found
     */
    private function parseImport(string $basePath, $path, string $profile): array
    {
        if (!file_exists($path) && file_exists($basePath . DIRECTORY_SEPARATOR . $path)) {
            $path = $basePath . DIRECTORY_SEPARATOR . $path;
        }

        if (!file_exists($path)) {
            throw new ConfigurationLoadingException(sprintf(
                'Can not import `%s` configuration file. File not found.',
                $path
            ));
        }

        return $this->loadFileConfiguration($path, $profile);
    }
}
