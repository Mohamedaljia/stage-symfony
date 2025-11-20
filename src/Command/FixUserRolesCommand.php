<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:fix-user-roles',
    description: 'Iterates over users and fixes roles stored as strings.',
)]
class FixUserRolesCommand extends Command
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $conn = $this->entityManager->getConnection();

        $qb = $conn->createQueryBuilder();
        $qb->select('id', 'roles')->from('`user`');
        $results = $qb->executeQuery()->fetchAllAssociative();

        $fixedCount = 0;
        foreach ($results as $row) {
            $roles = $row['roles'];
            if (is_string($roles) && json_decode($roles) === null && $roles !== 'null' && $roles !== '[]') {
                $io->writeln(sprintf('Fixing user ID %d. Role was: "%s"', $row['id'], $roles));
                
                $newRoles = json_encode([$roles]);

                $conn->update('`user`', ['roles' => $newRoles], ['id' => $row['id']]);
                
                $fixedCount++;
            }
        }

        if ($fixedCount > 0) {
            $io->success(sprintf('Successfully fixed %d user(s). Please clear your cache.', $fixedCount));
        } else {
            $io->note('No users with invalid roles found.');
        }

        return Command::SUCCESS;
    }
} 