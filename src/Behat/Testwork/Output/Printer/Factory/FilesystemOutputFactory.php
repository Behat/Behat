<?php

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Output\Printer\Factory;

use Behat\Testwork\Output\Exception\BadOutputPathException;
use Behat\Testwork\Output\Exception\MissingOutputPathException;
use LogicException;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Output\StreamOutput;

/**
 * Creates an output stream for the filesystem.
 *
 * @author Wouter J <wouter@wouterj.nl>
 */
final class FilesystemOutputFactory extends OutputFactory
{
    private ?string $fileName = null;

    public function setFileName(?string $fileName): void
    {
        $this->fileName = $fileName;
    }

    /**
     * Configure output stream parameters.
     */
    private function configureOutputStream(OutputInterface $output): void
    {
        $output->setVerbosity(
            match ($this->getOutputVerbosity()) {
                0 => OutputInterface::VERBOSITY_NORMAL,
                default => OutputInterface::VERBOSITY_VERBOSE,
            }
        );
    }

    public function createOutput(): StreamOutput
    {
        if ($this->getOutputPath() === null) {
            throw new MissingOutputPathException(
                'The `output_path` option must be specified.',
            );
        }
        if (is_file($this->getOutputPath())) {
            throw new BadOutputPathException(
                'Directory expected for the `output_path` option, but a filename was given.',
                $this->getOutputPath()
            );
        }
        if (!is_dir($this->getOutputPath())) {
            mkdir($this->getOutputPath(), 0777, true);
        }

        if (null === $this->fileName) {
            throw new LogicException('Unable to create file, no file name specified');
        }

        $filePath = $this->getOutputPath() . '/' . $this->fileName;

        $stream = new StreamOutput(
            fopen($filePath, 'w'),
            StreamOutput::VERBOSITY_NORMAL,
            false // a file is never decorated
        );
        $this->configureOutputStream($stream);

        return $stream;
    }
}
