<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Create an administrator account',
)]
class CreateAdminCommand
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Administrator email address')] string $email,
        #[Option('Administrator password')] string $password = '',
    ): int {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $io->error('A valid email address is required.');

            return Command::INVALID;
        }

        if ($password === '') {
            $password = (string) $io->askHidden('Password');
        }

        if ($password === '') {
            $io->error('A password is required.');

            return Command::INVALID;
        }

        $existingUser = $this->em->getRepository(User::class)->findOneBy(['email' => $email]);
        if ($existingUser !== null) {
            $io->error(sprintf('A user with the email "%s" already exists.', $email));

            return Command::FAILURE;
        }

        $user = new User();
        $user->setEmail($email);
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, $password));
        
        $user->setPrenom((string) $io->ask('Prénom'));
        $user->setNom((string) $io->ask('Nom'));
        $user->setTelephone((string) $io->ask('Téléphone'));
        $user->setPoste((string) $io->ask('Poste'));

        $this->em->persist($user);
        $this->em->flush();

        $io->success(sprintf('Administrator "%s" created successfully.', $email));

        return Command::SUCCESS;
    }
}
