<?php

// Copyright (c) 2026 Marian Abaffy, Marphy s.r.o.

namespace Marphy\BlogStudioBundle\Command;

use Marphy\BlogStudioBundle\Client\BlogStudioClientInterface;
use Marphy\BlogStudioBundle\Exception\BlogStudioException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'blogstudio:test', description: 'Test connection to BlogStudio API')]
class TestConnectionCommand extends Command
{
    public function __construct(
        private readonly BlogStudioClientInterface $client,
        private readonly string $baseUrl,
        private readonly string $apiKey,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('BlogStudio Connection Test');

        $io->text([
            sprintf('API URL:    %s', $this->baseUrl),
            sprintf('API Key:    %s...', substr($this->apiKey, 0, 8)),
        ]);
        $io->newLine();

        $hasError = false;

        try {
            $articles = $this->client->getArticles(1);
            $io->text(sprintf(' ✓ Articles: %d found', count($articles->articles)));
        } catch (BlogStudioException $e) {
            $io->error(sprintf('Articles: %s', $e->getMessage()));
            $hasError = true;
        }

        try {
            $categories = $this->client->getCategories();
            $io->text(sprintf(' ✓ Categories: %d found', count($categories)));
        } catch (BlogStudioException $e) {
            $io->error(sprintf('Categories: %s', $e->getMessage()));
            $hasError = true;
        }

        try {
            $tags = $this->client->getTags();
            $io->text(sprintf(' ✓ Tags: %d found', count($tags)));
        } catch (BlogStudioException $e) {
            $io->error(sprintf('Tags: %s', $e->getMessage()));
            $hasError = true;
        }

        $io->newLine();

        if ($hasError) {
            $io->error('Some checks failed.');

            return Command::FAILURE;
        }

        $io->success('All checks passed!');

        return Command::SUCCESS;
    }
}
